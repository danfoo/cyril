<?php
/**
 * Botanical line-art generator (gold branches, leaves and flowers) used by the
 * « luxe » envelope intro and the hero foliage frame. Everything is drawn in
 * code, so there is no image to load and it stays sharp on every screen.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * A branch growing upwards from (0,0): a curved stem with alternate leaves,
 * optionally ending with a flower. Returns SVG markup (paths use pathLength=1
 * so they can be "drawn" with CSS).
 *
 * @param float $len    Stem length.
 * @param int   $leaves Number of leaves.
 * @param float $bend   Stem curvature (+/-).
 * @param bool  $flower Add a flower at the tip.
 * @param float $leaf   Leaf size factor.
 */
function eternelle_branch( $len, $leaves = 9, $bend = 14, $flower = false, $leaf = 1.0 ) {
	$p0 = array( 0, 0 );
	$p1 = array( $bend, -$len * 0.35 );
	$p2 = array( -$bend * 0.8, -$len * 0.7 );
	$p3 = array( $bend * 0.3, -$len );

	$pt = function ( $t ) use ( $p0, $p1, $p2, $p3 ) {
		$u = 1 - $t;
		$x = $u * $u * $u * $p0[0] + 3 * $u * $u * $t * $p1[0] + 3 * $u * $t * $t * $p2[0] + $t * $t * $t * $p3[0];
		$y = $u * $u * $u * $p0[1] + 3 * $u * $u * $t * $p1[1] + 3 * $u * $t * $t * $p2[1] + $t * $t * $t * $p3[1];
		$dx = 3 * $u * $u * ( $p1[0] - $p0[0] ) + 6 * $u * $t * ( $p2[0] - $p1[0] ) + 3 * $t * $t * ( $p3[0] - $p2[0] );
		$dy = 3 * $u * $u * ( $p1[1] - $p0[1] ) + 6 * $u * $t * ( $p2[1] - $p1[1] ) + 3 * $t * $t * ( $p3[1] - $p2[1] );
		return array( $x, $y, rad2deg( atan2( $dy, $dx ) ) );
	};

	$out = sprintf(
		'<path class="et-bo__stem" pathLength="1" d="M%s %s C%.1f %.1f %.1f %.1f %.1f %.1f"/>',
		0,
		0,
		$p1[0],
		$p1[1],
		$p2[0],
		$p2[1],
		$p3[0],
		$p3[1]
	);
	for ( $i = 0; $i < $leaves; $i++ ) {
		$t    = 0.12 + 0.8 * $i / max( 1, $leaves - 1 );
		$side = $i % 2 ? 1 : -1;
		list( $x, $y, $ang ) = $pt( $t );
		$s    = ( 1.15 - $t * 0.55 ) * $leaf;
		$rot  = $ang + $side * 48;
		$out .= sprintf(
			'<g transform="translate(%.1f %.1f) rotate(%.1f) scale(%.2f)"><path class="et-bo__leaf" pathLength="1" d="M0 0Q9 -8 22 0Q9 8 0 0Z"/><path class="et-bo__vein" pathLength="1" d="M1 0L19 0"/></g>',
			$x,
			$y,
			$rot,
			$s
		);
	}
	if ( $flower ) {
		$petals = '';
		for ( $k = 0; $k < 6; $k++ ) {
			$petals .= sprintf( '<path class="et-bo__petal" pathLength="1" transform="rotate(%d)" d="M0 0C-7 -6 -6 -17 0 -19C6 -17 7 -6 0 0Z"/>', $k * 60 );
		}
		$out .= sprintf( '<g transform="translate(%.1f %.1f)">%s<circle class="et-bo__heart" r="3.2"/></g>', $p3[0], $p3[1] - 6, $petals );
	} else {
		// A little bud at the tip.
		$out .= sprintf( '<g transform="translate(%.1f %.1f) rotate(%.1f)"><path class="et-bo__leaf" pathLength="1" d="M0 0Q5 -4 12 0Q5 4 0 0Z"/></g>', $p3[0], $p3[1], $pt( 1 )[2] );
	}
	return $out;
}

/**
 * A bouquet: several branches fanning out from one point.
 *
 * @param array $specs List of [ angle, length, leaves, bend, flower ].
 */
function eternelle_bouquet( $specs ) {
	$out = '';
	foreach ( $specs as $s ) {
		$out .= sprintf( '<g transform="rotate(%.1f)">%s</g>', $s[0], eternelle_branch( $s[1], $s[2], $s[3], ! empty( $s[4] ), isset( $s[5] ) ? $s[5] : 1 ) );
	}
	return $out;
}
