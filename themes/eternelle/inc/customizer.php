<?php
/**
 * Customizer: everything the couple needs, no code required.
 *
 * @package Eternelle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function eternelle_sanitize_checkbox( $v ) {
	return $v ? 1 : 0;
}

function eternelle_sanitize_date( $v ) {
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $v ) ? $v : '';
}

function eternelle_sanitize_time( $v ) {
	return preg_match( '/^\d{2}:\d{2}$/', (string) $v ) ? $v : '';
}

function eternelle_sanitize_icon( $v ) {
	return array_key_exists( $v, eternelle_icon_list() ) ? $v : 'heart';
}

function eternelle_sanitize_media( $v ) {
	return is_numeric( $v ) ? absint( $v ) : esc_url_raw( $v );
}

/**
 * Register a setting + control in one call.
 *
 * @param WP_Customize_Manager $wp      Manager.
 * @param string               $section Section ID.
 * @param string               $id      Setting ID.
 * @param string               $label   Label.
 * @param string               $type    text|textarea|checkbox|date|time|url|email|image|audio|color|icon.
 * @param string               $desc    Description.
 */
function eternelle_add( $wp, $section, $id, $label, $type = 'text', $desc = '' ) {
	$defaults = eternelle_defaults();
	$sanitize = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'checkbox' => 'eternelle_sanitize_checkbox',
		'date'     => 'eternelle_sanitize_date',
		'time'     => 'eternelle_sanitize_time',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'image'    => 'eternelle_sanitize_media',
		'audio'    => 'eternelle_sanitize_media',
		'color'    => 'sanitize_hex_color',
		'icon'     => 'eternelle_sanitize_icon',
		'number'   => 'absint',
	);
	$wp->add_setting(
		$id,
		array(
			'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : '',
			'sanitize_callback' => isset( $sanitize[ $type ] ) ? $sanitize[ $type ] : 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$args = array(
		'label'       => $label,
		'section'     => $section,
		'description' => $desc,
	);
	switch ( $type ) {
		case 'image':
			$wp->add_control( new WP_Customize_Media_Control( $wp, $id, array_merge( $args, array( 'mime_type' => 'image' ) ) ) );
			break;
		case 'audio':
			$wp->add_control( new WP_Customize_Media_Control( $wp, $id, array_merge( $args, array( 'mime_type' => 'audio' ) ) ) );
			break;
		case 'color':
			$wp->add_control( new WP_Customize_Color_Control( $wp, $id, $args ) );
			break;
		case 'icon':
			$wp->add_control( $id, array_merge( $args, array( 'type' => 'select', 'choices' => eternelle_icon_list() ) ) );
			break;
		default:
			$wp->add_control( $id, array_merge( $args, array( 'type' => $type ) ) );
	}
}

/**
 * Adds a select setting + control with a whitelist sanitizer.
 */
function eternelle_add_select( $wp, $section, $id, $label, $choices, $desc = '' ) {
	$defaults = eternelle_defaults();
	$default  = isset( $defaults[ $id ] ) ? $defaults[ $id ] : key( $choices );
	$wp->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => function ( $v ) use ( $choices, $default ) {
				return isset( $choices[ $v ] ) ? $v : $default;
			},
		)
	);
	$wp->add_control( $id, array( 'label' => $label, 'section' => $section, 'type' => 'select', 'choices' => $choices, 'description' => $desc ) );
}

function eternelle_customize_register( WP_Customize_Manager $wp ) {
	$wp->add_panel(
		'eternelle',
		array(
			'title'       => __( '💍 Notre mariage', 'eternelle' ),
			'priority'    => 20,
			'description' => __( 'Personnalisez votre site de mariage. Les informations des mariés, la date et le lieu sont aussi utilisées par le plugin Wedding RSVP Pass (cartons d’invitation).', 'eternelle' ) . ' ' . __( 'Le menu se règle dans la section « Menu du site » ci-dessous (ou Apparence → Menus).', 'eternelle' ),
		)
	);

	$sections = array(
		'et_s_couple'  => __( 'Les mariés', 'eternelle' ),
		'et_s_day'     => __( 'Date & lieu', 'eternelle' ),
		'et_s_hero'    => __( 'Accueil & effets magiques', 'eternelle' ),
		'et_s_story'   => __( 'Notre histoire', 'eternelle' ),
		'et_s_program' => __( 'Programme', 'eternelle' ),
		'et_s_gallery' => __( 'Galerie photos', 'eternelle' ),
		'et_s_rsvp'    => __( 'Réponses & liste de mariage', 'eternelle' ),
		'et_s_style'   => __( 'Couleurs & sections', 'eternelle' ),
	);
	$p = 10;
	foreach ( $sections as $id => $title ) {
		$wp->add_section(
			$id,
			array(
				'title'    => $title,
				'panel'    => 'eternelle',
				'priority' => $p += 10,
			)
		);
	}

	// Couple.
	eternelle_add( $wp, 'et_s_couple', 'et_partner_a', __( 'Prénom (1)', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_couple', 'et_photo_a', __( 'Photo (1)', 'eternelle' ), 'image' );
	eternelle_add( $wp, 'et_s_couple', 'et_bio_a', __( 'Quelques mots (1)', 'eternelle' ), 'textarea' );
	eternelle_add( $wp, 'et_s_couple', 'et_partner_b', __( 'Prénom (2)', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_couple', 'et_photo_b', __( 'Photo (2)', 'eternelle' ), 'image' );
	eternelle_add( $wp, 'et_s_couple', 'et_bio_b', __( 'Quelques mots (2)', 'eternelle' ), 'textarea' );
	eternelle_add( $wp, 'et_s_couple', 'et_couple_title', __( 'Titre de la section', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_couple', 'et_couple_intro', __( 'Sous-titre', 'eternelle' ) );

	// Day.
	eternelle_add( $wp, 'et_s_day', 'et_date', __( 'Date du mariage', 'eternelle' ), 'date' );
	eternelle_add( $wp, 'et_s_day', 'et_time', __( 'Heure', 'eternelle' ), 'time' );
	eternelle_add( $wp, 'et_s_day', 'et_venue', __( 'Lieu de réception', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_day', 'et_address', __( 'Adresse', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_day', 'et_map_url', __( 'Lien itinéraire (Google Maps, Waze…)', 'eternelle' ), 'url' );
	eternelle_add( $wp, 'et_s_day', 'et_map_embed', __( 'Carte intégrée (URL « src » de l’iframe Google Maps)', 'eternelle' ), 'url', __( 'Google Maps → Partager → Intégrer une carte → copiez uniquement l’adresse entre les guillemets de src="…".', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_day', 'et_dress_code', __( 'Dress code', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_day', 'et_venue_title', __( 'Titre de la section « Lieu »', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_day', 'et_venue_text', __( 'Accès / parking / navettes', 'eternelle' ), 'textarea' );
	eternelle_add( $wp, 'et_s_day', 'et_stay_text', __( 'Hébergements', 'eternelle' ), 'textarea' );

	// Hero & effects.
	eternelle_add( $wp, 'et_s_hero', 'et_hero_image', __( 'Photo de couverture', 'eternelle' ), 'image', __( 'Idéalement 2000 px de large, plutôt sombre ou lumineuse au centre.', 'eternelle' ) );
	for ( $i = 2; $i <= 5; $i++ ) {
		/* translators: %d photo number */
		eternelle_add( $wp, 'et_s_hero', 'et_hero_image_' . $i, sprintf( __( 'Photo d’accueil n° %d', 'eternelle' ), $i ), 'image', 2 === $i ? __( 'Pour les accueils « Diaporama », « Polaroïds » et « Collage » (Style → Mise en page de l’accueil).', 'eternelle' ) : '' );
	}
	eternelle_add( $wp, 'et_s_hero', 'et_hero_kicker', __( 'Petit texte au-dessus des prénoms', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_hero', 'et_hero_quote', __( 'Phrase sous la date', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_hero', 'et_hero_cta', __( 'Texte du bouton', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_hero', 'et_envelope', __( 'Intro animée à l’arrivée sur le site', 'eternelle' ), 'checkbox', __( 'Vos invités ouvrent l’invitation avant de découvrir le site.', 'eternelle' ) );
	eternelle_add_select( $wp, 'et_s_hero', 'et_intro_style', __( 'Style de l’intro', 'eternelle' ), eternelle_intro_styles() );
	eternelle_add( $wp, 'et_s_hero', 'et_envelope_text', __( 'Texte de l’intro', 'eternelle' ) );
	eternelle_add_select( $wp, 'et_s_hero', 'et_hero_anim', __( 'Animation des prénoms', 'eternelle' ), eternelle_hero_anims() );
	eternelle_add( $wp, 'et_s_hero', 'et_music', __( 'Musique d’ambiance (mp3)', 'eternelle' ), 'audio', __( 'Démarre à l’ouverture de l’enveloppe (ou via le bouton ♪).', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_hero', 'et_fx_petals', __( 'Pétales de rose qui tombent', 'eternelle' ), 'checkbox' );
	eternelle_add( $wp, 'et_s_hero', 'et_fx_sparkles', __( 'Poussière d’or & bokeh', 'eternelle' ), 'checkbox' );
	eternelle_add( $wp, 'et_s_hero', 'et_fx_cursor', __( 'Traînée d’étincelles au curseur', 'eternelle' ), 'checkbox' );
	eternelle_add( $wp, 'et_s_hero', 'et_fx_hearts', __( 'Petits cœurs au clic', 'eternelle' ), 'checkbox' );
	eternelle_add( $wp, 'et_s_hero', 'et_fx_lights', __( 'Guirlande lumineuse en haut de l’accueil', 'eternelle' ), 'checkbox' );
	eternelle_add( $wp, 'et_s_hero', 'et_hero_frame', __( 'Cadre de feuillage doré autour des prénoms', 'eternelle' ), 'checkbox' );
	eternelle_add( $wp, 'et_s_hero', 'et_rsvp_pill', __( 'Bouton flottant « Répondre » en bas de l’écran', 'eternelle' ), 'checkbox', __( 'Apparaît quand on fait défiler la page, disparaît sur le formulaire de réponse.', 'eternelle' ) );

	// Story.
	eternelle_add( $wp, 'et_s_story', 'et_story_title', __( 'Titre', 'eternelle' ) );
	for ( $i = 1; $i <= 4; $i++ ) {
		/* translators: %d step number */
		eternelle_add( $wp, 'et_s_story', 'et_story_' . $i . '_date', sprintf( __( 'Étape %d – date', 'eternelle' ), $i ) );
		eternelle_add( $wp, 'et_s_story', 'et_story_' . $i . '_title', sprintf( __( 'Étape %d – titre (vide = masquée)', 'eternelle' ), $i ) );
		eternelle_add( $wp, 'et_s_story', 'et_story_' . $i . '_text', sprintf( __( 'Étape %d – texte', 'eternelle' ), $i ), 'textarea' );
		eternelle_add( $wp, 'et_s_story', 'et_story_' . $i . '_image', sprintf( __( 'Étape %d – photo', 'eternelle' ), $i ), 'image' );
	}

	// Program.
	eternelle_add( $wp, 'et_s_program', 'et_program_title', __( 'Titre', 'eternelle' ) );
	for ( $i = 1; $i <= 5; $i++ ) {
		eternelle_add( $wp, 'et_s_program', 'et_prog_' . $i . '_time', sprintf( __( 'Moment %d – heure', 'eternelle' ), $i ) );
		eternelle_add( $wp, 'et_s_program', 'et_prog_' . $i . '_title', sprintf( __( 'Moment %d – titre (vide = masqué)', 'eternelle' ), $i ) );
		eternelle_add( $wp, 'et_s_program', 'et_prog_' . $i . '_text', sprintf( __( 'Moment %d – détail', 'eternelle' ), $i ) );
		eternelle_add( $wp, 'et_s_program', 'et_prog_' . $i . '_icon', sprintf( __( 'Moment %d – icône', 'eternelle' ), $i ), 'icon' );
	}

	// Gallery.
	eternelle_add( $wp, 'et_s_gallery', 'et_gallery_title', __( 'Titre', 'eternelle' ) );
	for ( $i = 1; $i <= 12; $i++ ) {
		eternelle_add( $wp, 'et_s_gallery', 'et_gallery_' . $i, sprintf( __( 'Photo %d', 'eternelle' ), $i ), 'image' );
	}

	// RSVP & gifts.
	$wp->get_section( 'et_s_rsvp' )->title = __( 'Réponses, livre d’or & liste', 'eternelle' );
	eternelle_add( $wp, 'et_s_rsvp', 'et_rsvp_title', __( 'Titre RSVP', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_rsvp', 'et_rsvp_text', __( 'Texte RSVP', 'eternelle' ), 'textarea' );
	eternelle_add( $wp, 'et_s_rsvp', 'et_contact', __( 'Contact des mariés (téléphone ou e-mail)', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_rsvp', 'et_gifts_title', __( 'Titre liste de mariage', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_rsvp', 'et_gifts_text', __( 'Texte liste de mariage', 'eternelle' ), 'textarea' );
	eternelle_add( $wp, 'et_s_rsvp', 'et_gifts_url', __( 'Lien cagnotte / liste', 'eternelle' ), 'url' );
	eternelle_add( $wp, 'et_s_rsvp', 'et_gifts_button', __( 'Texte du bouton', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_rsvp', 'et_wishes_title', __( 'Titre du carrousel des vœux (bas de l’accueil)', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_rsvp', 'et_wishes_count', __( 'Nombre de vœux dans le carrousel', 'eternelle' ), 'number' );
	eternelle_add( $wp, 'et_s_rsvp', 'et_footer_text', __( 'Message de pied de page', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_rsvp', 'et_hashtag', __( 'Hashtag (ex : #SarahEtCyril2027)', 'eternelle' ) );

	// Style & sections.
	$wp->add_setting(
		'et_front_mode',
		array(
			'default'           => 'auto',
			'sanitize_callback' => function ( $v ) {
				return in_array( $v, array( 'auto', 'theme', 'elementor', 'hero_elementor', 'theme_elementor' ), true ) ? $v : 'auto';
			},
		)
	);
	$wp->add_control(
		'et_front_mode',
		array(
			'label'       => __( 'Page d’accueil', 'eternelle' ),
			'section'     => 'et_s_style',
			'type'        => 'select',
			'description' => __( 'Pour Elementor : Réglages → Lecture → « Une page statique », puis modifiez cette page avec Elementor.', 'eternelle' ),
			'choices'     => array(
				'auto'            => __( 'Automatique (Elementor si la page d’accueil est faite avec Elementor)', 'eternelle' ),
				'theme'           => __( 'Sections du thème uniquement', 'eternelle' ),
				'elementor'       => __( 'Contenu de la page (Elementor) uniquement', 'eternelle' ),
				'hero_elementor'  => __( 'Hero animé du thème + contenu Elementor', 'eternelle' ),
				'theme_elementor' => __( 'Sections du thème + contenu Elementor en dessous', 'eternelle' ),
			),
		)
	);
	eternelle_add_select(
		$wp,
		'et_s_style',
		'et_header_style',
		__( 'Barre du haut (menu)', 'eternelle' ),
		array(
			'auto'  => __( 'Transparente, couleurs adaptées au fond (recommandé)', 'eternelle' ),
			'light' => __( 'Transparente, texte blanc (pour un fond sombre)', 'eternelle' ),
			'dark'  => __( 'Transparente, texte foncé (pour un fond clair)', 'eternelle' ),
			'solid' => __( 'Toujours pleine (fond ivoire)', 'eternelle' ),
		),
		__( 'En haut de page, la barre laisse voir le fond. Dès qu’on fait défiler, elle devient ivoire pour rester lisible.', 'eternelle' )
	);
	// Menu shortcut inside our panel.
	$wp->add_section(
		'et_s_menu',
		array(
			'title'       => __( 'Menu du site', 'eternelle' ),
			'panel'       => 'eternelle',
			'priority'    => 5,
			'description' => __( 'Par défaut, le menu affiche automatiquement les sections de la page d’accueil (Les mariés, Programme, RSVP…). Pour le personnaliser : créez un menu, ajoutez des « Liens personnalisés » vers #couple, #story, #program, #venue, #gallery, #rsvp, #gifts ou vers vos pages, puis cochez l’emplacement « Menu principal ».', 'eternelle' ),
		)
	);
	$wp->add_setting( 'et_menu_link', array( 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp->add_control(
		'et_menu_link',
		array(
			'section'     => 'et_s_menu',
			'type'        => 'hidden',
			'description' => '<a class="button button-primary" href="javascript:wp.customize.panel(\'nav_menus\').focus()">' . esc_html__( 'Ouvrir les réglages du menu', 'eternelle' ) . '</a> <a class="button" href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">' . esc_html__( 'Apparence → Menus', 'eternelle' ) . '</a>',
		)
	);
	$et_styles = array();
	foreach ( eternelle_styles() as $k => $st ) {
		$et_styles[ $k ] = $st['label'];
	}
	eternelle_add_select( $wp, 'et_s_style', 'et_style', __( '✨ Style du site', 'eternelle' ), $et_styles, __( 'Change d’un coup les couleurs, les polices, l’ambiance de l’accueil et des sections. Les couleurs choisies à la main ci-dessous restent prioritaires.', 'eternelle' ) );
	eternelle_add_select(
		$wp,
		'et_s_style',
		'et_paper',
		__( 'Fond des sections', 'eternelle' ),
		array(
			'style' => __( 'Selon le style (papier aquarelle avec le style Aquarelle)', 'eternelle' ),
			'on'    => __( 'Papier aquarelle : grain de papier, lavis, fleurs peintes et illustrations', 'eternelle' ),
			'off'   => __( 'Classique (fonds unis du style)', 'eternelle' ),
		)
	);
	eternelle_add_select( $wp, 'et_s_style', 'et_hero_layout', __( 'Mise en page de l’accueil', 'eternelle' ), eternelle_hero_layouts(), __( 'Les mises en page « deux colonnes » et « arche » sont plus belles avec une photo de couverture (section Accueil).', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_style', 'et_color_gold', __( 'Doré (accent)', 'eternelle' ), 'color', __( 'Laissez les couleurs par défaut pour utiliser celles du style.', 'eternelle' ) );
	eternelle_add( $wp, 'et_s_style', 'et_color_blush', __( 'Rose poudré', 'eternelle' ), 'color' );
	eternelle_add( $wp, 'et_s_style', 'et_color_ink', __( 'Texte', 'eternelle' ), 'color' );
	eternelle_add( $wp, 'et_s_style', 'et_color_sage', __( 'Vert sauge', 'eternelle' ), 'color' );
	foreach ( array(
		'couple'  => __( 'Afficher « Les mariés »', 'eternelle' ),
		'story'   => __( 'Afficher « Notre histoire »', 'eternelle' ),
		'program' => __( 'Afficher « Programme »', 'eternelle' ),
		'venue'   => __( 'Afficher « Le lieu »', 'eternelle' ),
		'gallery' => __( 'Afficher « Galerie »', 'eternelle' ),
		'rsvp'    => __( 'Afficher « RSVP »', 'eternelle' ),
		'gifts'   => __( 'Afficher « Liste de mariage »', 'eternelle' ),
		'wishes'  => __( 'Afficher le carrousel du livre d’or en bas de l’accueil', 'eternelle' ),
	) as $key => $label ) {
		eternelle_add( $wp, 'et_s_style', 'et_show_' . $key, $label, 'checkbox' );
	}
}
add_action( 'customize_register', 'eternelle_customize_register' );
