<?php
/**
 * The wedding's places (ceremony, reception) as cards with an itinerary link.
 *
 * @var array $wedding
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( empty( $wedding['places'] ) ) {
	return;
}
?>
<div class="wrp-places">
	<?php foreach ( $wedding['places'] as $wrp_place ) : ?>
		<div class="wrp-place">
			<span class="wrp-place__icon" aria-hidden="true"><?php echo esc_html( $wrp_place['icon'] ); ?></span>
			<p class="wrp-place__label"><?php echo esc_html( $wrp_place['label'] ); ?><?php if ( $wrp_place['time'] ) : ?> <b>· <?php echo esc_html( $wrp_place['time'] ); ?></b><?php endif; ?></p>
			<p class="wrp-place__name"><?php echo esc_html( $wrp_place['name'] ); ?></p>
			<?php if ( $wrp_place['address'] ) : ?>
				<p class="wrp-place__addr"><?php echo esc_html( $wrp_place['address'] ); ?></p>
			<?php endif; ?>
			<?php if ( $wrp_place['map'] ) : ?>
				<a class="wrp-place__map" href="<?php echo esc_url( $wrp_place['map'] ); ?>" target="_blank" rel="noopener">📍 <?php esc_html_e( 'Itinéraire', 'wedding-rsvp-pass' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endforeach; ?>
</div>
