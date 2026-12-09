<?php
/**
 * Invitation card designs.
 *
 * Each design has a palette and a decoration layer drawn as SVG in a
 * 1000 × 1480 box (the card's exact proportions). The same SVG is shown on the
 * card page and painted onto the downloadable PNG, so both always match.
 *
 * @package WeddingRSVPPass
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WRP_Cards {

	const W = 1000;
	const H = 1480;

	/**
	 * Available designs (key => label).
	 */
	public static function designs() {
		return array(
			'classic' => __( 'Classique ivoire & or (couleurs personnalisables)', 'wedding-rsvp-pass' ),
			'luxe'    => __( 'Nuit & or : fond chocolat, branches dorées', 'wedding-rsvp-pass' ),
			'arch'    => __( 'Arche poudrée : arche ivoire sur fond rose', 'wedding-rsvp-pass' ),
			'garden'  => __( 'Jardin d’eucalyptus : feuillage vert sauge', 'wedding-rsvp-pass' ),
			'royal'   => __( 'Émeraude Art déco : vert profond & or', 'wedding-rsvp-pass' ),
			'minimal' => __( 'Moderne épuré : blanc, typographie élégante', 'wedding-rsvp-pass' ),
		);
	}

	/**
	 * Current design key.
	 */
	public static function current() {
		$d = (string) WRP_Settings::get( 'card_design' );
		return isset( self::designs()[ $d ] ) ? $d : 'classic';
	}

	/**
	 * Palette used by the card page and the canvas renderer.
	 *
	 * @param string $design Design key.
	 * @param array  $colors accent / dark / blush from the settings (classic only).
	 */
	public static function palette( $design, $colors ) {
		$p = array(
			'classic' => array(
				'bg1'    => '#fffdf9',
				'bg2'    => '#fffdf9',
				'glow'   => $colors['blush'],
				'ink'    => $colors['dark'],
				'muted'  => '#6f5f55',
				'soft'   => '#8a7a70',
				'accent' => $colors['accent'],
				'qrBg'   => '#ffffff',
				'qrInk'  => $colors['dark'],
				'names'  => 'script',
				'top'    => 0,
				'width'  => 840,
			),
			'luxe'    => array(
				'bg1'    => '#2c2019',
				'bg2'    => '#1a120d',
				'glow'   => '#5a3e2c',
				'ink'    => '#f7ecd9',
				'muted'  => '#e1d0b8',
				'soft'   => '#c4b199',
				'accent' => '#d9b35f',
				'qrBg'   => '#fbf5ea',
				'qrInk'  => '#2a1f18',
				'names'  => 'script',
				'top'    => 30,
				'width'  => 760,
			),
			'arch'    => array(
				'bg1'    => '#f4e3db',
				'bg2'    => '#ecd3c8',
				'glow'   => '#fbeee8',
				'ink'    => '#3b2a24',
				'muted'  => '#6f5a50',
				'soft'   => '#8d776b',
				'accent' => '#b8925a',
				'qrBg'   => '#ffffff',
				'qrInk'  => '#3b2a24',
				'names'  => 'script',
				'top'    => 70,
				'width'  => 620,
			),
			'garden'  => array(
				'bg1'    => '#fbf9f3',
				'bg2'    => '#f3f1e7',
				'glow'   => '#e9efe1',
				'ink'    => '#2e3a2c',
				'muted'  => '#56634f',
				'soft'   => '#7d8a75',
				'accent' => '#6f8a68',
				'qrBg'   => '#ffffff',
				'qrInk'  => '#2e3a2c',
				'names'  => 'script',
				'top'    => 40,
				'width'  => 720,
			),
			'royal'   => array(
				'bg1'    => '#114036',
				'bg2'    => '#0a2822',
				'glow'   => '#1d5a4c',
				'ink'    => '#f4ecd6',
				'muted'  => '#dcd2b6',
				'soft'   => '#b9b096',
				'accent' => '#d4b26a',
				'qrBg'   => '#f8f3e4',
				'qrInk'  => '#0f3a32',
				'names'  => 'script',
				'top'    => 40,
				'width'  => 760,
			),
			'minimal' => array(
				'bg1'    => '#ffffff',
				'bg2'    => '#faf8f5',
				'glow'   => '#ffffff',
				'ink'    => '#1f1d1b',
				'muted'  => '#4d4a46',
				'soft'   => '#85807a',
				'accent' => '#b0714a',
				'qrBg'   => '#ffffff',
				'qrInk'  => '#1f1d1b',
				'names'  => 'serif',
				'top'    => 20,
				'width'  => 800,
			),
		);
		$out           = isset( $p[ $design ] ) ? $p[ $design ] : $p['classic'];
		$out['design'] = $design;
		return $out;
	}

	/**
	 * Decoration SVG for a design ('' for classic, which keeps its CSS frame).
	 */
	public static function deco_svg( $design ) {
		$w = self::W;
		$h = self::H;
		switch ( $design ) {
			case 'luxe':
				$gold = '#d9b35f';
				$body = self::frame( 30, $gold, 2.2 ) . self::frame( 46, $gold, 1, .55 );
				$body .= self::group( self::bouquet( array( array( 112, 250, 11, 14, false, 1.25 ), array( 140, 200, 10, -12, true, 1.15 ), array( 166, 140, 7, 10, false, 1.05 ) ) ), 60, 60, 1, $gold, .16 );
				$body .= self::group( self::bouquet( array( array( 112, 250, 11, 14, false, 1.25 ), array( 140, 200, 10, -12, true, 1.15 ), array( 166, 140, 7, 10, false, 1.05 ) ) ), $w - 60, 60, -1, $gold, .16 );
				$body .= self::group( self::bouquet( array( array( 20, 150, 8, 10, true, 1 ), array( 48, 110, 7, -8, false, .95 ) ) ), 60, $h - 60, 1, $gold, .16 );
				$body .= self::group( self::bouquet( array( array( 20, 150, 8, 10, true, 1 ), array( 48, 110, 7, -8, false, .95 ) ) ), $w - 60, $h - 60, -1, $gold, .16 );
				return self::svg( $body );

			case 'arch':
				$gold  = '#b8925a';
				$sage  = '#9aa98d';
				$body  = '<path d="M80 1420V570A420 420 0 0 1 920 570V1420Z" fill="#fffaf5" stroke="' . $gold . '" stroke-width="2.4"/>';
				$body .= '<path d="M98 1402V570A402 402 0 0 1 902 570V1402Z" fill="none" stroke="' . $gold . '" stroke-width="1" stroke-opacity=".55"/>';
				$body .= self::group( self::bouquet( array( array( -8, 260, 12, 14, true, 1.2 ), array( 18, 200, 10, -12, false, 1.15 ), array( 42, 150, 8, 10, true, 1 ) ) ), 60, 1440, 1, $sage, .35, '#7d8f72' );
				$body .= self::group( self::bouquet( array( array( -8, 260, 12, 14, true, 1.2 ), array( 18, 200, 10, -12, false, 1.15 ), array( 42, 150, 8, 10, true, 1 ) ) ), $w - 60, 1440, -1, $sage, .35, '#7d8f72' );
				$body .= self::group( self::bouquet( array( array( -72, 78, 6, 6, false, .75 ), array( 0, 52, 4, -5, true, .75 ), array( 72, 78, 6, 6, false, .75 ) ) ), 500, 122, 1, $gold, .2 );
				return self::svg( $body );

			case 'garden':
				$sage  = '#8ea486';
				$deep  = '#5f7a5a';
				$body  = '<rect x="44" y="44" width="912" height="1392" rx="26" fill="none" stroke="' . $deep . '" stroke-width="1.4" stroke-opacity=".7"/>';
				$euc   = array( array( 100, 330, 10, 18, false, 1.6 ), array( 128, 270, 9, -14, false, 1.5 ), array( 152, 210, 8, 12, false, 1.35 ), array( 176, 150, 6, -8, false, 1.2 ) );
				$body .= self::group( self::bouquet( $euc, 'round' ), 20, 20, 1, $deep, .45, $deep, $sage );
				$body .= self::group( self::bouquet( $euc, 'round' ), $w - 20, $h - 20, 1, $deep, .45, $deep, $sage, 180 );
				$body .= self::group( self::bouquet( array( array( 120, 120, 7, 8, false, 1.1 ), array( 150, 90, 6, -6, false, 1 ) ), 'round' ), $w - 20, 20, -1, $deep, .45, $deep, $sage );
				$body .= self::group( self::bouquet( array( array( 120, 120, 7, 8, false, 1.1 ), array( 150, 90, 6, -6, false, 1 ) ), 'round' ), 20, $h - 20, 1, $deep, .45, $deep, $sage, 180 );
				return self::svg( $body );

			case 'royal':
				$gold  = '#d4b26a';
				$body  = self::frame( 28, $gold, 3 ) . self::frame( 46, $gold, 1.2, .8 );
				foreach ( array( array( 46, 46, 1, 1 ), array( $w - 46, 46, -1, 1 ), array( 46, $h - 46, 1, -1 ), array( $w - 46, $h - 46, -1, -1 ) ) as $c ) {
					$body .= sprintf( '<g transform="translate(%d %d) scale(%d %d)" fill="none" stroke="%s" stroke-width="1.6"><path d="M0 70H22V22H70"/><path d="M0 100H40V40H100"/><path d="M14 14L52 52"/><circle cx="58" cy="58" r="5" fill="%s"/></g>', $c[0], $c[1], $c[2], $c[3], $gold, $gold );
				}
				// Sunburst fan at the top.
				$fan = '';
				for ( $i = 0; $i <= 12; $i++ ) {
					$a    = deg2rad( 180 + $i * 15 );
					$fan .= sprintf( '<path d="M500 128L%.1f %.1f"/>', 500 + 66 * cos( $a ), 128 + 66 * sin( $a ) );
				}
				$body .= '<g fill="none" stroke="' . $gold . '" stroke-width="1.4">' . $fan . '<path d="M430 128A70 70 0 0 1 570 128"/><path d="M452 128A48 48 0 0 1 548 128"/><path d="M380 128H620"/></g>';
				// Diamonds at the bottom.
				$body .= '<path d="M500 1420l14 14-14 14-14-14z" fill="' . $gold . '" stroke="#0a2822" stroke-width="4" paint-order="stroke"/>';
				return self::svg( $body );

			case 'minimal':
				$ink   = '#1f1d1b';
				$terra = '#b0714a';
				$body  = '<rect x="56" y="56" width="888" height="1368" fill="none" stroke="' . $ink . '" stroke-width="1.2"/>';
				$body .= '<path d="M440 108H560" stroke="' . $terra . '" stroke-width="2"/><circle cx="500" cy="108" r="5" fill="' . $terra . '"/>';
				$body .= '<path d="M440 1372H560" stroke="' . $terra . '" stroke-width="2"/>';
				return self::svg( $body );
		}
		return '';
	}

	/* ------------------------------------------------------------------
	 * SVG helpers
	 * ---------------------------------------------------------------- */

	private static function svg( $body ) {
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . self::W . ' ' . self::H . '" width="' . self::W . '" height="' . self::H . '" preserveAspectRatio="none">' . $body . '</svg>';
	}

	private static function frame( $inset, $color, $width, $opacity = 1 ) {
		return sprintf( '<rect x="%1$d" y="%1$d" width="%2$d" height="%3$d" fill="none" stroke="%4$s" stroke-width="%5$s" stroke-opacity="%6$s"/>', $inset, self::W - 2 * $inset, self::H - 2 * $inset, $color, $width, $opacity );
	}

	/**
	 * Places a bouquet at (x, y); $flip = -1 mirrors it horizontally.
	 */
	private static function group( $inner, $x, $y, $flip, $stroke, $fill_opacity, $vein = null, $fill = null, $rotate = 0 ) {
		$fill = $fill ? $fill : $stroke;
		return sprintf(
			'<g transform="translate(%s %s) scale(%d 1) rotate(%d)" fill="none" stroke="%s" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" style="--leaf:%s">%s</g>',
			$x,
			$y,
			$flip,
			$rotate,
			$stroke,
			$fill,
			str_replace( array( '{FILL}', '{FO}', '{VEIN}' ), array( $fill, $fill_opacity, $vein ? $vein : $stroke ), $inner )
		);
	}

	/**
	 * Several branches fanning out from the origin.
	 *
	 * @param array  $specs [ angle, length, leaves, bend, flower, leaf size ].
	 * @param string $leaf  'pointed' or 'round' (eucalyptus).
	 */
	private static function bouquet( $specs, $leaf = 'pointed' ) {
		$out = '';
		foreach ( $specs as $s ) {
			$out .= sprintf( '<g transform="rotate(%.1f)">%s</g>', $s[0], self::branch( $s[1], $s[2], $s[3], ! empty( $s[4] ), isset( $s[5] ) ? $s[5] : 1, $leaf ) );
		}
		return $out;
	}

	/**
	 * One branch growing upwards from (0,0).
	 */
	private static function branch( $len, $leaves, $bend, $flower, $size, $leaf ) {
		$p = array( array( 0, 0 ), array( $bend, -$len * .35 ), array( -$bend * .8, -$len * .7 ), array( $bend * .3, -$len ) );
		$at = function ( $t ) use ( $p ) {
			$u  = 1 - $t;
			$x  = $u * $u * $u * $p[0][0] + 3 * $u * $u * $t * $p[1][0] + 3 * $u * $t * $t * $p[2][0] + $t * $t * $t * $p[3][0];
			$y  = $u * $u * $u * $p[0][1] + 3 * $u * $u * $t * $p[1][1] + 3 * $u * $t * $t * $p[2][1] + $t * $t * $t * $p[3][1];
			$dx = 3 * $u * $u * ( $p[1][0] - $p[0][0] ) + 6 * $u * $t * ( $p[2][0] - $p[1][0] ) + 3 * $t * $t * ( $p[3][0] - $p[2][0] );
			$dy = 3 * $u * $u * ( $p[1][1] - $p[0][1] ) + 6 * $u * $t * ( $p[2][1] - $p[1][1] ) + 3 * $t * $t * ( $p[3][1] - $p[2][1] );
			return array( $x, $y, rad2deg( atan2( $dy, $dx ) ) );
		};
		$out = sprintf( '<path d="M0 0C%.1f %.1f %.1f %.1f %.1f %.1f"/>', $p[1][0], $p[1][1], $p[2][0], $p[2][1], $p[3][0], $p[3][1] );
		for ( $i = 0; $i < $leaves; $i++ ) {
			$t    = .1 + .82 * $i / max( 1, $leaves - 1 );
			$side = $i % 2 ? 1 : -1;
			list( $x, $y, $ang ) = $at( $t );
			$s = ( 1.15 - $t * .5 ) * $size;
			if ( 'round' === $leaf ) {
				$out .= sprintf( '<g transform="translate(%.1f %.1f) rotate(%.1f) scale(%.2f)"><ellipse cx="11" cy="0" rx="11" ry="9" fill="{FILL}" fill-opacity="{FO}"/><path d="M0 0L18 0" stroke="{VEIN}" stroke-width=".8"/></g>', $x, $y, $ang + $side * 70, $s );
			} else {
				$out .= sprintf( '<g transform="translate(%.1f %.1f) rotate(%.1f) scale(%.2f)"><path d="M0 0Q9 -8 22 0Q9 8 0 0Z" fill="{FILL}" fill-opacity="{FO}"/><path d="M1 0L19 0" stroke-width=".8"/></g>', $x, $y, $ang + $side * 48, $s );
			}
		}
		if ( $flower ) {
			$petals = '';
			for ( $k = 0; $k < 6; $k++ ) {
				$petals .= sprintf( '<path transform="rotate(%d)" d="M0 0C-7 -6 -6 -17 0 -19C6 -17 7 -6 0 0Z" fill="{FILL}" fill-opacity="{FO}"/>', $k * 60 );
			}
			$out .= sprintf( '<g transform="translate(%.1f %.1f) scale(%.2f)">%s<circle r="3.4" fill="{VEIN}" stroke="none"/></g>', $p[3][0], $p[3][1] - 6, $size, $petals );
		}
		return $out;
	}
}
