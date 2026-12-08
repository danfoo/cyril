<?php
/**
 * Intro: satin curtains that part to reveal the site.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ini = eternelle_initials();
?>
<div class="et-envelope et-intro--curtains" data-envelope data-duration="2200"<?php echo is_customize_preview() ? ' data-always' : ''; ?> role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( eternelle_mod( 'et_envelope_text' ) ); ?>">
	<div class="et-cur et-cur--l" aria-hidden="true"><i class="et-cur__tie"></i></div>
	<div class="et-cur et-cur--r" aria-hidden="true"><i class="et-cur__tie"></i></div>
	<div class="et-cur__valance" aria-hidden="true"></div>
	<div class="et-intro__center">
		<p class="et-kicker et-intro__hint"><?php echo esc_html( eternelle_mod( 'et_envelope_text' ) ); ?></p>
		<p class="et-intro__names"><?php echo esc_html( eternelle_mod( 'et_partner_a' ) ); ?> <em>&amp;</em> <?php echo esc_html( eternelle_mod( 'et_partner_b' ) ); ?></p>
		<p class="et-intro__date"><?php echo esc_html( eternelle_date( 'd . m . Y' ) ); ?></p>
		<button class="et-intro__open" type="button" data-envelope-open>
			<span class="et-intro__medal" aria-hidden="true"><?php echo esc_html( $ini['a'] ); ?><em>&amp;</em><?php echo esc_html( $ini['b'] ); ?></span>
			<span class="et-intro__label"><?php esc_html_e( 'Ouvrir l’invitation', 'eternelle' ); ?></span>
		</button>
	</div>
	<button type="button" class="et-envelope__skip" data-envelope-skip><?php esc_html_e( 'Passer', 'eternelle' ); ?></button>
</div>
