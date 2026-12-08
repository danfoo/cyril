<?php
/**
 * Intro: a gatefold invitation (two lace panels tied with a ribbon and a wax seal).
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ini = eternelle_initials();
?>
<div class="et-envelope et-intro--gatefold" data-envelope data-duration="2100"<?php echo is_customize_preview() ? ' data-always' : ''; ?> role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( eternelle_mod( 'et_envelope_text' ) ); ?>">
	<div class="et-gate et-gate--l" aria-hidden="true">
		<div class="et-gate__lace"></div>
		<p class="et-gate__name"><?php echo esc_html( eternelle_mod( 'et_partner_a' ) ); ?></p>
	</div>
	<div class="et-gate et-gate--r" aria-hidden="true">
		<div class="et-gate__lace"></div>
		<p class="et-gate__name"><?php echo esc_html( eternelle_mod( 'et_partner_b' ) ); ?></p>
	</div>
	<div class="et-gate__ribbon" aria-hidden="true"></div>
	<div class="et-gate__top">
		<p class="et-kicker et-intro__hint"><?php echo esc_html( eternelle_mod( 'et_envelope_text' ) ); ?></p>
	</div>
	<button class="et-env__seal et-gate__seal" type="button" data-envelope-open>
		<span class="et-env__seal-wax" aria-hidden="true"><?php echo esc_html( $ini['a'] ); ?><em>&amp;</em><?php echo esc_html( $ini['b'] ); ?></span>
		<span class="screen-reader-text"><?php esc_html_e( 'Ouvrir l’invitation', 'eternelle' ); ?></span>
	</button>
	<div class="et-gate__bottom">
		<p class="et-intro__date"><?php echo esc_html( eternelle_date( 'd . m . Y' ) ); ?></p>
		<p class="et-envelope__tap"><?php esc_html_e( 'Touchez le sceau pour ouvrir', 'eternelle' ); ?></p>
	</div>
	<button type="button" class="et-envelope__skip" data-envelope-skip><?php esc_html_e( 'Passer', 'eternelle' ); ?></button>
</div>
