<?php
if (!defined('ABSPATH')) exit;

/**
 * CPT: Produits + Taxonomie: Gammes
 */
add_action('init', function () {
    register_post_type('produit', [
        'labels' => [
            'name' => 'Produits',
            'singular_name' => 'Produit',
            'add_new' => 'Ajouter un produit',
            'add_new_item' => 'Ajouter un nouveau produit',
            'edit_item' => 'Modifier le produit',
            'new_item' => 'Nouveau produit',
            'view_item' => 'Voir le produit',
            'search_items' => 'Rechercher un produit',
            'not_found' => 'Aucun produit trouvé',
            'menu_name' => 'Produits (Boissons)',
        ],
        'public' => true,
        'has_archive' => false,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-filter',
        'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
        'rewrite' => ['slug' => 'produit'],
    ]);

    register_taxonomy('gamme_produit', 'produit', [
        'labels' => [
            'name' => 'Gammes',
            'singular_name' => 'Gamme',
            'add_new_item' => 'Ajouter une gamme',
            'edit_item' => 'Modifier la gamme',
            'menu_name' => 'Gammes',
        ],
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite' => ['slug' => 'gamme'],
    ]);
});

/**
 * Meta boxes for product details
 */
add_action('add_meta_boxes', function () {
    add_meta_box('exquise_produit_meta', 'Détails du produit (L\'EXQUISE)', 'exquise_produit_meta_cb', 'produit', 'normal', 'high');
});

function exquise_produit_meta_cb($post) {
    wp_nonce_field('exquise_produit_save', 'exquise_produit_nonce');
    $fields = [
        'exquise_flavor' => ['label' => 'Accroche saveur (ex: Tropical & fruité)', 'type' => 'text'],
        'exquise_formats' => ['label' => 'Formats / conditionnements (ex: PET 33cl • 1L • 2L)', 'type' => 'text'],
        'exquise_short_desc' => ['label' => 'Description courte (carte)', 'type' => 'textarea'],
        'exquise_accent' => ['label' => 'Couleur accent carte (hex, ex: #F2A93B)', 'type' => 'text'],
        'exquise_featured_home' => ['label' => 'Afficher sur l\'accueil (1 = oui, 0 = non)', 'type' => 'text'],
        'exquise_order' => ['label' => 'Ordre d\'affichage (nombre)', 'type' => 'text'],
    ];
    foreach ($fields as $key => $cfg) {
        $val = get_post_meta($post->ID, $key, true);
        echo '<p style="margin-bottom:14px;"><label style="font-weight:600;display:block;margin-bottom:6px;">' . esc_html($cfg['label']) . '</label>';
        if ($cfg['type'] === 'textarea') {
            echo '<textarea name="' . esc_attr($key) . '" style="width:100%;min-height:90px;">' . esc_textarea($val) . '</textarea>';
        } else {
            echo '<input type="text" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '" style="width:100%;" />';
        }
        echo '</p>';
    }
    echo '<p style="color:#666;font-size:12px;">Astuce : l\'image du produit se règle via "Image mise en avant". La gamme (Sodas/Sirops) se règle via la taxonomie "Gammes".</p>';
}

add_action('save_post_produit', function ($post_id) {
    if (!isset($_POST['exquise_produit_nonce']) || !wp_verify_nonce($_POST['exquise_produit_nonce'], 'exquise_produit_save')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $keys = ['exquise_flavor','exquise_formats','exquise_short_desc','exquise_accent','exquise_featured_home','exquise_order'];
    foreach ($keys as $key) {
        if (isset($_POST[$key])) {
            $val = $key === 'exquise_short_desc' ? sanitize_textarea_field($_POST[$key]) : sanitize_text_field($_POST[$key]);
            update_post_meta($post_id, $key, $val);
        }
    }
});

/**
 * Admin columns
 */
add_filter('manage_produit_posts_columns', function($cols){
    $new = [];
    foreach ($cols as $k=>$v) {
        $new[$k] = $v;
        if ($k === 'title') {
            $new['gamme'] = 'Gamme';
            $new['formats'] = 'Formats';
            $new['featured_home'] = 'Accueil';
        }
    }
    return $new;
});
add_action('manage_produit_posts_custom_column', function($col, $post_id){
    if ($col === 'gamme') {
        $terms = get_the_terms($post_id, 'gamme_produit');
        echo $terms && !is_wp_error($terms) ? esc_html(implode(', ', wp_list_pluck($terms, 'name'))) : '—';
    }
    if ($col === 'formats') echo esc_html(get_post_meta($post_id,'exquise_formats',true) ?: '—');
    if ($col === 'featured_home') echo esc_html(get_post_meta($post_id,'exquise_featured_home',true) ?: '0');
}, 10, 2);

/**
 * Helper: get products for frontend
 */
function exquise_get_products($gamme_slug = '', $only_featured = false, $limit = -1) {
    $args = [
        'post_type' => 'produit',
        'posts_per_page' => $limit,
        'orderby' => ['meta_value_num' => 'ASC', 'title' => 'ASC'],
        'meta_key' => 'exquise_order',
        'order' => 'ASC',
    ];
    $meta_query = [];
    if ($only_featured) {
        $meta_query[] = ['key' => 'exquise_featured_home', 'value' => '1', 'compare' => '='];
    }
    if (!empty($meta_query)) $args['meta_query'] = $meta_query;
    if ($gamme_slug) {
        $args['tax_query'] = [[
            'taxonomy' => 'gamme_produit',
            'field' => 'slug',
            'terms' => $gamme_slug,
        ]];
    }
    return new WP_Query($args);
}
