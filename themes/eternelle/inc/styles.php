<?php
/**
 * Site styles ("design presets") and home page layouts.
 *
 * A style changes the whole look in one click: colours, fonts, the mood of the
 * home page (dark or light), section backgrounds and the default hero layout.
 * Colours chosen by hand in the Customizer still win over the style's colours.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Styles: label, Google fonts, colours, light hero?, default layout.
 */
function eternelle_styles() {
	return array(
		'eternelle' => array(
			'label'  => __( 'Éternelle : nuit chaude & or (style d’origine)', 'eternelle' ),
			'fonts'  => 'family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Great+Vibes&family=Montserrat:wght@300;400;500;600',
			'colors' => array(),
			'light'  => false,
			'layout' => 'center',
		),
		'aquarelle' => array(
			'label'  => __( 'Aquarelle : rose poudré, tons doux, accueil clair', 'eternelle' ),
			'fonts'  => 'family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Pinyon+Script&family=Montserrat:wght@300;400;500;600',
			'colors' => array( 'et_color_gold' => '#b98568', 'et_color_blush' => '#f6e1da', 'et_color_ink' => '#4a3631', 'et_color_sage' => '#9fb39a' ),
			'light'  => true,
			'layout' => 'arch',
		),
		'boheme'    => array(
			'label'  => __( 'Bohème terracotta : sable, terre cuite & olivier', 'eternelle' ),
			'fonts'  => 'family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Allura&family=Jost:wght@300;400;500;600',
			'colors' => array( 'et_color_gold' => '#b5653f', 'et_color_blush' => '#efd9c7', 'et_color_ink' => '#3d2b22', 'et_color_sage' => '#8a8c5a' ),
			'light'  => true,
			'layout' => 'split',
		),
		'emeraude'  => array(
			'label'  => __( 'Émeraude Art déco : vert profond & or', 'eternelle' ),
			'fonts'  => 'family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Italiana&family=Josefin+Sans:wght@300;400;600',
			'colors' => array( 'et_color_gold' => '#c9a55c', 'et_color_blush' => '#e4ece6', 'et_color_ink' => '#12352e', 'et_color_sage' => '#5f8a74' ),
			'light'  => false,
			'layout' => 'frame',
		),
		'moderne'   => array(
			'label'  => __( 'Moderne épuré : blanc, noir & typographie éditoriale', 'eternelle' ),
			'fonts'  => 'family=Bodoni+Moda:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@300;400;500;600',
			'colors' => array( 'et_color_gold' => '#a8683f', 'et_color_blush' => '#efe7df', 'et_color_ink' => '#1c1b19', 'et_color_sage' => '#8f9a86' ),
			'light'  => true,
			'layout' => 'split',
		),
		'wax'       => array(
			'label'  => __( 'Wax chic : indigo, terracotta & motifs wax', 'eternelle' ),
			'fonts'  => 'family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Allura&family=Montserrat:wght@300;400;500;600',
			'colors' => array( 'et_color_gold' => '#c8501f', 'et_color_blush' => '#f6e3c8', 'et_color_ink' => '#2b1d16', 'et_color_sage' => '#127474' ),
			'light'  => false,
			'layout' => 'center',
		),
		'nuit'      => array(
			'label'  => __( 'Bleu nuit & argent : ciel étoilé', 'eternelle' ),
			'fonts'  => 'family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Great+Vibes&family=Montserrat:wght@300;400;500;600',
			'colors' => array( 'et_color_gold' => '#7d8bab', 'et_color_blush' => '#e6eaf3', 'et_color_ink' => '#16213f', 'et_color_sage' => '#8fa3b8' ),
			'light'  => false,
			'layout' => 'center',
		),
	);
}

/**
 * Current style key.
 */
function eternelle_style() {
	$s = (string) eternelle_mod( 'et_style' );
	return isset( eternelle_styles()[ $s ] ) ? $s : 'eternelle';
}

/**
 * Home page layouts.
 */
function eternelle_hero_layouts() {
	return array(
		'auto'   => __( 'Selon le style choisi', 'eternelle' ),
		'center' => __( 'Centré plein écran', 'eternelle' ),
		'split'  => __( 'Deux colonnes : texte + photo', 'eternelle' ),
		'arch'   => __( 'Photo dans une arche', 'eternelle' ),
		'frame'  => __( 'Carte encadrée sur la photo', 'eternelle' ),
		'slideshow' => __( 'Diaporama plein écran (jusqu’à 5 photos)', 'eternelle' ),
		'polaroid'  => __( 'Polaroïds : 3 photos autour des prénoms', 'eternelle' ),
		'collage'   => __( 'Collage : prénoms + mosaïque de 3 photos', 'eternelle' ),
		'circle'    => __( 'Médaillon : photo ronde et feuillage doré', 'eternelle' ),
	);
}

/**
 * Effective hero layout.
 */
function eternelle_hero_layout() {
	$l = (string) eternelle_mod( 'et_hero_layout' );
	if ( ! isset( eternelle_hero_layouts()[ $l ] ) || 'auto' === $l ) {
		$l = eternelle_styles()[ eternelle_style() ]['layout'];
	}
	return $l;
}

/**
 * Colour for a Customizer key: the couple's own choice, else the style's, else the theme default.
 */
function eternelle_style_color( $key, $fallback ) {
	$defaults = eternelle_defaults();
	$val      = sanitize_hex_color( (string) get_theme_mod( $key, '' ) );
	$default  = isset( $defaults[ $key ] ) ? strtolower( $defaults[ $key ] ) : '';
	if ( $val && strtolower( $val ) !== $default ) {
		return $val;
	}
	$style = eternelle_styles()[ eternelle_style() ];
	if ( isset( $style['colors'][ $key ] ) ) {
		return $style['colors'][ $key ];
	}
	return $default ? $default : $fallback;
}

add_filter(
	'eternelle_fonts_url',
	function ( $url ) {
		$style = eternelle_styles()[ eternelle_style() ];
		return 'https://fonts.googleapis.com/css2?' . $style['fonts'] . '&display=swap';
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		$style     = eternelle_style();
		$classes[] = 'et-style-' . $style;
		if ( eternelle_styles()[ $style ]['light'] ) {
			$classes[] = 'et-hero-light';
		}
		return $classes;
	}
);
