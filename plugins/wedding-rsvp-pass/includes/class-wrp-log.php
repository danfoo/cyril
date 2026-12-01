<?php
/**
 * Per-guest history: invitations sent (e-mail, WhatsApp, SMS, link copied,
 * share), card e-mails, link opened by the guest, answers, arrival.
 *
 * Note: for WhatsApp / SMS / share we only know the couple opened the app with
 * the prepared message, not that it was actually delivered.
 *
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WRP_Log {

	const CHANNELS = array( 'email', 'email_card', 'whatsapp', 'sms', 'copy', 'share', 'self', 'reminder_email', 'reminder_whatsapp', 'reminder_sms', 'reminder_auto', 'card_whatsapp', 'card_sms' );

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'wrp_log';
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$t = self::table();
		dbDelta(
			"CREATE TABLE $t (
			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
			guest_id BIGINT UNSIGNED NOT NULL,
			event VARCHAR(20) NOT NULL,
			channel VARCHAR(20) NOT NULL DEFAULT '',
			ok TINYINT(1) NOT NULL DEFAULT 1,
			user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
			created_at DATETIME NOT NULL,
			PRIMARY KEY  (id),
			KEY guest_id (guest_id),
			KEY event (event)
		) " . $wpdb->get_charset_collate() . ';'
		);
	}

	public static function init() {
		add_action( 'wrp_guest_confirmed', array( __CLASS__, 'on_confirmed' ) );
		add_action( 'wrp_guest_declined', array( __CLASS__, 'on_declined' ) );
	}

	/**
	 * Record an event.
	 *
	 * @param int    $guest_id Guest.
	 * @param string $event    sent|opened|answered|checked_in.
	 * @param string $channel  Channel / detail.
	 * @param bool   $ok       Success (e-mail delivery to the server).
	 */
	public static function add( $guest_id, $event, $channel = '', $ok = true ) {
		global $wpdb;
		$wpdb->insert(
			self::table(),
			array(
				'guest_id'   => (int) $guest_id,
				'event'      => sanitize_key( $event ),
				'channel'    => substr( sanitize_title( $channel ), 0, 20 ),
				'ok'         => $ok ? 1 : 0,
				'user_id'    => get_current_user_id(),
				'created_at' => current_time( 'mysql' ),
			)
		);
	}

	public static function on_confirmed( $guest ) {
		self::add( $guest->id, 'answered', 'yes' );
	}

	public static function on_declined( $guest ) {
		self::add( $guest->id, 'answered', 'no' );
	}

	/**
	 * "Invitation opened" at most once every 6 hours per guest.
	 *
	 * @param int $guest_id Guest.
	 */
	public static function opened( $guest_id ) {
		global $wpdb;
		$t    = self::table();
		$last = $wpdb->get_var( $wpdb->prepare( "SELECT created_at FROM $t WHERE guest_id = %d AND event = 'opened' ORDER BY id DESC LIMIT 1", $guest_id ) ); // phpcs:ignore
		if ( $last && strtotime( $last ) > strtotime( current_time( 'mysql' ) ) - 6 * HOUR_IN_SECONDS ) {
			return;
		}
		// Do not count the couple previewing the link themselves.
		if ( current_user_can( 'wrp_manage_guests' ) ) {
			return;
		}
		self::add( $guest_id, 'opened' );
	}

	public static function label( $row ) {
		$sent = array(
			'email'      => __( 'Invitation envoyée par e-mail', 'wedding-rsvp-pass' ),
			'email_card' => __( 'Carton envoyé par e-mail', 'wedding-rsvp-pass' ),
			'whatsapp'   => __( 'Message WhatsApp préparé', 'wedding-rsvp-pass' ),
			'sms'        => __( 'SMS préparé', 'wedding-rsvp-pass' ),
			'copy'       => __( 'Lien copié', 'wedding-rsvp-pass' ),
			'share'      => __( 'Lien partagé', 'wedding-rsvp-pass' ),
			'self'       => __( 'Lien renvoyé à sa demande (livre d’or / site)', 'wedding-rsvp-pass' ),
			'reminder_email'    => __( 'Relance envoyée par e-mail', 'wedding-rsvp-pass' ),
			'reminder_whatsapp' => __( 'Relance WhatsApp préparée', 'wedding-rsvp-pass' ),
			'reminder_sms'      => __( 'Relance SMS préparée', 'wedding-rsvp-pass' ),
			'reminder_auto'     => __( 'Relance automatique par e-mail', 'wedding-rsvp-pass' ),
			'card_whatsapp'     => __( 'Carton envoyé par WhatsApp (préparé)', 'wedding-rsvp-pass' ),
			'card_sms'          => __( 'Carton envoyé par SMS (préparé)', 'wedding-rsvp-pass' ),
		);
		switch ( $row->event ) {
			case 'sent':
				$l = isset( $sent[ $row->channel ] ) ? $sent[ $row->channel ] : __( 'Envoi', 'wedding-rsvp-pass' );
				return $row->ok ? $l : $l . ' — ' . __( 'échec de l’envoi', 'wedding-rsvp-pass' );
			case 'opened':
				return __( 'A ouvert son invitation', 'wedding-rsvp-pass' );
			case 'answered':
				return 'yes' === $row->channel ? __( 'A répondu : présent·e ♥', 'wedding-rsvp-pass' ) : __( 'A répondu : absent·e', 'wedding-rsvp-pass' );
			case 'checked_in':
				return __( 'Arrivé·e au mariage', 'wedding-rsvp-pass' );
		}
		return $row->event;
	}

	public static function icon( $row ) {
		$icons = array(
			'email'      => '✉',
			'email_card' => '🎟',
			'whatsapp'   => '💬',
			'sms'        => '📱',
			'copy'       => '🔗',
			'share'      => '↗',
			'self'       => '✉',
			'reminder_email'    => '🔔',
			'reminder_whatsapp' => '🔔',
			'reminder_sms'      => '🔔',
			'reminder_auto'     => '🔔',
			'card_whatsapp'     => '🎟',
			'card_sms'          => '🎟',
		);
		switch ( $row->event ) {
			case 'sent':
				return isset( $icons[ $row->channel ] ) ? $icons[ $row->channel ] : '✉';
			case 'opened':
				return '👁';
			case 'answered':
				return 'yes' === $row->channel ? '✓' : '✕';
			case 'checked_in':
				return '▣';
		}
		return '•';
	}

	private static function who( $row ) {
		if ( 'checked_in' === $row->event ) {
			return $row->channel ? sprintf( __( 'scanner « %s »', 'wedding-rsvp-pass' ), str_replace( '-', ' ', $row->channel ) ) : __( 'scanner', 'wedding-rsvp-pass' );
		}
		if ( ! $row->user_id ) {
			return in_array( $row->event, array( 'opened', 'answered' ), true ) || 'self' === $row->channel ? __( 'l’invité', 'wedding-rsvp-pass' ) : __( 'automatique', 'wedding-rsvp-pass' );
		}
		$u = get_userdata( (int) $row->user_id );
		return $u ? $u->display_name : '—';
	}

	public static function format( $row ) {
		return array(
			'event'   => $row->event,
			'channel' => $row->channel,
			'ok'      => (bool) $row->ok,
			'label'   => self::label( $row ),
			'icon'    => self::icon( $row ),
			'who'     => self::who( $row ),
			'date'    => mysql2date( 'j M Y · H:i', $row->created_at ),
			'at'      => $row->created_at,
		);
	}

	/**
	 * Full history of a guest, newest first.
	 *
	 * @param int $guest_id Guest.
	 */
	public static function for_guest( $guest_id ) {
		global $wpdb;
		$t    = self::table();
		$rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE guest_id = %d ORDER BY created_at DESC, id DESC LIMIT 100", $guest_id ) ); // phpcs:ignore
		$out  = array_map( array( __CLASS__, 'format' ), $rows );
		// Sent before the history existed (only the first date was kept).
		if ( ! in_array( 'sent', wp_list_pluck( $rows, 'event' ), true ) ) {
			$g = WRP_Guests::get( $guest_id );
			if ( $g && $g->invited_at ) {
				$out[] = array(
					'event'   => 'sent',
					'channel' => '',
					'ok'      => true,
					'label'   => __( 'Invitation envoyée (avant l’historique détaillé)', 'wedding-rsvp-pass' ),
					'icon'    => '✉',
					'who'     => __( 'canal non enregistré', 'wedding-rsvp-pass' ),
					'date'    => mysql2date( 'j M Y · H:i', $g->invited_at ),
					'at'      => $g->invited_at,
				);
			}
		}
		return $out;
	}

	/**
	 * Last "sent" event + count for many guests at once (for lists).
	 *
	 * @param int[] $ids Guest IDs.
	 * @return array guest_id => array( channel, at, count )
	 */
	public static function last_sends( array $ids ) {
		$legacy = true;
		global $wpdb;
		$ids = array_values( array_filter( array_map( 'intval', $ids ) ) );
		if ( ! $ids ) {
			return array();
		}
		$t    = self::table();
		$in   = implode( ',', $ids );
		$rows = $wpdb->get_results( "SELECT l.guest_id, l.channel, l.created_at, c.n FROM $t l JOIN (SELECT guest_id, MAX(id) AS last_id, COUNT(*) AS n FROM $t WHERE event = 'sent' AND guest_id IN ($in) GROUP BY guest_id) c ON c.last_id = l.id" ); // phpcs:ignore
		$out  = array();
		foreach ( $rows as $r ) {
			$out[ (int) $r->guest_id ] = array(
				'channel' => $r->channel,
				'at'      => $r->created_at,
				'count'   => (int) $r->n,
			);
		}
		// Guests invited before the detailed history: use the first sending date.
		$missing = array_diff( $ids, array_keys( $out ) );
		if ( $legacy && $missing ) {
			$g    = WRP_DB::guests_table();
			$old  = $wpdb->get_results( 'SELECT id, invited_at FROM ' . $g . ' WHERE invited_at IS NOT NULL AND id IN (' . implode( ',', array_map( 'intval', $missing ) ) . ')' ); // phpcs:ignore
			foreach ( $old as $o ) {
				$out[ (int) $o->id ] = array(
					'channel' => '',
					'at'      => $o->invited_at,
					'count'   => 1,
				);
			}
		}
		return $out;
	}

	public static function channel_name( $channel ) {
		$names = array(
			'email'      => 'e-mail',
			'email_card' => __( 'carton par e-mail', 'wedding-rsvp-pass' ),
			'whatsapp'   => 'WhatsApp',
			'sms'        => 'SMS',
			'copy'       => __( 'lien copié', 'wedding-rsvp-pass' ),
			'share'      => __( 'partage', 'wedding-rsvp-pass' ),
			'self'       => 'e-mail',
			'reminder_email'    => __( 'relance e-mail', 'wedding-rsvp-pass' ),
			'reminder_whatsapp' => __( 'relance WhatsApp', 'wedding-rsvp-pass' ),
			'reminder_sms'      => __( 'relance SMS', 'wedding-rsvp-pass' ),
			'reminder_auto'     => __( 'relance auto', 'wedding-rsvp-pass' ),
			'card_whatsapp'     => __( 'carton WhatsApp', 'wedding-rsvp-pass' ),
			'card_sms'          => __( 'carton SMS', 'wedding-rsvp-pass' ),
		);
		if ( '' === $channel ) {
			return __( 'envoyé', 'wedding-rsvp-pass' );
		}
		return isset( $names[ $channel ] ) ? $names[ $channel ] : $channel;
	}

	public static function has( $guest_id, $channel ) {
		global $wpdb;
		$t = self::table();
		return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE guest_id = %d AND event = 'sent' AND channel = %s LIMIT 1", $guest_id, $channel ) ); // phpcs:ignore
	}

	public static function delete_guest( $guest_id ) {
		global $wpdb;
		$wpdb->delete( self::table(), array( 'guest_id' => (int) $guest_id ) );
	}
}
