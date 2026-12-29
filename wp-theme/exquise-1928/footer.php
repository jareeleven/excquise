<?php if (!defined('ABSPATH')) exit;
$fb = exquise_get('exquise_facebook', 'https://www.facebook.com/Lexquise-426333004399846/');
$tw = exquise_get('exquise_twitter', 'https://twitter.com/exquise1928');
$addr = exquise_get('exquise_address', "Desserte n°05 – BP N°959, Zone Industrielle de Chetouane, 13000, Tlemcen – Algérie");
$phone = exquise_get('exquise_phone', '+213 (0)43 27 65 21 / 22 / 23 / 24');
$email = exquise_get('exquise_email', 'contact@exquise1928.com');
$tag = exquise_get('exquise_footer_tagline', "Authentique, naturelle, pétillante.\nUne marque de Tlemcen depuis 1928.");
$copy = exquise_get('exquise_footer_copyright', "© 2026 L'EXQUISE 1928. Tous droits réservés.");
$made = exquise_get('exquise_footer_made', "Fièrement fabriqué à Tlemcen, Algérie.");
?>
  <footer class="site-footer" id="footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <?php if (has_custom_logo()): $logo_id = get_theme_mod('custom_logo'); $logo = wp_get_attachment_image_url($logo_id, 'full'); ?>
          <img src="<?php echo esc_url($logo); ?>" alt="<?php bloginfo('name'); ?>" class="footer-logo" />
        <?php else: ?>
          <img src="<?php echo esc_url(EXQUISE_URI . '/assets/images/logo-white2.png'); ?>" alt="L'Exquise 1928" class="footer-logo" />
        <?php endif; ?>
        <p class="footer-tag"><?php echo nl2br(esc_html($tag)); ?></p>
        <div class="footer-socials">
          <?php if ($fb): ?><a href="<?php echo esc_url($fb); ?>" target="_blank" rel="noopener" aria-label="Facebook" class="social-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.49-3.92 3.78-3.92 1.1 0 2.24.2 2.24.2v2.47H15.2c-1.24 0-1.63.78-1.63 1.58v1.88h2.78l-.44 2.91h-2.34V20A10 10 0 0 0 22 12.06Z"/></svg></a><?php endif; ?>
          <?php if ($tw): ?><a href="<?php echo esc_url($tw); ?>" target="_blank" rel="noopener" aria-label="X / Twitter" class="social-link"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a><?php endif; ?>
        </div>
      </div>
      <div class="footer-col">
        <h4 class="footer-title">Navigation</h4>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a></li>
          <li><a href="<?php echo esc_url(home_url('/notre-histoire/')); ?>">Notre Histoire</a></li>
          <li><a href="<?php echo esc_url(home_url('/nos-produits/')); ?>">Nos Produits</a></li>
          <li><a href="<?php echo esc_url(home_url('/#savoir-faire')); ?>">Savoir-faire</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 class="footer-title">Produits</h4>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/nos-produits/#sodas')); ?>">Sodas</a></li>
          <li><a href="<?php echo esc_url(home_url('/nos-produits/#sirops')); ?>">Sirops</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Devenir partenaire</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4 class="footer-title">Contact</h4>
        <ul class="footer-contact">
          <li><span class="fc-label">Adresse</span><span><?php echo esc_html($addr); ?></span></li>
          <li><span class="fc-label">Téléphone</span><a href="tel:+21343276521"><?php echo esc_html($phone); ?></a></li>
          <li><span class="fc-label">Email</span><a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a></li>
        </ul>
      </div>
    </div>
    <div class="container footer-bottom">
      <p><?php echo esc_html($copy); ?></p>
      <p class="footer-made"><?php echo esc_html($made); ?></p>
    </div>
  </footer>
  <button class="back-to-top" id="backToTop" aria-label="Remonter en haut">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 19V5m0 0-6 6m6-6 6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </button>
  <?php wp_footer(); ?>
</body>
</html>
