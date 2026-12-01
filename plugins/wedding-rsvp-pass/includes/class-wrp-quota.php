<?php
/**
 * Wedding capacity: total number of guests and split between the spouses.
 *
 * Settings (Messages & réglages → Capacité du mariage):
 *   quota_total            0 = unlimited, e.g. 300
 *   quota_a / quota_b      share of each spouse (0 = automatic: half each,
 *                          or "the rest" if only one is filled in)
 *   quota_unit             seats (places: a couple = 2) | invitations
 *   quota_release_declined guests who declined free their places
 *
 * Enforced when the couple adds / edits guests (wp-admin, app, CSV import).
 * A guest answering their own invitation is never blocked.
 *
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WRP_Quota {

	public static function enabled() {
		return (int) WRP_Settings::get( 'quota_total' ) > 0;
	}

	public static function unit_is_seats() {
		return 'invitations' !== WRP_Settings::get( 'quota_unit' );
	}

	/**
	 * Limits: total + per side (a/b).
	 */
	public static function limits() {
		$total = max( 0, (int) WRP_Settings::get( 'quota_total' ) );
		$a     = max( 0, (int) WRP_Settings::get( 'quota_a' ) );
		$b     = max( 0, (int) WRP_Settings::get( 'quota_b' ) );
		if ( $total ) {
			if ( ! $a && ! $b ) {
				$a = (int) ceil( $total / 2 );
				$b = $total - $a;
			} elseif ( ! $b ) {
				$b = max( 0, $total - $a );
			} elseif ( ! $a ) {
				$a = max( 0, $total - $b );
			}
		}
		return array(
			'total' => $total,
			'a'     => $a,
			'b'     => $b,
		);
	}

	/**
	 * How much a guest row "costs".
	 *
	 * @param array|object $g Guest (seats_allowed, status).
	 */
	public static function units( $g ) {
		$g = (object) $g;
		if ( WRP_Settings::get( 'quota_release_declined' ) && isset( $g->status ) && 'declined' === $g->status ) {
			return 0;
		}
		return self::unit_is_seats() ? max( 1, (int) ( isset( $g->seats_allowed ) ? $g->seats_allowed : 1 ) ) : 1;
	}

	/**
	 * Units used, optionally for some owners and/or excluding one guest.
	 *
	 * @param int[]|null $owners  Owner IDs (null = everybody).
	 * @param int        $exclude Guest ID to ignore.
	 */
	public static function used( $owners = null, $exclude = 0 ) {
		global $wpdb;
		$t      = WRP_DB::guests_table();
		$unit   = self::unit_is_seats() ? 'GREATEST(seats_allowed,1)' : '1';
		$cost   = WRP_Settings::get( 'quota_release_declined' ) ? "CASE WHEN status = 'declined' THEN 0 ELSE $unit END" : $unit;
		$where  = array( '1=1' );
		$params = array();
		if ( null !== $owners ) {
			$owners = array_values( array_filter( array_map( 'intval', (array) $owners ) ) );
			if ( ! $owners ) {
				return 0;
			}
			$where[] = 'owner_id IN (' . implode( ',', array_fill( 0, count( $owners ), '%d' ) ) . ')';
			$params  = array_merge( $params, $owners );
		}
		if ( $exclude ) {
			$where[]  = 'id <> %d';
			$params[] = (int) $exclude;
		}
		$sql = "SELECT COALESCE(SUM($cost),0) FROM $t WHERE " . implode( ' AND ', $where );
		return (int) $wpdb->get_var( $params ? $wpdb->prepare( $sql, $params ) : $sql ); // phpcs:ignore
	}

	private static function side_user( $side ) {
		return (int) WRP_Settings::get( 'partner_' . $side . '_user' );
	}

	public static function unit_label( $n ) {
		return self::unit_is_seats()
			? sprintf( _n( '%d place', '%d places', $n, 'wedding-rsvp-pass' ), $n )
			: sprintf( _n( '%d invitation', '%d invitations', $n, 'wedding-rsvp-pass' ), $n );
	}

	/**
	 * Can this (new or edited) guest be saved?
	 *
	 * @param array      $row      New state: owner_id, seats_allowed, status.
	 * @param object|null $existing Current row when editing.
	 * @return true|WP_Error
	 */
	public static function check( array $row, $existing = null ) {
		if ( ! self::enabled() ) {
			return true;
		}
		$state = array_merge(
			$existing ? array(
				'owner_id'      => (int) $existing->owner_id,
				'seats_allowed' => (int) $existing->seats_allowed,
				'status'        => $existing->status,
			) : array(
				'owner_id'      => get_current_user_id(),
				'seats_allowed' => 1,
				'status'        => 'pending',
			),
			array_intersect_key( $row, array_flip( array( 'owner_id', 'seats_allowed', 'status' ) ) )
		);
		$new_cost = self::units( $state );
		$old_cost = $existing ? self::units( $existing ) : 0;
		$same_owner = $existing && (int) $existing->owner_id === (int) $state['owner_id'];
		// Nothing more is taken: always allowed (e.g. fewer seats, declined, same values).
		if ( $same_owner && $new_cost <= $old_cost ) {
			return true;
		}

		$limits  = self::limits();
		$exclude = $existing ? (int) $existing->id : 0;

		foreach ( array( 'a', 'b' ) as $side ) {
			$uid = self::side_user( $side );
			if ( ! $uid || (int) $state['owner_id'] !== $uid ) {
				continue;
			}
			$used_side = self::used( array( $uid ), $exclude );
			if ( $used_side + $new_cost > $limits[ $side ] ) {
				$left = max( 0, $limits[ $side ] - $used_side );
				return new WP_Error(
					'wrp_quota_side',
					sprintf(
						/* translators: 1: spouse 2: remaining 3: limit */
						$left ? __( 'Pas assez de place sur la liste de %1$s : il reste %2$s sur %3$s.', 'wedding-rsvp-pass' ) : __( 'La liste de %1$s est complète (%3$s). Libérez des places (invité qui décline, places en moins) pour en ajouter.', 'wedding-rsvp-pass' ),
						WRP_Settings::get( 'partner_' . $side . '_name' ),
						self::unit_label( $left ),
						self::unit_label( $limits[ $side ] )
					)
				);
			}
		}
		$total_after = self::used( null, $exclude ) + $new_cost;
		if ( $total_after > $limits['total'] ) {
			$left = max( 0, $limits['total'] - self::used( null, $exclude ) );
			return new WP_Error(
				'wrp_quota_total',
				sprintf(
					/* translators: 1: limit 2: remaining */
					$left ? __( 'Pas assez de place pour le mariage : il reste %2$s sur %1$s au total.', 'wedding-rsvp-pass' ) : __( 'Le mariage est complet (%1$s au total).', 'wedding-rsvp-pass' ),
					self::unit_label( $limits['total'] ),
					self::unit_label( $left )
				)
			);
		}

		return true;
	}

	/**
	 * Data for the dashboards (wp-admin + app).
	 */
	public static function summary() {
		if ( ! self::enabled() ) {
			return null;
		}
		$limits = self::limits();
		$out    = array(
			'unit'  => self::unit_is_seats() ? 'seats' : 'invitations',
			'total' => array(
				'label' => __( 'Total du mariage', 'wedding-rsvp-pass' ),
				'used'  => self::used(),
				'limit' => $limits['total'],
			),
			'sides' => array(),
		);
		foreach ( array( 'a', 'b' ) as $side ) {
			$uid = self::side_user( $side );
			if ( ! $uid ) {
				continue;
			}
			$out['sides'][] = array(
				'side'   => $side,
				'userId' => $uid,
				'label'  => WRP_Settings::get( 'partner_' . $side . '_name' ),
				'used'   => self::used( array( $uid ) ),
				'limit'  => $limits[ $side ],
			);
		}
		return $out;
	}

	/**
	 * Remaining units for a given owner (min of side quota and total).
	 *
	 * @param int $owner_id Owner.
	 */
	public static function remaining_for( $owner_id ) {
		if ( ! self::enabled() ) {
			return null;
		}
		$limits = self::limits();
		$left   = $limits['total'] - self::used();
		foreach ( array( 'a', 'b' ) as $side ) {
			if ( self::side_user( $side ) === (int) $owner_id ) {
				$left = min( $left, $limits[ $side ] - self::used( array( $owner_id ) ) );
			}
		}
		return max( 0, $left );
	}
}
