<?php if (!defined('ABSPATH')) exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if (is_front_page()): ?>
  <!-- INTRO / LOADER -->
  <div id="intro" class="intro" aria-label="Introduction L'Exquise 1928">
    <div class="intro-bg">
      <span class="intro-bubble" style="--x:10%;--d:0s;--s:18px"></span>
      <span class="intro-bubble" style="--x:22%;--d:1.2s;--s:10px"></span>
      <span class="intro-bubble" style="--x:35%;--d:.4s;--s:26px"></span>
      <span class="intro-bubble" style="--x:48%;--d:1.8s;--s:14px"></span>
      <span class="intro-bubble" style="--x:62%;--d:.8s;--s:22px"></span>
      <span class="intro-bubble" style="--x:75%;--d:1.5s;--s:12px"></span>
      <span class="intro-bubble" style="--x:88%;--d:.2s;--s:20px"></span>
      <span class="intro-bubble" style="--x:15%;--d:2.1s;--s:8px"></span>
      <span class="intro-bubble" style="--x:55%;--d:2.4s;--s:9px"></span>
      <span class="intro-bubble" style="--x:82%;--d:2s;--s:16px"></span>
    </div>
    <div class="intro-inner">
      <p class="intro-eyebrow"><?php echo esc_html(get_bloginfo('description') ?: 'Tlemcen • Algérie'); ?></p>
      <div class="intro-logo-wrap">
        <div class="intro-glow"></div>
        <?php if (has_custom_logo()): ?>
          <?php $logo_id = get_theme_mod('custom_logo'); $logo = wp_get_attachment_image_url($logo_id, 'full'); ?>
          <img src="<?php echo esc_url($logo); ?>" alt="<?php bloginfo('name'); ?>" class="intro-logo" />
        <?php else: ?>
          <img src="<?php echo esc_url(EXQUISE_URI . '/assets/images/logo-white2.png'); ?>" alt="L'Exquise 1928" class="intro-logo" />
        <?php endif; ?>
      </div>
      <div class="intro-line"><span></span></div>
      <p class="intro-tag">L'authenticité depuis <span class="intro-year"><?php echo esc_html(exquise_get('exquise_marque_badge','1928')); ?></span></p>
    </div>
  </div>
<?php endif; ?>

<header class="site-header <?php echo is_front_page() ? '' : 'scrolled'; ?>" id="site-header">
  <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Accueil">
    <?php if (has_custom_logo()): ?>
      <?php $logo_id = get_theme_mod('custom_logo'); $logo = wp_get_attachment_image_url($logo_id, 'full'); ?>
      <img src="<?php echo esc_url($logo); ?>" alt="<?php bloginfo('name'); ?>" class="brand-logo" />
    <?php else: ?>
      <img src="<?php echo esc_url(EXQUISE_URI . '/assets/images/logo-white2.png'); ?>" alt="L'Exquise 1928" class="brand-logo" />
    <?php endif; ?>
  </a>
  <button class="nav-toggle" id="navToggle" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="mainNav">
    <span></span><span></span>
  </button>
  <nav class="main-nav" id="mainNav">
    <?php
      wp_nav_menu([
        'theme_location' => 'primary',
        'container' => false,
        'items_wrap' => '%3$s',
        'fallback_cb' => function() {
          echo '<a href="'.esc_url(home_url('/')).'" class="nav-link">Accueil</a>';
          echo '<a href="'.esc_url(home_url('/notre-histoire/')).'" class="nav-link">Notre Histoire</a>';
          echo '<a href="'.esc_url(home_url('/nos-produits/')).'" class="nav-link">Nos Produits</a>';
          echo '<a href="'.esc_url(home_url('/#savoir-faire')).'" class="nav-link">Savoir-faire</a>';
          echo '<a href="'.esc_url(home_url('/contact/')).'" class="nav-link nav-link--cta">Contact</a>';
        }
      ]);
    ?>
  </nav>
  <div class="lang-switch" aria-label="Langue">
    <button class="lang-btn active" data-lang="fr">FR</button>
    <button class="lang-btn" data-lang="ar">AR</button>
    <button class="lang-btn" data-lang="en">EN</button>
  </div>
</header>
