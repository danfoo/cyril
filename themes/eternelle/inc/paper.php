<?php
/**
 * « Papier aquarelle » sections: paper grain, soft colour washes, painted
 * flower corners and a small watercolour illustration above each title.
 * Everything is generated as SVG here (no image files), then inlined as CSS.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Are the watercolour sections on?
 */
function eternelle_paper_on() {
	$mode = (string) eternelle_mod( 'et_paper' );
	if ( 'on' === $mode ) {
		return true;
	}
	if ( 'off' === $mode ) {
		return false;
	}
	return 'aquarelle' === eternelle_style();
}

/**
 * SVG → CSS url().
 */
function eternelle_svg_url( $svg ) {
	return 'url("data:image/svg+xml,' . rawurlencode( $svg ) . '")';
}

/**
 * Watercolour filter: wobbly, slightly blurred edges like pigment on paper.
 */
function eternelle_wc_filter( $id = 'w', $scale = 9 ) {
	return '<filter id="' . $id . '" x="-20%" y="-20%" width="140%" height="140%"><feTurbulence type="fractalNoise" baseFrequency=".035" numOctaves="3" seed="4"/><feDisplacementMap in="SourceGraphic" scale="' . $scale . '"/><feGaussianBlur stdDeviation=".7"/></filter>';
}

/**
 * A painted flower (layered translucent petals).
 */
function eternelle_wc_flower( $x, $y, $r, $c1, $c2, $c3 ) {
	$out = '';
	for ( $i = 0; $i < 6; $i++ ) {
		$a    = deg2rad( $i * 60 + 15 );
		$out .= sprintf( '<ellipse cx="%.1f" cy="%.1f" rx="%.1f" ry="%.1f" transform="rotate(%d %.1f %.1f)" fill="%s" opacity=".42"/>', $x + cos( $a ) * $r * .55, $y + sin( $a ) * $r * .55, $r * .62, $r * .42, $i * 60 + 15, $x + cos( $a ) * $r * .55, $y + sin( $a ) * $r * .55, $c1 );
	}
	$out .= sprintf( '<circle cx="%.1f" cy="%.1f" r="%.1f" fill="%s" opacity=".5"/>', $x, $y, $r * .55, $c2 );
	$out .= sprintf( '<circle cx="%.1f" cy="%.1f" r="%.1f" fill="%s" opacity=".55"/>', $x + $r * .05, $y - $r * .04, $r * .26, $c3 );
	return $out;
}

/**
 * A painted leafy sprig.
 */
function eternelle_wc_sprig( $x, $y, $len, $ang, $color ) {
	$out = sprintf( '<g transform="translate(%.1f %.1f) rotate(%d)">', $x, $y, $ang );
	$out .= sprintf( '<path d="M0 0C6 -%1$.0f -6 -%2$.0f 2 -%3$.0f" stroke="%4$s" stroke-width="2.2" fill="none" opacity=".6"/>', $len * .35, $len * .7, $len, $color );
	for ( $i = 1; $i <= 6; $i++ ) {
		$t    = $i / 7;
		$side = $i % 2 ? 1 : -1;
		$out .= sprintf( '<ellipse cx="%.1f" cy="%.1f" rx="%.1f" ry="%.1f" transform="rotate(%d %.1f %.1f)" fill="%s" opacity=".38"/>', $side * 9, -$len * $t, 11 - $t * 4, 5 - $t * 1.5, $side * 35, $side * 9, -$len * $t, $color );
	}
	return $out . '</g>';
}

/**
 * Corner bouquet (top-left orientation; mirrored with CSS background position).
 */
function eternelle_wc_corner( $flip_x = false, $flip_y = false ) {
	$body  = eternelle_wc_sprig( 30, 210, 190, 58, '#8fa98a' );
	$body .= eternelle_wc_sprig( 60, 40, 150, 128, '#9fb79a' );
	$body .= eternelle_wc_sprig( 10, 120, 120, 80, '#7f9c7b' );
	$body .= eternelle_wc_flower( 78, 82, 46, '#f2b3ab', '#e8919a', '#c9677a' );
	$body .= eternelle_wc_flower( 150, 44, 30, '#f7cfb0', '#f0b088', '#d98a64' );
	$body .= eternelle_wc_flower( 36, 160, 26, '#f4c4cf', '#e9a2b4', '#cf7790' );
	$body .= '<circle cx="190" cy="96" r="7" fill="#e8919a" opacity=".45"/><circle cx="118" cy="140" r="5" fill="#f0b088" opacity=".5"/><circle cx="208" cy="40" r="4" fill="#e9a2b4" opacity=".5"/>';
	$t = '';
	if ( $flip_x || $flip_y ) {
		$t = sprintf( ' transform="translate(%d %d) scale(%d %d)"', $flip_x ? 260 : 0, $flip_y ? 260 : 0, $flip_x ? -1 : 1, $flip_y ? -1 : 1 );
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 260 260"><defs>' . eternelle_wc_filter() . '</defs><g filter="url(#w)"' . $t . '>' . $body . '</g></svg>';
}

/**
 * Paper grain.
 */
function eternelle_paper_grain() {
	return '<svg xmlns="http://www.w3.org/2000/svg" width="240" height="240"><filter id="n"><feTurbulence type="fractalNoise" baseFrequency=".9" numOctaves="2" stitchTiles="stitch"/><feColorMatrix values="0 0 0 0 .45  0 0 0 0 .35  0 0 0 0 .3  0 0 0 .09 0"/></filter><rect width="240" height="240" filter="url(#n)"/></svg>';
}

/**
 * Small illustration: a watercolour blot with a fine ink drawing on top.
 */
function eternelle_wc_icon( $kind ) {
	$ink   = '#6b4d44';
	$draw  = array(
		'couple'  => '<circle cx="50" cy="56" r="17"/><circle cx="70" cy="56" r="17"/><path d="M56 34l4-7 4 7"/><path d="M57 27h6"/>',
		'story'   => '<path d="M60 80C40 66 30 56 30 44c0-9 7-15 15-15 6 0 11 4 15 9 4-5 9-9 15-9 8 0 15 6 15 15 0 12-10 22-30 36z"/><path d="M44 44c2-5 5-7 9-7" opacity=".6"/>',
		'program' => '<path d="M42 30h14l-2 22c-1 6-4 9-5 9s-4-3-5-9z"/><path d="M49 61v17M42 78h14"/><path d="M66 30h14l-2 22c-1 6-4 9-5 9s-4-3-5-9z"/><path d="M73 61v17M66 78h14"/><path d="M58 22l2-6M62 24l5-3M55 23l-3-5"/>',
		'venue'   => '<path d="M28 80h64"/><path d="M34 80V50h52v30"/><path d="M30 50l30-20 30 20"/><path d="M54 80V64a6 6 0 0 1 12 0v16"/><path d="M40 58h6v8h-6zM74 58h6v8h-6z"/><path d="M60 30v-8l6 3-6 3"/>',
		'gallery' => '<rect x="30" y="38" width="60" height="40" rx="6"/><circle cx="60" cy="58" r="12"/><circle cx="60" cy="58" r="6"/><path d="M48 38l4-7h16l4 7"/><circle cx="82" cy="46" r="2"/>',
		'rsvp'    => '<rect x="28" y="36" width="64" height="42" rx="3"/><path d="M28 38l32 24 32-24"/><path d="M60 70c-6-4-9-7-9-10 0-3 2-5 4.5-5 2 0 3.5 1.2 4.5 3 1-1.8 2.5-3 4.5-3 2.5 0 4.5 2 4.5 5 0 3-3 6-9 10z" fill="#c9677a" stroke="none"/>',
		'gifts'   => '<rect x="34" y="48" width="52" height="34" rx="2"/><path d="M30 40h60v8H30z"/><path d="M60 40v42"/><path d="M60 40c-6-10-18-12-18-4 0 5 10 4 18 4zm0 0c6-10 18-12 18-4 0 5-10 4-18 4z"/>',
		'wishes'  => '<path d="M84 22C60 30 44 52 40 80"/><path d="M84 22c-2 18-14 34-36 40"/><path d="M84 22c-18 4-30 14-38 28"/><path d="M36 86l6-8"/>',
	);
	$blots = array( '#f2c2b9', '#f6d8bd', '#dbe6d3', '#f3cdd6' );
	$c     = $blots[ crc32( $kind ) % 4 ];
	$svg   = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 110"><defs>' . eternelle_wc_filter( 'w', 12 ) . '</defs>';
	$svg  .= '<g filter="url(#w)"><ellipse cx="58" cy="58" rx="42" ry="36" fill="' . $c . '" opacity=".75"/><ellipse cx="72" cy="48" rx="22" ry="18" fill="#fff" opacity=".35"/></g>';
	$svg  .= '<g fill="none" stroke="' . $ink . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' . ( isset( $draw[ $kind ] ) ? $draw[ $kind ] : '' ) . '</g></svg>';
	return $svg;
}

/**
 * The CSS for paper mode.
 */
function eternelle_paper_css() {
	$grain = eternelle_svg_url( eternelle_paper_grain() );
	$tl    = eternelle_svg_url( eternelle_wc_corner() );
	$br    = eternelle_svg_url( eternelle_wc_corner( true, true ) );
	$tr    = eternelle_svg_url( eternelle_wc_corner( true, false ) );
	$bl    = eternelle_svg_url( eternelle_wc_corner( false, true ) );
	$wash  = 'radial-gradient(ellipse 60% 40% at 12% 8%,rgba(242,190,180,.28),transparent 70%),radial-gradient(ellipse 55% 45% at 92% 90%,rgba(205,222,198,.32),transparent 70%),radial-gradient(ellipse 50% 40% at 85% 15%,rgba(246,216,189,.25),transparent 70%)';
	$css   = '.et-paper .et-section,.et-paper .et-footer{background-color:#fbf3ee!important;background-image:' . $tl . ',' . $br . ',' . $wash . ',' . $grain . '!important;background-repeat:no-repeat,no-repeat,no-repeat,no-repeat,no-repeat,repeat!important;background-position:-30px -30px,calc(100% + 30px) calc(100% + 30px),0 0,0 0,0 0,0 0!important;background-size:clamp(170px,22vw,300px),clamp(170px,22vw,300px),100% 100%,100% 100%,100% 100%,240px 240px!important}';
	$css  .= '.et-paper .et-section:nth-of-type(even){background-image:' . $tr . ',' . $bl . ',' . $wash . ',' . $grain . '!important;background-position:calc(100% + 30px) -30px,-30px calc(100% + 30px),0 0,0 0,0 0,0 0!important}';
	foreach ( array( 'couple', 'story', 'program', 'venue', 'gallery', 'rsvp', 'wishes' ) as $k ) {
		$css .= '.et-paper .et-' . $k . ' .et-title:before{background-image:' . eternelle_svg_url( eternelle_wc_icon( $k ) ) . '}';
	}
	return $css;
}

add_filter(
	'body_class',
	function ( $classes ) {
		if ( eternelle_paper_on() ) {
			$classes[] = 'et-paper';
		}
		return $classes;
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( eternelle_paper_on() ) {
			wp_add_inline_style( 'eternelle', eternelle_paper_css() );
		}
	},
	20
);
