<?php
/**
 * Roles & capabilities.
 *
 * - wrp_manage_guests      : manage your OWN guest list (each spouse).
 * - wrp_manage_all_guests  : see / edit every list (admin, wedding planner).
 * - wrp_manage_settings    : plugin settings & scanner devices.
 * - wrp_scan               : use the wedding-day scanner (agents d'accueil).
 *
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WRP_Roles {

	public static function init() {
		// Spouses land directly on their guest list after login.
		add_filter( 'login_redirect', array( __CLASS__, 'login_redirect' ), 10, 3 );
		// Scan agents never see wp-admin.
		add_action( 'admin_init', array( __CLASS__, 'keep_scanners_out' ) );
		add_filter( 'show_admin_bar', array( __CLASS__, 'admin_bar' ) );
	}

	public static function install() {
		add_role(
			'wrp_spouse',
			__( 'Marié(e)', 'wedding-rsvp-pass' ),
			array(
				'read'              => true,
				'upload_files'      => true,
				'wrp_manage_guests' => true,
				'wrp_scan'          => true,
			)
		);
		$spouse = get_role( 'wrp_spouse' );
		if ( $spouse ) {
			$spouse->add_cap( 'wrp_scan' );
		}

		add_role(
			'wrp_scanner',
			__( 'Agent d’accueil (scan)', 'wedding-rsvp-pass' ),
			array(
				'read'     => true,
				'wrp_scan' => true,
			)
		);

		add_role(
			'wrp_planner',
			__( 'Organisateur·rice du mariage', 'wedding-rsvp-pass' ),
			array(
				'read'                  => true,
				'wrp_manage_guests'     => true,
				'wrp_manage_all_guests' => true,
				'wrp_scan'              => true,
			)
		);
		$planner = get_role( 'wrp_planner' );
		if ( $planner ) {
			$planner->add_cap( 'wrp_scan' );
		}

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( 'wrp_manage_guests' );
			$admin->add_cap( 'wrp_manage_all_guests' );
			$admin->add_cap( 'wrp_manage_settings' );
			$admin->add_cap( 'wrp_scan' );
		}
	}

	public static function can_manage_all( $user_id = 0 ) {
		$user_id = $user_id ? $user_id : get_current_user_id();
		return user_can( $user_id, 'wrp_manage_all_guests' );
	}

	/**
	 * Can the current user edit this guest row?
	 *
	 * @param object $guest Guest row.
	 */
	public static function can_edit_guest( $guest ) {
		if ( ! $guest || ! current_user_can( 'wrp_manage_guests' ) ) {
			return false;
		}
		if ( self::can_manage_all() ) {
			return true;
		}
		return (int) $guest->owner_id === get_current_user_id();
	}

	/**
	 * A « Marié(e) » account that is not linked to a side yet is linked
	 * automatically: to the side whose first name matches, otherwise to the only
	 * free side. Avoids lists without quota / without « Liste de … ».
	 *
	 * @param WP_User|null $user User.
	 * @return string Side (a|b) or ''.
	 */
	public static function maybe_assign_side( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		if ( ! $user instanceof WP_User || ! $user->exists() || ! in_array( 'wrp_spouse', (array) $user->roles, true ) ) {
			return '';
		}
		$side = WRP_Settings::side_of_user( $user->ID );
		if ( $side ) {
			return $side;
		}
		$norm = function ( $s ) {
			return strtolower( remove_accents( trim( (string) $s ) ) );
		};
		$free = array(); // empty or invalid account.
		$weak = array(); // held by an admin / planner (not a « Marié(e) » account).
		foreach ( array( 'a', 'b' ) as $sd ) {
			$uid   = (int) WRP_Settings::get( 'partner_' . $sd . '_user' );
			$owner = $uid ? get_userdata( $uid ) : false;
			if ( ! $owner || ! user_can( $owner, 'wrp_manage_guests' ) ) {
				$free[] = $sd;
			} elseif ( ! in_array( 'wrp_spouse', (array) $owner->roles, true ) ) {
				$weak[] = $sd;
			}
		}
		if ( ! $free && ! $weak ) {
			return '';
		}
		$pick  = '';
		$names = array_filter( array( $norm( $user->first_name ), $norm( $user->display_name ), $norm( $user->user_login ) ) );
		// A matching first name may also take over a side held by an admin account.
		foreach ( array_merge( $free, $weak ) as $sd ) {
			$partner = $norm( WRP_Settings::get( 'partner_' . $sd . '_name' ) );
			foreach ( $names as $n ) {
				if ( $partner && ( 0 === strpos( $n, $partner ) || 0 === strpos( $partner, $n ) ) ) {
					$pick = $sd;
					break 2;
				}
			}
		}
		if ( ! $pick && 1 === count( $free ) ) {
			$pick = $free[0];
		}
		if ( $pick ) {
			WRP_Settings::update( array( 'partner_' . $pick . '_user' => $user->ID ) );
		}
		return $pick;
	}

	public static function is_scanner_only( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		return $user instanceof WP_User && $user->exists() && user_can( $user, 'wrp_scan' ) && ! user_can( $user, 'wrp_manage_guests' ) && ! user_can( $user, 'edit_posts' );
	}

	/**
	 * « Marié(e) » accounts use the app only: no wp-admin (the administrator
	 * handles import, messages and settings).
	 *
	 * @param WP_User|null $user User.
	 */
	public static function is_spouse_app_only( $user = null ) {
		$user = $user ? $user : wp_get_current_user();
		return $user instanceof WP_User && $user->exists()
			&& in_array( 'wrp_spouse', (array) $user->roles, true )
			&& ! user_can( $user, 'wrp_manage_settings' ) && ! user_can( $user, 'edit_posts' );
	}

	public static function keep_scanners_out() {
		// AJAX and admin-post are used by the app and the public pages.
		if ( wp_doing_ajax() || ( isset( $GLOBALS['pagenow'] ) && 'admin-post.php' === $GLOBALS['pagenow'] ) ) {
			return;
		}
		if ( self::is_scanner_only() ) {
			wp_safe_redirect( WRP_Public::url( 'scanner' ) );
			exit;
		}
		if ( self::is_spouse_app_only() ) {
			wp_safe_redirect( WRP_Public::url( 'app' ) );
			exit;
		}
	}

	public static function admin_bar( $show ) {
		return self::is_scanner_only() || self::is_spouse_app_only() ? false : $show;
	}

	public static function login_redirect( $redirect_to, $requested, $user ) {
		if ( self::is_scanner_only( $user instanceof WP_User ? $user : null ) ) {
			return WRP_Public::url( 'scanner' );
		}
		if ( $user instanceof WP_User && in_array( 'wrp_spouse', (array) $user->roles, true ) && ( ! $requested || admin_url() === $redirect_to ) ) {
			return WRP_Public::url( 'app' );
		}
		return $redirect_to;
	}
}
