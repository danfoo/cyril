<?php
/**
 * Intro: a full-screen dark envelope with glowing gold botanicals and a copper
 * wax seal. On tap the seal warms up, the flap lifts and golden light pours out.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Bouquet fanning up from the flap tip (origin 260,430 in a 520×440 box).
$flap_art = eternelle_bouquet(
	array(
		array( -19, 300, 12, 18, false, 1.35 ),
		array( -11, 390, 14, -14, true, 1.3 ),
		array( -3, 250, 10, 10, false, 1.2 ),
		array( 5, 420, 15, 16, false, 1.35 ),
		array( 13, 340, 13, -18, true, 1.25 ),
		array( 21, 270, 11, 12, false, 1.3 ),
	)
);
// Small sprig in the lower-left corner.
$corner_art = eternelle_bouquet(
	array(
		array( 8, 170, 9, 10, true, .9 ),
		array( 34, 130, 8, -10, false, .85 ),
		array( 62, 95, 6, 8, false, .8 ),
	)
);
// Emblem pressed into the wax.
$emblem = eternelle_branch( 34, 8, 3, false, .42 );
?>
<div class="et-envelope et-intro--luxe" data-envelope data-duration="3300"<?php echo is_customize_preview() ? ' data-always' : ''; ?> role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( eternelle_mod( 'et_envelope_text' ) ); ?>">
	<div class="et-lx__base" aria-hidden="true"></div>
	<svg class="et-lx__folds" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="0,100 50,64 100,100"/><polyline points="0,0 50,64 100,0"/></svg>
	<div class="et-lx__inside" aria-hidden="true"></div>
	<svg class="et-lx__glow" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="0,0 50,64 100,0"/><polyline class="is-low" points="0,100 50,64 100,100"/></svg>
	<svg class="et-lx__corner et-bo" viewBox="-20 -200 220 210" aria-hidden="true"><?php echo $corner_art; // phpcs:ignore WordPress.Security.EscapeOutput -- generated SVG, numbers only. ?></svg>

	<div class="et-lx__flap" aria-hidden="true">
		<svg class="et-lx__art et-bo" viewBox="0 0 520 470" preserveAspectRatio="xMidYMax meet"><g transform="translate(260 462)"><?php echo $flap_art; // phpcs:ignore WordPress.Security.EscapeOutput ?></g></svg>
	</div>

	<button class="et-lx__seal" type="button" data-envelope-open>
		<span class="et-lx__wax" aria-hidden="true">
			<svg viewBox="-20 -40 40 44"><?php echo $emblem; // phpcs:ignore WordPress.Security.EscapeOutput ?></svg>
		</span>
		<span class="screen-reader-text"><?php esc_html_e( 'Ouvrir l’invitation', 'eternelle' ); ?></span>
	</button>

	<div class="et-lx__text">
		<p class="et-kicker"><?php echo esc_html( eternelle_mod( 'et_envelope_text' ) ); ?></p>
		<p class="et-lx__tap"><?php esc_html_e( 'Touchez le sceau pour ouvrir', 'eternelle' ); ?></p>
	</div>
	<div class="et-lx__flash" aria-hidden="true"></div>
	<button type="button" class="et-envelope__skip" data-envelope-skip><?php esc_html_e( 'Passer', 'eternelle' ); ?></button>
</div>
