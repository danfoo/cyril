<?php
/**
 * Animated hero.
 *
 * Accepts optional $args (used by the Elementor widget):
 * kicker, quote, cta, cta_url, image (URL), countdown, monogram, scroll, full, wave, venue.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$args = wp_parse_args(
	isset( $args ) && is_array( $args ) ? $args : array(),
	array(
		'kicker'    => eternelle_mod( 'et_hero_kicker' ),
		'quote'     => eternelle_mod( 'et_hero_quote' ),
		'cta'       => eternelle_mod( 'et_show_rsvp' ) ? eternelle_mod( 'et_hero_cta' ) : '',
		'cta_url'   => '#rsvp',
		'image'     => eternelle_image_url( 'et_hero_image', 'eternelle-hero' ),
		'countdown' => true,
		'monogram'  => true,
		'scroll'    => true,
		'full'      => true,
		'wave'      => true,
		'venue'     => true,
		'id'        => 'accueil',
	)
);
$img = $args['image'];
$ini = eternelle_initials();
$a   = eternelle_mod( 'et_partner_a' );
$b   = eternelle_mod( 'et_partner_b' );

$letters = function ( $name, $start ) {
	$out   = '';
	$chars = preg_split( '//u', $name, -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $chars as $i => $ch ) {
		$out .= '<span style="--i:' . ( $start + $i ) . '">' . ( ' ' === $ch ? '&nbsp;' : esc_html( $ch ) ) . '</span>';
	}
	return $out;
};
$len_a   = count( preg_split( '//u', $a, -1, PREG_SPLIT_NO_EMPTY ) );
$anim    = (string) eternelle_mod( 'et_hero_anim' );
$anim    = isset( eternelle_hero_anims()[ $anim ] ) ? $anim : 'blur';
$layout  = function_exists( 'eternelle_hero_layout' ) ? eternelle_hero_layout() : 'center';
// All the photos chosen for the home page (cover + extra photos).
$photos = array();
foreach ( array( '', '_2', '_3', '_4', '_5' ) as $sfx ) {
	$u = '' === $sfx ? $img : eternelle_image_url( 'et_hero_image' . $sfx, 'eternelle-hero' );
	if ( $u ) {
		$photos[] = $u;
	}
}
$object_layout = in_array( $layout, array( 'polaroid', 'collage', 'circle' ), true );
if ( $object_layout ) {
	$img = ''; // Photos are shown as objects; the background keeps the style's colours.
} elseif ( 'slideshow' === $layout && ! $img && $photos ) {
	$img = $photos[0];
}
$classes = 'et-hero et-hero--' . $layout . ' et-hero--anim-' . $anim . ( $img ? ' has-image' : '' ) . ( $args['full'] ? '' : ' et-hero--auto' ) . ( $args['wave'] ? '' : ' et-hero--nowave' );
$first   = (string) key( eternelle_sections() );
?>
<section class="<?php echo esc_attr( $classes ); ?>"<?php echo $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : ''; ?> data-hero>
	<div class="et-hero__media" aria-hidden="true">
		<?php if ( 'slideshow' === $layout && count( $photos ) > 1 ) : ?>
			<div class="et-hero__slides" data-slides>
				<?php foreach ( $photos as $k => $u ) : ?>
					<div class="et-hero__slide<?php echo 0 === $k ? ' is-on' : ''; ?>" style="background-image:url('<?php echo esc_url( $u ); ?>')"></div>
				<?php endforeach; ?>
			</div>
		<?php elseif ( $img ) : ?>
			<div class="et-hero__img" style="background-image:url('<?php echo esc_url( $img ); ?>')" data-parallax="0.35"></div>
		<?php else : ?>
			<div class="et-hero__aurora"><i></i><i></i><i></i></div>
			<div class="et-hero__ph"><span><?php echo esc_html( $ini['a'] ); ?><em>&amp;</em><?php echo esc_html( $ini['b'] ); ?></span></div>
		<?php endif; ?>
		<div class="et-hero__veil"></div>
		<canvas class="et-hero__fx" data-fx></canvas>
	</div>
	<?php
	if ( eternelle_mod( 'et_fx_lights' ) ) :
		// String lights: two scallops across the top (quadratic curves in a 1440×170 box).
		$swags = array( array( 0, 6, 360, 150, 720, 18 ), array( 720, 18, 1080, 150, 1440, 6 ) );
		$bulbs = '';
		$n     = 0;
		foreach ( $swags as $sw ) {
			for ( $k = 1; $k <= 9; $k++ ) {
				$t      = $k / 10;
				$x      = ( 1 - $t ) * ( 1 - $t ) * $sw[0] + 2 * ( 1 - $t ) * $t * $sw[2] + $t * $t * $sw[4];
				$y      = ( 1 - $t ) * ( 1 - $t ) * $sw[1] + 2 * ( 1 - $t ) * $t * $sw[3] + $t * $t * $sw[5];
				$bulbs .= sprintf( '<i style="left:%.2f%%;top:%.2f%%;--d:%.2fs"></i>', $x / 14.4, $y / 1.7, ( $n * 0.37 ) % 3 + ( $n % 4 ) * 0.21 );
				$n++;
			}
		}
		?>
		<div class="et-lights" aria-hidden="true">
			<svg viewBox="0 0 1440 170" preserveAspectRatio="none"><path d="M0 6Q360 150 720 18Q1080 150 1440 6"/></svg>
			<?php echo $bulbs; // phpcs:ignore WordPress.Security.EscapeOutput -- numbers only. ?>
		</div>
	<?php endif; ?>

	<?php if ( eternelle_mod( 'et_hero_frame' ) ) : ?>
		<?php
		$frame = eternelle_bouquet(
			array(
				array( 100, 260, 11, 14, false, 1.1 ),
				array( 128, 220, 10, -12, true, 1 ),
				array( 152, 170, 8, 10, false, .95 ),
				array( 172, 120, 6, -8, false, .9 ),
			)
		);
		?>
		<svg class="et-frame et-frame--l et-bo" viewBox="-10 -10 300 300" aria-hidden="true"><?php echo $frame; // phpcs:ignore WordPress.Security.EscapeOutput -- generated SVG, numbers only. ?></svg>
		<svg class="et-frame et-frame--r et-bo" viewBox="-10 -10 300 300" aria-hidden="true"><?php echo $frame; // phpcs:ignore WordPress.Security.EscapeOutput ?></svg>
	<?php endif; ?>
	<?php if ( $object_layout ) : ?>
		<?php
		$need  = 'circle' === $layout ? 1 : 3;
		$shown = array_slice( $photos, 0, $need );
		while ( count( $shown ) < $need ) {
			$shown[] = '';
		}
		?>
		<div class="et-hero__photos et-hero__photos--<?php echo esc_attr( $layout ); ?>" aria-hidden="true">
			<?php foreach ( $shown as $k => $u ) : ?>
				<figure class="et-photo et-photo--<?php echo (int) $k + 1; ?>">
					<span class="et-photo__img<?php echo $u ? '' : ' is-empty'; ?>"<?php echo $u ? ' style="background-image:url(\'' . esc_url( $u ) . '\')"' : ''; ?>><?php if ( ! $u ) : ?><b><?php echo esc_html( $ini['a'] ); ?><em>&amp;</em><?php echo esc_html( $ini['b'] ); ?></b><?php endif; ?></span>
				</figure>
			<?php endforeach; ?>
			<?php if ( 'circle' === $layout ) : ?>
				<?php
				$ring = eternelle_bouquet(
					array(
						array( -30, 150, 9, 10, true, 1 ),
						array( -62, 110, 7, -8, false, .95 ),
						array( -95, 80, 6, 6, false, .9 ),
					)
				);
				?>
				<svg class="et-medal__leaves et-bo et-medal__leaves--l" viewBox="-170 -170 200 200"><?php echo $ring; // phpcs:ignore WordPress.Security.EscapeOutput -- generated SVG. ?></svg>
				<svg class="et-medal__leaves et-bo et-medal__leaves--r" viewBox="-170 -170 200 200"><?php echo $ring; // phpcs:ignore WordPress.Security.EscapeOutput ?></svg>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="et-hero__content">
		<?php if ( $args['monogram'] ) : ?>
		<div class="et-monogram" aria-hidden="true">
			<svg viewBox="0 0 200 200">
				<defs>
					<linearGradient id="etGold" x1="0" y1="0" x2="1" y2="1">
						<stop offset="0" stop-color="#f3dfb5"/><stop offset=".5" stop-color="var(--et-gold)"/><stop offset="1" stop-color="#8c6a36"/>
					</linearGradient>
				</defs>
				<circle class="et-mono__ring" cx="100" cy="100" r="88"/>
				<circle class="et-mono__ring et-mono__ring--2" cx="100" cy="100" r="80"/>
				<g class="et-mono__leaves">
					<path d="M100 186c-30-2-58-20-70-50 14 6 22 4 30-2-14-2-26-12-30-24 12 4 22 2 28-4-12-6-20-18-20-30 10 8 20 8 28 4"/>
					<path d="M100 186c30-2 58-20 70-50-14 6-22 4-30-2 14-2 26-12 30-24-12 4-22 2-28-4 12-6 20-18 20-30-10 8-20 8-28 4"/>
				</g>
				<text x="100" y="114" text-anchor="middle" class="et-mono__txt"><?php echo esc_html( $ini['a'] . ' & ' . $ini['b'] ); ?></text>
			</svg>
		</div>
		<?php endif; ?>

		<?php if ( $args['kicker'] ) : ?>
			<p class="et-hero__kicker"><span></span><?php echo esc_html( $args['kicker'] ); ?><span></span></p>
		<?php endif; ?>
		<h1 class="et-hero__names">
			<span class="et-hero__name"><?php echo $letters( $a, 0 ); // phpcs:ignore ?></span>
			<span class="et-hero__amp" style="--i:<?php echo (int) $len_a; ?>">&amp;</span>
			<span class="et-hero__name"><?php echo $letters( $b, $len_a + 1 ); // phpcs:ignore ?></span>
		</h1>
		<p class="et-hero__date"><span class="et-shimmer"><?php echo esc_html( eternelle_date( 'j F Y' ) ); ?></span></p>
		<?php if ( $args['venue'] ) : ?>
			<p class="et-hero__venue"><?php echo esc_html( eternelle_mod( 'et_venue' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $args['quote'] ) : ?>
			<p class="et-hero__quote">« <?php echo esc_html( $args['quote'] ); ?> »</p>
		<?php endif; ?>

		<?php if ( $args['countdown'] ) : ?>
			<?php get_template_part( 'template-parts/countdown' ); ?>
		<?php endif; ?>

		<?php if ( $args['cta'] ) : ?>
			<a class="et-btn et-btn--glow" href="<?php echo esc_url( $args['cta_url'] ); ?>"><?php echo esc_html( $args['cta'] ); ?></a>
		<?php endif; ?>
	</div>

	<?php if ( $args['scroll'] && $first ) : ?>
		<a class="et-scroll" href="#<?php echo esc_attr( $first ); ?>" aria-label="<?php esc_attr_e( 'Défiler', 'eternelle' ); ?>"><span></span></a>
	<?php endif; ?>
	<?php if ( $args['wave'] ) : ?>
		<svg class="et-hero__wave" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60c240 50 480 70 720 40s480-90 720-40v60H0z"/></svg>
	<?php endif; ?>
</section>
