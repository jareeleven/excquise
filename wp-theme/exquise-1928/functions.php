<?php
/**
 * L'Exquise 1928 Premium - functions
 */
if (!defined('ABSPATH')) exit;

define('EXQUISE_VERSION', '1.0.0');
define('EXQUISE_URI', get_template_directory_uri());
define('EXQUISE_DIR', get_template_directory());

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style']);
    add_theme_support('custom-logo', [
        'height' => 120,
        'width' => 400,
        'flex-height' => true,
        'flex-width' => true,
    ]);
    register_nav_menus([
        'primary' => __('Menu principal', 'exquise-1928'),
        'footer'  => __('Menu footer', 'exquise-1928'),
    ]);
});

add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('exquise-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Outfit:wght@300;400;500;600;700&display=swap', [], null);
    wp_enqueue_style('exquise-main', EXQUISE_URI . '/assets/css/styles.css', ['exquise-fonts'], EXQUISE_VERSION);
    wp_enqueue_script('exquise-main', EXQUISE_URI . '/assets/js/app.js', [], EXQUISE_VERSION, true);
    wp_localize_script('exquise-main', 'EXQUISE_AJAX', [
        'url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('exquise_contact_nonce'),
    ]);
});

require_once EXQUISE_DIR . '/inc/customizer.php';
require_once EXQUISE_DIR . '/inc/cpt-products.php';
require_once EXQUISE_DIR . '/inc/email-routing.php';

/**
 * Helper: get theme mod with default
 */
function exquise_get($key, $default = '') {
    $val = get_theme_mod($key, $default);
    return ($val === null || $val === '') ? $default : $val;
}

/**
 * Helper: image url from theme mod (attachment id or url)
 */
function exquise_img($key, $default = '') {
    $val = get_theme_mod($key, '');
    if (empty($val)) return $default;
    if (is_numeric($val)) {
        $src = wp_get_attachment_image_url((int)$val, 'full');
        return $src ? $src : $default;
    }
    return esc_url($val);
}

/**
 * Output dynamic CSS variables from customizer
 */
add_action('wp_head', function () {
    $gold = esc_html(exquise_get('exquise_color_gold', '#C9A46A'));
    $ink  = esc_html(exquise_get('exquise_color_ink', '#141210'));
    $paper= esc_html(exquise_get('exquise_color_paper', '#F7F3EC'));
    $accent = esc_html(exquise_get('exquise_color_accent', '#E0C48A'));
    echo "<style id='exquise-custom-colors'>:root{--gold:{$gold};--ink:{$ink};--paper:{$paper};--gold-2:{$accent};}</style>\n";
});

/**
 * Allow SVG upload for admins (logos)
 */
add_filter('upload_mimes', function($mimes){
    if (current_user_can('manage_options')) $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});
