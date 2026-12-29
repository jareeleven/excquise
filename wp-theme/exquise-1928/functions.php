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
 * WhatsApp floating button
 */
add_action('wp_footer', function () {
    $number = preg_replace('/[^0-9]/', '', exquise_get('exquise_whatsapp_number', '21343276521'));
    $label = esc_html(exquise_get('exquise_whatsapp_label', 'WhatsApp'));
    if (!$number) return;
    $url = 'https://wa.me/' . $number;
    ?>
    <a class="whatsapp-float" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr($label); ?>">
      <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true"><path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.43 5.31L5.29 26.7l5.58-1.47a10.6 10.6 0 0 0 5.14 1.31h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.11-7.53a10.56 10.56 0 0 0-7.52-3.05Zm0 19.43h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.31.87.88-3.23-.21-.33a8.82 8.82 0 0 1-1.36-4.68c0-4.87 3.97-8.84 8.85-8.84 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.25c0 4.87-3.97 8.84-8.84 8.84Zm4.85-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.48-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.27 0 1.34.97 2.63 1.11 2.81.13.18 1.91 2.92 4.63 4.09.65.28 1.16.45 1.55.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.81-1.27.22-.63.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/></svg>
      <span class="whatsapp-float-label"><?php echo $label; ?></span>
    </a>
    <?php
}, 100);

/**
 * Allow SVG upload for admins (logos)
 */
add_filter('upload_mimes', function($mimes){
    if (current_user_can('manage_options')) $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});
