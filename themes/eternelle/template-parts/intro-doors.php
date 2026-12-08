<?php
/**
 * Intro: an arched double door that swings open, then we walk through it.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$ini = eternelle_initials();
?>
<div class="et-envelope et-intro--doors" data-envelope data-duration="2600"<?php echo is_customize_preview() ? ' data-always' : ''; ?> role="dialog" aria-modal="true" aria-label="<?php echo esc_attr( eternelle_mod( 'et_envelope_text' ) ); ?>">
	<div class="et-doors__bg" aria-hidden="true"></div>
	<div class="et-doors__scene">
		<p class="et-kicker et-intro__hint"><?php echo esc_html( eternelle_mod( 'et_envelope_text' ) ); ?></p>
		<div class="et-doors">
			<div class="et-doors__light" aria-hidden="true"></div>
			<div class="et-door et-door--l" aria-hidden="true"><i class="et-door__panel"></i><i class="et-door__panel"></i><b class="et-door__knob"></b></div>
			<div class="et-door et-door--r" aria-hidden="true"><i class="et-door__panel"></i><i class="et-door__panel"></i><b class="et-door__knob"></b></div>
			<div class="et-doors__frame" aria-hidden="true"></div>
			<button class="et-intro__open et-doors__medal" type="button" data-envelope-open>
				<span class="et-intro__medal" aria-hidden="true"><?php echo esc_html( $ini['a'] ); ?><em>&amp;</em><?php echo esc_html( $ini['b'] ); ?></span>
				<span class="screen-reader-text"><?php esc_html_e( 'Ouvrir l’invitation', 'eternelle' ); ?></span>
			</button>
		</div>
		<p class="et-intro__names et-intro__names--sm"><?php echo esc_html( eternelle_mod( 'et_partner_a' ) ); ?> <em>&amp;</em> <?php echo esc_html( eternelle_mod( 'et_partner_b' ) ); ?></p>
		<p class="et-envelope__tap"><?php esc_html_e( 'Touchez le médaillon pour entrer', 'eternelle' ); ?></p>
	</div>
	<button type="button" class="et-envelope__skip" data-envelope-skip><?php esc_html_e( 'Passer', 'eternelle' ); ?></button>
</div>
