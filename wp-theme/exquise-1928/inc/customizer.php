<?php
if (!defined('ABSPATH')) exit;

add_action('customize_register', function ($wp_customize) {

    $add_text = function($id, $label, $section, $default = '', $type = 'text') use ($wp_customize) {
        $wp_customize->add_setting($id, [
            'default' => $default,
            'sanitize_callback' => $type === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field',
            'transport' => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => $section,
            'type' => $type,
        ]);
    };
    $add_url = function($id, $label, $section, $default = '') use ($wp_customize) {
        $wp_customize->add_setting($id, [
            'default' => $default,
            'sanitize_callback' => 'esc_url_raw',
            'transport' => 'refresh',
        ]);
        $wp_customize->add_control($id, [
            'label' => $label,
            'section' => $section,
            'type' => 'url',
        ]);
    };
    $add_color = function($id, $label, $section, $default = '#ffffff') use ($wp_customize) {
        $wp_customize->add_setting($id, [
            'default' => $default,
            'sanitize_callback' => 'sanitize_hex_color',
            'transport' => 'refresh',
        ]);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, $id, [
            'label' => $label,
            'section' => $section,
            'settings' => $id,
        ]));
    };
    $add_image = function($id, $label, $section) use ($wp_customize) {
        $wp_customize->add_setting($id, [
            'default' => '',
            'sanitize_callback' => 'absint',
            'transport' => 'refresh',
        ]);
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, $id, [
            'label' => $label,
            'section' => $section,
            'mime_type' => 'image',
        ]));
    };

    /* PANEL */
    $wp_customize->add_panel('exquise_panel', [
        'title' => "L'EXQUISE 1928 — Réglages du site",
        'priority' => 30,
        'description' => 'Contrôle total du site : textes, images, couleurs, WhatsApp, email routing.',
    ]);

    /* IDENTITÉ / WHATSAPP */
    $wp_customize->add_section('exquise_identity', ['title' => 'Identité & WhatsApp', 'panel' => 'exquise_panel', 'priority' => 1]);
    $add_text('exquise_whatsapp_number', 'Numéro WhatsApp (format international, ex: 21343276521)', 'exquise_identity', '21343276521');
    $add_text('exquise_whatsapp_label', 'Libellé bouton WhatsApp', 'exquise_identity', 'WhatsApp');
    $add_text('exquise_header_cta_label', 'Texte bouton Contact (header)', 'exquise_identity', 'Contact');
    $add_url('exquise_header_cta_url', 'Lien bouton Contact (header)', 'exquise_identity', home_url('/contact/'));

    /* COULEURS */
    $wp_customize->add_section('exquise_colors', ['title' => 'Couleurs & Thème', 'panel' => 'exquise_panel', 'priority' => 2]);
    $add_color('exquise_color_gold', 'Couleur Or (primaire)', 'exquise_colors', '#C9A46A');
    $add_color('exquise_color_accent', 'Couleur Or clair / Accent', 'exquise_colors', '#E0C48A');
    $add_color('exquise_color_ink', 'Couleur sombre (fond/texte)', 'exquise_colors', '#141210');
    $add_color('exquise_color_paper', 'Couleur fond clair', 'exquise_colors', '#F7F3EC');

    /* HERO */
    $wp_customize->add_section('exquise_hero', ['title' => "Accueil — Hero (bannière)", 'panel' => 'exquise_panel', 'priority' => 3]);
    $add_text('exquise_hero_eyebrow', 'Surtitre', 'exquise_hero', 'Depuis 1928 • Tlemcen');
    $add_text('exquise_hero_title_top', 'Titre (ligne 1)', 'exquise_hero', "L'art de la");
    $add_text('exquise_hero_title_main', 'Titre (ligne 2)', 'exquise_hero', "soif authentique.");
    $add_text('exquise_hero_sub', 'Sous-titre', 'exquise_hero', "Faites le plein de saveurs — Authentique, Naturelle … EXQUISE.", 'textarea');
    $add_text('exquise_hero_btn1_label', 'Bouton 1 — texte', 'exquise_hero', 'Découvrir nos boissons');
    $add_url('exquise_hero_btn1_url', 'Bouton 1 — lien', 'exquise_hero', home_url('/nos-produits/'));
    $add_text('exquise_hero_btn2_label', 'Bouton 2 — texte', 'exquise_hero', 'Notre histoire');
    $add_url('exquise_hero_btn2_url', 'Bouton 2 — lien', 'exquise_hero', home_url('/notre-histoire/'));
    $add_image('exquise_hero_slide_1', 'Image slide 1', 'exquise_hero');
    $add_image('exquise_hero_slide_2', 'Image slide 2', 'exquise_hero');
    $add_image('exquise_hero_slide_3', 'Image slide 3', 'exquise_hero');
    $add_image('exquise_hero_slide_4', 'Image slide 4', 'exquise_hero');

    /* MARQUE */
    $wp_customize->add_section('exquise_marque', ['title' => 'Accueil — Bloc Marque', 'panel' => 'exquise_panel', 'priority' => 4]);
    $add_text('exquise_marque_eyebrow', 'Surtitre', 'exquise_marque', 'La marque');
    $add_text('exquise_marque_title', 'Titre', 'exquise_marque', 'Presque un siècle de passion & de goût.');
    $add_text('exquise_marque_lead', 'Texte principal', 'exquise_marque', "C'est depuis presque un siècle que l'entreprise familiale l'EXQUISE se passionne sans limites pour les procédés de fabrication des boissons rafraîchissantes, parvenant ainsi à élaborer des produits d'une grande qualité.", 'textarea');
    $add_text('exquise_marque_p2', 'Paragraphe 2', 'exquise_marque', "Ayant débuté avec le volet des boissons gazeuses, l'éventail des produits l'EXQUISE n'a cessé de croître et s'est enrichi de nouvelles gammes, comme celle des sirops à titre d'exemple. Chaque boisson est le fruit d'une sélection minutieuse des ingrédients et d'un respect scrupuleux des normes sanitaires.", 'textarea');
    $add_image('exquise_marque_image', 'Image bloc marque', 'exquise_marque');
    $add_text('exquise_marque_badge', 'Badge (année)', 'exquise_marque', '1928');

    /* SAVOIR-FAIRE */
    $wp_customize->add_section('exquise_craft', ['title' => 'Accueil — Savoir-faire / Qualité', 'panel' => 'exquise_panel', 'priority' => 5]);
    $add_text('exquise_craft_eyebrow', 'Surtitre', 'exquise_craft', 'Notre savoir-faire');
    $add_text('exquise_craft_title', 'Titre', 'exquise_craft', 'La qualité comme héritage.');
    $add_text('exquise_craft_lead', 'Introduction', 'exquise_craft', "Depuis plusieurs générations, l'EXQUISE cultive sa notoriété et adapte ses procédés de fabrication aux dernières technologies, tout en respectant mère Nature.", 'textarea');
    $add_text('exquise_craft_1_title', 'Point 1 — titre', 'exquise_craft', "Une eau d'exception");
    $add_text('exquise_craft_1_text', 'Point 1 — texte', 'exquise_craft', "Puisée directement dans une nappe phréatique à 260m de profondeur, indemne de toute pollution, puis traitée avec un suivi sanitaire permanent.", 'textarea');
    $add_text('exquise_craft_2_title', 'Point 2 — titre', 'exquise_craft', "Monitoring du process");
    $add_text('exquise_craft_2_text', 'Point 2 — texte', 'exquise_craft', "Un contrôle continu de la production, de l'approvisionnement en matières premières jusqu'à la commercialisation des produits finis.", 'textarea');
    $add_text('exquise_craft_3_title', 'Point 3 — titre', 'exquise_craft', "Engagement qualité");
    $add_text('exquise_craft_3_text', 'Point 3 — texte', 'exquise_craft', "L'EXQUISE s'est engagée dans la démarche HACCP, un système de gestion conçu pour garantir la sécurité alimentaire et la qualité de l'eau.", 'textarea');
    $add_image('exquise_craft_img1', 'Image savoir-faire 1', 'exquise_craft');
    $add_image('exquise_craft_img2', 'Image savoir-faire 2', 'exquise_craft');
    $add_image('exquise_craft_img3', 'Image savoir-faire 3', 'exquise_craft');

    /* CONTACT */
    $wp_customize->add_section('exquise_contact', ['title' => 'Contact & Coordonnées', 'panel' => 'exquise_panel', 'priority' => 6]);
    $add_text('exquise_address', 'Adresse', 'exquise_contact', "Desserte n°05 – BP N°959, Zone Industrielle de Chetouane, 13000, Tlemcen – Algérie", 'textarea');
    $add_text('exquise_phone', 'Téléphone', 'exquise_contact', '+213 (0)43 27 65 21 / 22 / 23 / 24');
    $add_text('exquise_fax', 'Fax', 'exquise_contact', '+213 (0)43 27 48 85');
    $add_text('exquise_email', 'Email (affiché)', 'exquise_contact', 'contact@exquise1928.com');
    $add_text('exquise_map_query', 'Requête carte Google Maps', 'exquise_contact', 'Zone Industrielle de Chetouane Tlemcen Algerie');

    /* RÉSEAUX */
    $wp_customize->add_section('exquise_social', ['title' => 'Réseaux sociaux', 'panel' => 'exquise_panel', 'priority' => 7]);
    $add_url('exquise_facebook', 'Facebook URL', 'exquise_social', 'https://www.facebook.com/Lexquise-426333004399846/');
    $add_url('exquise_twitter', 'X / Twitter URL', 'exquise_social', 'https://twitter.com/exquise1928');
    $add_url('exquise_instagram', 'Instagram URL', 'exquise_social', '');
    $add_url('exquise_linkedin', 'LinkedIn URL', 'exquise_social', '');

    /* EMAIL ROUTING */
    $wp_customize->add_section('exquise_email_routing', ['title' => 'Routage des emails (Formulaire)', 'panel' => 'exquise_panel', 'priority' => 8]);
    $add_text('exquise_route_general', 'Email destination — Information générale', 'exquise_email_routing', 'contact@exquise1928.com');
    $add_text('exquise_route_partner', 'Email destination — Partenariat/Distribution', 'exquise_email_routing', 'contact@exquise1928.com');
    $add_text('exquise_route_recruitment', 'Email destination — Recrutement', 'exquise_email_routing', 'contact@exquise1928.com');
    $add_text('exquise_route_other', 'Email destination — Autre (fallback)', 'exquise_email_routing', 'contact@exquise1928.com');
    $add_text('exquise_route_subject_prefix', 'Préfixe sujet email', 'exquise_email_routing', "[L'EXQUISE 1928]");

    /* FOOTER */
    $wp_customize->add_section('exquise_footer', ['title' => 'Footer', 'panel' => 'exquise_panel', 'priority' => 9]);
    $add_text('exquise_footer_tagline', 'Slogan footer', 'exquise_footer', "Authentique, naturelle, pétillante.\nUne marque de Tlemcen depuis 1928.", 'textarea');
    $add_text('exquise_footer_copyright', 'Copyright', 'exquise_footer', "© 2026 L'EXQUISE 1928. Tous droits réservés.");
    $add_text('exquise_footer_made', 'Mention bas de page', 'exquise_footer', "Fièrement fabriqué à Tlemcen, Algérie.");
});
