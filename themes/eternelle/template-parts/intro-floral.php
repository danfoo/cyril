<?php
/**
 * Intro: a floral wreath draws itself around the monogram; on open we fly through it.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ini = eternelle_initials();

// Leaves and flowers placed around the circle (deterministic layout).
$deco = '';
for ( $i = 0; $i < 40; $i++ ) {
	$ang   = $i * ( 360 / 40 ) + ( $i % 2 ? 6 : -6 );
	$r     = 132 + ( $i % 3 ) * 4;
	$x     = 160 + $r * cos( deg2rad( $ang ) );
	$y     = 160 + $r * sin( deg2rad( $ang ) );
	$rot   = $ang + ( $i % 2 ? 60 : 120 );
	$delay = number_format( 0.6 + $i * 0.035, 2, '.', '' );
	$deco .= sprintf( '<g transform="rotate(%3$.1f %1$.1f %2$.1f)"><ellipse class="et-wreath__leaf%5$s" cx="%1$.1f" cy="%2$.1f" rx="14" ry="5.6" style="animation-delay:%4$ss"/></g>', $x, $y, $rot, $delay, $i % 3 ? '' : ' is-dark' );
}
$flowers = '';
foreach ( array( 18, 62, 118, 162, 208, 252, 298, 342 ) as $k => $ang ) {
	$x       = 160 + 134 * cos( deg2rad( $ang ) );
	$y       = 160 + 134 * sin( deg2rad( $ang ) );
	$size    = $k % 2 ? 9 : 12;
	$delay   = number_format( 1.5 + $k * 0.12, 2, '.', '' );
	$petals  = '';
	for ( $p = 0; $p < 5; $p++ ) {
		$petals .= sprintf( '<ellipse rx="%1$.1f" ry="%2$.1f" cy="-%2$.1f" transform="rotate(%3$d)"/>', $size * 0.48, $size * 0.62, $p * 72 );
	}
	$flowers .= sprintf( '<g class="et-wreath__flower%5$s" transform="translate(%1$.1f %2$.1f)"><g style="animation-delay:%3$ss">%4$s<circle r="%6$.1f" class="et-wreath__heart"/></g></g>', $x, $y, $delay, $petals, $k % 2 ? ' is-blush' : '', $size * 0.32 );
}
?>
<div class="et-envelope et-intro--floral" data-envelope data-duration="1500"<?php echo is_customize_preview() ? ' data-always' : ''; ?> role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( eternelle_mod( 'et_envelope_text' ) ); ?>">
	<div class="et-floral__bg" aria-hidden="true"></div>
	<div class="et-floral__scene">
		<p class="et-kicker et-intro__hint"><?php echo esc_html( eternelle_mod( 'et_envelope_text' ) ); ?></p>
		<button class="et-wreath" type="button" data-envelope-open>
			<svg viewBox="0 0 320 320" aria-hidden="true">
				<circle class="et-wreath__ring" cx="160" cy="160" r="132"/>
				<circle class="et-wreath__ring et-wreath__ring--in" cx="160" cy="160" r="112"/>
				<?php echo $deco . $flowers; // phpcs:ignore WordPress.Security.EscapeOutput -- numbers only. ?>
			</svg>
			<span class="et-wreath__mono" aria-hidden="true"><?php echo esc_html( $ini['a'] ); ?><em>&amp;</em><?php echo esc_html( $ini['b'] ); ?></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Ouvrir l’invitation', 'eternelle' ); ?></span>
		</button>
		<p class="et-intro__names et-intro__names--sm"><?php echo esc_html( eternelle_mod( 'et_partner_a' ) ); ?> <em>&amp;</em> <?php echo esc_html( eternelle_mod( 'et_partner_b' ) ); ?></p>
		<p class="et-intro__date"><?php echo esc_html( eternelle_date( 'd . m . Y' ) ); ?></p>
		<p class="et-envelope__tap"><?php esc_html_e( 'Touchez la couronne pour entrer', 'eternelle' ); ?></p>
	</div>
	<button type="button" class="et-envelope__skip" data-envelope-skip><?php esc_html_e( 'Passer', 'eternelle' ); ?></button>
</div>
