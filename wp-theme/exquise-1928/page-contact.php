<?php
/* Template Name: Contact (Exquise) */
get_header();
$addr = exquise_get('exquise_address', "Desserte n°05 – BP N°959, Zone Industrielle de Chetouane, 13000, Tlemcen – Algérie");
$phone = exquise_get('exquise_phone', '+213 (0)43 27 65 21 / 22 / 23 / 24');
$fax = exquise_get('exquise_fax', '+213 (0)43 27 48 85');
$email = exquise_get('exquise_email', 'contact@exquise1928.com');
$map = exquise_get('exquise_map_query', 'Zone Industrielle de Chetouane Tlemcen Algerie');
?>
<section class="page-hero" style="min-height:52vh;">
  <div class="page-hero-bg"><img src="<?php echo esc_url(exquise_img('exquise_hero_slide_3', EXQUISE_URI . '/assets/images/fichier_produit_384.jpg')); ?>" alt="Contact L'Exquise" /></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <p class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span class="sep">/</span><span>Contact</span></p>
    <p class="eyebrow hero-eyebrow"><span class="line"></span>Nous joindre</p>
    <h1 class="hero-title"><span class="hero-title-top">Parlons de</span><span class="hero-title-main">saveurs.</span></h1>
    <p class="hero-sub" style="opacity:1;max-width:600px;">Nos équipes sont à votre disposition pour répondre à vos questions, demandes d'information ou de partenariat.</p>
  </div>
</section>
<section class="section contact-section">
  <div class="container contact-grid">
    <div class="reveal">
      <p class="eyebrow"><span class="line"></span>Coordonnées</p>
      <h2 class="section-title">Restons en <em>contact.</em></h2>
      <p class="lead">Distributeur, revendeur ou amateur de nos boissons — nous serons ravis d'échanger avec vous.</p>
      <div class="contact-cards">
        <div class="contact-card"><div class="contact-card-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11Z" stroke="currentColor" stroke-width="1.4"/><circle cx="12" cy="10" r="2.7" stroke="currentColor" stroke-width="1.4"/></svg></div><div><h4>Adresse</h4><p><?php echo nl2br(esc_html($addr)); ?></p></div></div>
        <div class="contact-card"><div class="contact-card-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M22 16.9v3a2 2 0 0 1-2.18 2 19.8 19.8 0 0 1-8.63-3.07A19.5 19.5 0 0 1 5.17 12.8 19.8 19.8 0 0 1 2.11 4.14 2 2 0 0 1 4.09 2h3a2 2 0 0 1 2 1.72c.13 1 .37 1.98.72 2.92a2 2 0 0 1-.45 2.11L8.09 10a16 16 0 0 0 5.91 5.91l1.27-1.27a2 2 0 0 1 2.11-.45c.94.35 1.92.59 2.92.72A2 2 0 0 1 22 16.9Z" stroke="currentColor" stroke-width="1.4"/></svg></div><div><h4>Téléphone</h4><p><a href="tel:+21343276521"><?php echo esc_html($phone); ?></a></p><p style="margin-top:6px;font-size:13px;color:#7A756F;">Fax : <?php echo esc_html($fax); ?></p></div></div>
        <div class="contact-card"><div class="contact-card-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M4 4h16v16H4V4Z" stroke="currentColor" stroke-width="1.4"/><path d="m22 6-10 7L2 6" stroke="currentColor" stroke-width="1.4"/></svg></div><div><h4>Email</h4><p><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></p></div></div>
      </div>
    </div>
    <div class="reveal">
      <?php echo do_shortcode('[exquise_contact_form]'); ?>
    </div>
  </div>
</section>
<section style="background:#141210;">
  <div class="container" style="padding-top:0; padding-bottom:70px;">
    <div class="reveal" style="border:1px solid rgba(255,255,255,0.08); overflow:hidden; height:420px; background:#222;">
      <iframe title="L'EXQUISE 1928 - Localisation" src="https://www.google.com/maps?q=<?php echo rawurlencode($map); ?>&output=embed" width="100%" height="420" style="border:0; filter:grayscale(100%) contrast(1.1) brightness(0.88);" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section>
<?php get_footer(); ?>