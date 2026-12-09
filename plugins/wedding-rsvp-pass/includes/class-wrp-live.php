<?php
/**
 * « QR vivant » : anti-screenshot pass.
 *
 * A web page cannot block screenshots, so instead the QR code on the card
 * changes every 20 seconds. It is signed with a key that only this guest's
 * card page and the staff's scanner know; the scanner checks the signature and
 * the time window offline. A shared screenshot is stale within seconds and is
 * refused at the door.
 *
 * Payload: WRP2:{CODE}.{slot base36}.{first 10 hex of HMAC-SHA256(guestKey, CODE.slot)}
 *
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WRP_Live {

	const SLOT   = 20;   // Seconds per code.
	const WINDOW = 6;    // Accepted drift in slots (± 2 minutes) for clock differences.

	public static function enabled() {
		return (bool) WRP_Settings::get( 'qr_live' );
	}

	/**
	 * Site secret (created once, never sent to guests).
	 */
	private static function secret() {
		$s = get_option( 'wrp_live_secret' );
		if ( ! $s ) {
			$s = wp_generate_password( 48, false, false );
			update_option( 'wrp_live_secret', $s, false );
		}
		return $s;
	}

	/**
	 * Per-guest signing key (given to that guest's card page and to scanners).
	 *
	 * @param string $pass_code Pass code.
	 */
	public static function key( $pass_code ) {
		return substr( hash_hmac( 'sha256', 'live|' . WRP_Guests::normalize_code( $pass_code ), self::secret() ), 0, 32 );
	}
}
