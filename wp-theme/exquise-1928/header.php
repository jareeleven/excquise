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
  <a class="wa-header" href="https://wa.me/<?php echo preg_replace('/[^0-9]/','', exquise_get('exquise_whatsapp_number','21343276521')); ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 32 32" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M16.02 5.32c-5.87 0-10.64 4.77-10.64 10.64 0 1.87.49 3.7 1.43 5.31L5.29 26.7l5.58-1.47a10.6 10.6 0 0 0 5.14 1.31h.01c5.86 0 10.63-4.77 10.63-10.64 0-2.84-1.1-5.52-3.11-7.53a10.56 10.56 0 0 0-7.52-3.05Zm0 19.43h-.01a8.83 8.83 0 0 1-4.5-1.23l-.32-.19-3.31.87.88-3.23-.21-.33a8.82 8.82 0 0 1-1.36-4.68c0-4.87 3.97-8.84 8.85-8.84 2.36 0 4.58.92 6.25 2.6a8.78 8.78 0 0 1 2.59 6.25c0 4.87-3.97 8.84-8.84 8.84Zm4.85-6.62c-.27-.13-1.58-.78-1.83-.87-.25-.09-.43-.13-.61.13-.18.27-.7.87-.86 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.33-.79-.71-1.33-1.58-1.48-1.85-.16-.27-.02-.41.12-.55.12-.12.27-.32.4-.47.13-.16.18-.27.27-.45.09-.18.04-.34-.02-.47-.07-.13-.61-1.47-.84-2.01-.22-.53-.44-.46-.61-.47h-.52c-.18 0-.47.07-.72.34-.25.27-.95.93-.95 2.27 0 1.34.97 2.63 1.11 2.81.13.18 1.91 2.92 4.63 4.09.65.28 1.16.45 1.55.57.65.21 1.24.18 1.71.11.52-.08 1.58-.65 1.81-1.27.22-.63.22-1.16.16-1.27-.07-.11-.25-.18-.52-.31Z"/></svg></a>
  <div class="lang-switch" aria-label="Langue">
    <button class="lang-btn active" data-lang="fr">FR</button>
    <button class="lang-btn" data-lang="ar">AR</button>
    <button class="lang-btn" data-lang="en">EN</button>
  </div>
</header>
