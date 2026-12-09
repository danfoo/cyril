<?php
/**
 * Entrance animation of the RSVP page (works without the wedding website,
 * e.g. in "application only" mode). Shown once per visit.
 *
 * @var object $guest
 * @var array  $wedding
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wrp_intro = (string) WRP_Settings::get( 'rsvp_intro' );
if ( ! in_array( $wrp_intro, array( 'luxe', 'envelope' ), true ) ) {
	return;
}
$wrp_first = function ( $s ) {
	$s = trim( (string) $s );
	return '' === $s ? '' : mb_strtoupper( mb_substr( $s, 0, 1 ) );
};
$wrp_a     = $wrp_first( $wedding['partner_a'] );
$wrp_b     = $wrp_first( $wedding['partner_b'] );
$wrp_hello = sprintf( __( '%s, vous avez reçu une invitation', 'wedding-rsvp-pass' ), $guest->first_name );
?>
<link rel="stylesheet" href="<?php echo esc_url( WRP_Public::asset( 'css/intro.css' ) ); ?>">
<?php if ( 'luxe' === $wrp_intro ) : ?>
	<?php
	$wrp_flap   = WRP_Cards::art(
		array(
			array( -19, 300, 12, 18, false, 1.35 ),
			array( -11, 390, 14, -14, true, 1.3 ),
			array( -3, 250, 10, 10, false, 1.2 ),
			array( 5, 420, 15, 16, false, 1.35 ),
			array( 13, 340, 13, -18, true, 1.25 ),
			array( 21, 270, 11, 12, false, 1.3 ),
		),
		260,
		462
	);
	$wrp_corner = WRP_Cards::art(
		array(
			array( 8, 170, 9, 10, true, .9 ),
			array( 34, 130, 8, -10, false, .85 ),
			array( 62, 95, 6, 8, false, .8 ),
		),
		20,
		200
	);
	?>
	<div class="wrp-opening wrp-opening--luxe" data-wrp-opening data-duration="3300" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $wrp_hello ); ?>">
		<div class="wrp-lx__base" aria-hidden="true"></div>
		<svg class="wrp-lx__folds" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="0,100 50,64 100,100"/><polyline points="0,0 50,64 100,0"/></svg>
		<div class="wrp-lx__inside" aria-hidden="true"></div>
		<svg class="wrp-lx__glow" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="0,0 50,64 100,0"/><polyline class="is-low" points="0,100 50,64 100,100"/></svg>
		<svg class="wrp-lx__corner wrp-bo" viewBox="0 0 220 210" aria-hidden="true"><?php echo $wrp_corner; // phpcs:ignore WordPress.Security.EscapeOutput -- SVG generated from numbers only. ?></svg>
		<div class="wrp-lx__flap" aria-hidden="true">
			<svg class="wrp-lx__art wrp-bo" viewBox="0 0 520 470" preserveAspectRatio="xMidYMax meet"><?php echo $wrp_flap; // phpcs:ignore WordPress.Security.EscapeOutput ?></svg>
		</div>
		<button class="wrp-lx__seal" type="button" data-wrp-opening-open>
			<span class="wrp-lx__wax" aria-hidden="true"><span><?php echo esc_html( $wrp_a ); ?><em>&amp;</em><?php echo esc_html( $wrp_b ); ?></span></span>
			<span class="wrp-sr"><?php esc_html_e( 'Ouvrir l’invitation', 'wedding-rsvp-pass' ); ?></span>
		</button>
		<div class="wrp-lx__text">
			<p class="wrp-lx__hello"><?php echo esc_html( $wrp_hello ); ?></p>
			<p class="wrp-lx__tap"><?php esc_html_e( 'Touchez le sceau pour ouvrir', 'wedding-rsvp-pass' ); ?></p>
		</div>
		<div class="wrp-lx__flash" aria-hidden="true"></div>
		<button type="button" class="wrp-opening__skip" data-wrp-opening-skip><?php esc_html_e( 'Passer', 'wedding-rsvp-pass' ); ?></button>
	</div>
<?php else : ?>
	<div class="wrp-opening wrp-opening--envelope" data-wrp-opening data-duration="2400" role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( $wrp_hello ); ?>">
		<div class="wrp-ev__scene">
			<p class="wrp-kicker wrp-ev__hint"><?php echo esc_html( $wrp_hello ); ?></p>
			<div class="wrp-ev">
				<div class="wrp-ev__back"></div>
				<div class="wrp-ev__letter">
					<p class="wrp-kicker"><?php esc_html_e( 'Save the date', 'wedding-rsvp-pass' ); ?></p>
					<p class="wrp-ev__names"><?php echo esc_html( $wedding['partner_a'] ); ?> <em>&amp;</em> <?php echo esc_html( $wedding['partner_b'] ); ?></p>
					<p class="wrp-ev__date"><?php echo esc_html( ucfirst( $wedding['date'] ) ); ?></p>
				</div>
				<div class="wrp-ev__front"></div>
				<div class="wrp-ev__flap"></div>
				<button class="wrp-ev__seal" type="button" data-wrp-opening-open>
					<span class="wrp-ev__wax" aria-hidden="true"><?php echo esc_html( $wrp_a ); ?><em>&amp;</em><?php echo esc_html( $wrp_b ); ?></span>
					<span class="wrp-sr"><?php esc_html_e( 'Ouvrir l’invitation', 'wedding-rsvp-pass' ); ?></span>
				</button>
			</div>
			<p class="wrp-ev__tap"><?php esc_html_e( 'Touchez le sceau pour ouvrir', 'wedding-rsvp-pass' ); ?></p>
		</div>
		<button type="button" class="wrp-opening__skip" data-wrp-opening-skip><?php esc_html_e( 'Passer', 'wedding-rsvp-pass' ); ?></button>
	</div>
<?php endif; ?>
<script>
(function () {
	var el = document.querySelector('[data-wrp-opening]');
	if (!el) { return; }
	var key = 'wrp_intro_' + <?php echo wp_json_encode( substr( md5( (string) $guest->token ), 0, 10 ) ); ?>;
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var seen = false;
	try { seen = sessionStorage.getItem(key) === '1'; } catch (e) {}
	if (seen || reduce) { el.remove(); return; }
	document.documentElement.classList.add('wrp-opening-on');
	function finish(delay) {
		try { sessionStorage.setItem(key, '1'); } catch (e) {}
		setTimeout(function () {
			el.classList.add('is-gone');
			document.documentElement.classList.remove('wrp-opening-on');
			setTimeout(function () { el.remove(); }, 1100);
		}, delay);
	}
	el.querySelector('[data-wrp-opening-open]').addEventListener('click', function () {
		if (el.classList.contains('is-open')) { return; }
		el.classList.add('is-open');
		finish(parseInt(el.getAttribute('data-duration'), 10) || 2400);
	});
	el.querySelector('[data-wrp-opening-skip]').addEventListener('click', function () { finish(0); });
})();
</script>
