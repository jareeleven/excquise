<?php get_header();
$hero1 = exquise_img('exquise_hero_slide_1', EXQUISE_URI . '/assets/images/fichier_produit_387.jpg');
$hero2 = exquise_img('exquise_hero_slide_2', EXQUISE_URI . '/assets/images/fichier_produit_386.jpg');
$hero3 = exquise_img('exquise_hero_slide_3', EXQUISE_URI . '/assets/images/fichier_produit_384.jpg');
$hero4 = exquise_img('exquise_hero_slide_4', EXQUISE_URI . '/assets/images/fichier_produit_388.jpg');
$eyebrow = exquise_get('exquise_hero_eyebrow', 'Depuis 1928 • Tlemcen');
$t1 = exquise_get('exquise_hero_title_top', "L'art de la");
$t2 = exquise_get('exquise_hero_title_main', 'soif authentique.');
$sub = exquise_get('exquise_hero_sub', "Faites le plein de saveurs — Authentique, Naturelle … EXQUISE.");
$btn1 = exquise_get('exquise_hero_btn1_label', 'Découvrir nos boissons');
$btn1u = exquise_get('exquise_hero_btn1_url', home_url('/nos-produits/'));
$btn2 = exquise_get('exquise_hero_btn2_label', 'Notre histoire');
$btn2u = exquise_get('exquise_hero_btn2_url', home_url('/notre-histoire/'));
?>

  <!-- HERO -->
  <section class="hero" id="hero">
    <div class="hero-media">
      <div class="hero-slide active" style="--bg:url('<?php echo esc_url($hero1); ?>')"><div class="hero-slide-bg"></div></div>
      <div class="hero-slide" style="--bg:url('<?php echo esc_url($hero2); ?>')"><div class="hero-slide-bg"></div></div>
      <div class="hero-slide" style="--bg:url('<?php echo esc_url($hero3); ?>')"><div class="hero-slide-bg"></div></div>
      <div class="hero-slide" style="--bg:url('<?php echo esc_url($hero4); ?>')"><div class="hero-slide-bg"></div></div>
      <div class="hero-overlay"></div>
      <canvas class="hero-bubbles" id="heroBubbles" aria-hidden="true"></canvas>
      <div class="hero-splash hero-splash--left" aria-hidden="true">
        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path fill="currentColor" d="M43.5,-57.2C56.9,-49.8,68.7,-37.8,75.4,-22.9C82.1,-8,83.7,9.8,78.1,25.2C72.5,40.6,59.7,53.6,44.8,62.1C29.9,70.6,12.9,74.6,-3.4,79.2C-19.7,83.9,-39.4,89.2,-54.1,81.1C-68.8,73,-78.5,51.5,-82.4,30.3C-86.3,9.1,-84.4,-11.8,-76.3,-29.2C-68.2,-46.6,-53.9,-60.5,-38.6,-67.2C-23.3,-73.9,-6.9,-73.4,4.8,-79.9C16.5,-86.5,30.1,-64.6,43.5,-57.2Z" transform="translate(100 100)"/></svg>
      </div>
    </div>
    <div class="hero-content container">
      <p class="eyebrow hero-eyebrow" data-i18n="hero.eyebrow"><span class="line"></span><?php echo esc_html($eyebrow); ?></p>
      <h1 class="hero-title">
        <span class="hero-title-top" data-i18n="hero.title1"><?php echo esc_html($t1); ?></span>
        <span class="hero-title-main" data-i18n="hero.title2"><?php echo esc_html($t2); ?></span>
      </h1>
      <p class="hero-sub" id="heroSub" data-i18n="hero.sub"><?php echo esc_html($sub); ?></p>
      <div class="hero-actions">
        <a href="<?php echo esc_url($btn1u); ?>" class="btn btn-primary" data-i18n="hero.cta1"><?php echo esc_html($btn1); ?></a>
        <a href="<?php echo esc_url($btn2u); ?>" class="btn btn-ghost" data-i18n="hero.cta2">
          <span class="btn-ghost-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.5"/></svg></span>
          <?php echo esc_html($btn2); ?>
        </a>
      </div>
      <div class="hero-stats">
        <div class="stat"><span class="stat-num">1928</span><span class="stat-label" data-i18n="stat.founded">Fondée à Tlemcen</span></div>
        <div class="stat"><span class="stat-num">90+</span><span class="stat-label" data-i18n="stat.years">Années d'expérience</span></div>
        <div class="stat"><span class="stat-num">20</span><span class="stat-label" data-i18n="stat.recipes">Recettes iconiques</span></div>
      </div>
    </div>
    <div class="hero-side">
      <div class="hero-slide-indicators" id="heroIndicators">
        <button class="indicator active" data-slide="0" aria-label="Slide 1"><span>01</span></button>
        <button class="indicator" data-slide="1" aria-label="Slide 2"><span>02</span></button>
        <button class="indicator" data-slide="2" aria-label="Slide 3"><span>03</span></button>
        <button class="indicator" data-slide="3" aria-label="Slide 4"><span>04</span></button>
      </div>
    </div>
    <a class="scroll-cue" href="#marque" aria-label="Défiler"><span class="scroll-cue-line"></span><span data-i18n="hero.scroll">Défiler</span></a>
  </section>


  <!-- Flavor marquee -->
  <div class="flavor-marquee" aria-hidden="true">
    <div class="flavor-marquee-track">
      <span><i class="dot"></i>Ananas</span><span><i class="dot"></i>Citron</span><span><i class="dot"></i>Fraise</span><span><i class="dot"></i>Orange</span><span><i class="dot"></i>Menthe</span><span><i class="dot"></i>Pomme Verte</span><span><i class="dot"></i>Bitter</span><span><i class="dot"></i>Cassis</span><span><i class="dot"></i>Grenadine</span><span><i class="dot"></i>Pêche</span><span><i class="dot"></i>Cerise</span><span><i class="dot"></i>Framboise</span><span><i class="dot"></i>Depuis 1928</span>
      <span><i class="dot"></i>Ananas</span><span><i class="dot"></i>Citron</span><span><i class="dot"></i>Fraise</span><span><i class="dot"></i>Orange</span><span><i class="dot"></i>Menthe</span><span><i class="dot"></i>Pomme Verte</span><span><i class="dot"></i>Bitter</span><span><i class="dot"></i>Cassis</span><span><i class="dot"></i>Grenadine</span><span><i class="dot"></i>Pêche</span><span><i class="dot"></i>Cerise</span><span><i class="dot"></i>Framboise</span><span><i class="dot"></i>Depuis 1928</span>
    </div>
  </div>
  <!-- MARQUE -->
  <section class="section marque" id="marque">
    <div class="container marque-grid">
      <div class="marque-visual reveal">
        <div class="marque-visual-frame">
          <img src="<?php echo esc_url(exquise_img('exquise_marque_image', EXQUISE_URI . '/assets/images/fichier_produit_388.jpg')); ?>" alt="L'Exquise - Depuis 1928" class="marque-img" />
          <div class="marque-badge">
            <span class="marque-badge-top">Depuis</span>
            <span class="marque-badge-year"><?php echo esc_html(exquise_get('exquise_marque_badge','1928')); ?></span>
            <span class="marque-badge-bot">Tlemcen</span>
          </div>
        </div>
        <div class="marque-visual-note"><span class="note-line"></span><p>Une passion familiale, transmise de génération en génération.</p></div>
      </div>
      <div class="marque-content reveal">
        <p class="eyebrow"><span class="line"></span><?php echo esc_html(exquise_get('exquise_marque_eyebrow','La marque')); ?></p>
        <h2 class="section-title"><?php echo esc_html(exquise_get('exquise_marque_title','Presque un siècle de passion & de goût.')); ?></h2>
        <p class="lead"><?php echo esc_html(exquise_get('exquise_marque_lead',"C'est depuis presque un siècle que l'entreprise familiale l'EXQUISE se passionne sans limites pour les procédés de fabrication des boissons rafraîchissantes, parvenant ainsi à élaborer des produits d'une grande qualité.")); ?></p>
        <p class="body-text"><?php echo esc_html(exquise_get('exquise_marque_p2',"Ayant débuté avec le volet des boissons gazeuses, l'éventail des produits l'EXQUISE n'a cessé de croître et s'est enrichi de nouvelles gammes, comme celle des sirops à titre d'exemple. Chaque boisson est le fruit d'une sélection minutieuse des ingrédients et d'un respect scrupuleux des normes sanitaires.")); ?></p>
        <div class="marque-pillars">
          <div class="pillar"><span class="pillar-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M12 3v18M5 7c2-2 5-2 7 0s5 2 7 0M5 12c2-2 5-2 7 0s5 2 7 0M5 17c2-2 5-2 7 0s5 2 7 0" stroke="currentColor" stroke-width="1.2"/></svg></span><div><h4>Authentique</h4><p>Des recettes fidèles à l'esprit originel.</p></div></div>
          <div class="pillar"><span class="pillar-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M12 3 13.8 8.2 19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3Z" stroke="currentColor" stroke-width="1.2"/></svg></span><div><h4>Qualité</h4><p>Une exigence permanente, de la source à la bouteille.</p></div></div>
        </div>
        <a href="<?php echo esc_url(home_url('/notre-histoire/')); ?>" class="link-arrow">Découvrir notre histoire <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14m-6-5 5 5-5 5" stroke="currentColor" stroke-width="1.5"/></svg></a>
      </div>
    </div>
  </section>

  <!-- PRODUITS (from CPT, fallback to static) -->
  <section class="section products" id="produits">
    <div class="container">
      <div class="section-head section-head--row reveal">
        <div>
          <p class="eyebrow"><span class="line"></span>Nos créations</p>
          <h2 class="section-title">Des saveurs qui <em>marquent les esprits.</em></h2>
        </div>
        <p class="section-lead">Des boissons gazeuses iconiques aux sirops authentiques, chaque recette L'EXQUISE est une invitation au plaisir.</p>
      </div>
      <div class="product-tabs reveal" role="tablist" aria-label="Catégories de produits">
        <button class="tab-btn active" data-tab="sodas" role="tab" aria-selected="true">Sodas</button>
        <button class="tab-btn" data-tab="sirops" role="tab" aria-selected="false">Sirops</button>
      </div>
      <div class="product-grid" id="productGrid">
        <?php
        $sodas = exquise_get_products('sodas', false, 6);
        $sirops = exquise_get_products('sirops', false, 6);
        $render_cards = function($q, $cat, $hidden=false) {
          if (!$q->have_posts()) return false;
          while ($q->have_posts()) { $q->the_post();
            $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
            if (!$img) $img = EXQUISE_URI . '/assets/images/fichier_produit_72.jpg';
            $flavor = get_post_meta(get_the_ID(),'exquise_flavor',true) ?: 'Saveur authentique';
            $formats = get_post_meta(get_the_ID(),'exquise_formats',true) ?: '';
            $desc = get_post_meta(get_the_ID(),'exquise_short_desc',true) ?: wp_trim_words(get_the_excerpt(), 18);
            $accent = get_post_meta(get_the_ID(),'exquise_accent',true) ?: '#C9A46A';
            ?>
            <article class="product-card reveal" data-cat="<?php echo esc_attr($cat); ?>" style="--accent:<?php echo esc_attr($accent); ?>;<?php echo $hidden?'display:none;':''; ?>">
              <div class="product-card-media">
                <div class="product-card-bg"></div><div class="shine"></div>
                <div class="product-fizz" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div><div class="product-hover"><span>Découvrir</span></div>
                <img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>" class="product-img" loading="lazy" />
                <div class="product-card-tag"><?php echo $cat==='sirops' ? 'Sirop' : 'Soda'; ?></div>
              </div>
              <div class="product-card-body">
                <p class="product-flavor"><?php echo esc_html($flavor); ?></p>
                <h3 class="product-name"><?php the_title(); ?></h3>
                <p class="product-desc"><?php echo esc_html($desc); ?></p>
                <?php if ($formats): ?><span class="product-formats"><?php echo esc_html($formats); ?></span><?php endif; ?>
              </div>
            </article>
          <?php }
          wp_reset_postdata();
          return true;
        };
        $hasSodas = $render_cards($sodas, 'sodas', false);
        $hasSirops = $render_cards($sirops, 'sirops', true);

        if (!$hasSodas && !$hasSirops):
          // Fallback static cards
          $fallback = [
            ['sodas','Ananas','Tropical & fruité','Exotique, fruitée et intense — une invitation au voyage.','PET 33cl • 1L • 2L', EXQUISE_URI.'/assets/produits/fichier_produit_389.jpg','#F2A93B'],
            ['sodas','Fraise','Fruits rouges','La douceur des fruits rouges, le bonheur du printemps.','PET 33cl • 1L • 2L', EXQUISE_URI.'/assets/produits/fichier_produit_259.jpg','#E86A7A'],
            ['sodas','Citron','Agrumes & fraîcheur',"Pétillante et intense, l'essence du rafraîchissement.",'PET 33cl • 1L • 2L', EXQUISE_URI.'/assets/produits/fichier_produit_277.jpg','#F5C84C'],
            ['sodas','Orange','Méditerranéen','Classique et indémodable, le goût de notre enfance.','PET 33cl • 1L • 2L', EXQUISE_URI.'/assets/produits/fichier_produit_274.jpg','#F28C28'],
            ['sodas','Pomme Verte','Vif & fruité','Léger et goûteux, un juste équilibre de fraîcheur.','PET 33cl • 1L • 2L', EXQUISE_URI.'/assets/produits/fichier_produit_283.jpg','#7BC67B'],
            ['sodas','Nature',"L'original","Artisanal, à base d'extrait naturel de citron. Un classique.",'PET 33cl • 1L • 2L', EXQUISE_URI.'/assets/produits/fichier_produit_280.jpg','#C9A46A'],
            ['sirops','Fraise','Fruits rouges','La douceur des fruits rouges, finement préparée.','Verre 1L • Plastique 0,9L', EXQUISE_URI.'/assets/produits/fichier_produit_335.jpg','#D64545'],
            ['sirops','Citron','Agrumes',"La citronnade idéale pour les longues journées d'été.",'Verre 1L • Plastique 0,9L', EXQUISE_URI.'/assets/produits/fichier_produit_333.jpg','#F2C14E'],
            ['sirops','Menthe','Fraîcheur intense','Macéré depuis la menthe fraîche, un classique rafraîchissant.','Verre 1L • Plastique 0,9L', EXQUISE_URI.'/assets/produits/fichier_produit_338.jpg','#7CB86A'],
            ['sirops','Grenadine','Gourmand & fruité',"Un sirop d'une rare finesse, apprécié des connaisseurs.",'Verre 1L • Plastique 0,9L', EXQUISE_URI.'/assets/produits/fichier_produit_336.jpg','#C23B4A'],
            ['sirops','Pêche','Velouté & solaire',"La saveur ensoleillée de l'été, douce et délicieuse.",'Verre 1L • Plastique 0,9L', EXQUISE_URI.'/assets/produits/fichier_produit_342.jpg','#F59A52'],
            ['sirops','Cassis','Intense & fruité','Des baies méticuleusement sélectionnées, un arôme unique.','Verre 1L • Plastique 0,9L', EXQUISE_URI.'/assets/produits/fichier_produit_331.jpg','#7A4AA0'],
          ];
          foreach ($fallback as $p): $hidden = $p[0]==='sirops' ? 'display:none;' : ''; ?>
            <article class="product-card reveal" data-cat="<?php echo esc_attr($p[0]); ?>" style="--accent:<?php echo esc_attr($p[6]); ?>;<?php echo $hidden; ?>">
              <div class="product-card-media"><div class="product-card-bg"></div><div class="shine"></div><div class="product-fizz" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div><div class="product-hover"><span>Découvrir</span></div><img src="<?php echo esc_url($p[5]); ?>" alt="<?php echo esc_attr($p[1]); ?>" class="product-img" loading="lazy" /><div class="product-card-tag"><?php echo $p[0]==='sirops'?'Sirop':'Soda'; ?></div></div>
              <div class="product-card-body"><p class="product-flavor"><?php echo esc_html($p[2]); ?></p><h3 class="product-name"><?php echo esc_html($p[1]); ?></h3><p class="product-desc"><?php echo esc_html($p[3]); ?></p><span class="product-formats"><?php echo esc_html($p[4]); ?></span></div>
            </article>
          <?php endforeach;
        endif; ?>
      </div>
      <div class="section-cta reveal">
        <a href="<?php echo esc_url(home_url('/nos-produits/')); ?>" class="btn btn-primary">Voir tous les produits</a>
        <p class="section-cta-note">9 sodas &bull; 11 sirops &bull; L'authenticité L'EXQUISE</p>
      </div>
    </div>
  </section>

  <!-- SIGNATURE BANNER -->
  <section class="signature-banner">
    <div class="signature-banner-media" aria-hidden="true">
      <img src="<?php echo esc_url(EXQUISE_URI . '/assets/images/fichier_produit_386.jpg'); ?>" alt="" />
      <div class="signature-banner-overlay"></div>
    </div>
    <div class="container signature-banner-inner reveal">
      <p class="eyebrow eyebrow--light"><span class="line"></span>La promesse L'EXQUISE</p>
      <h2 class="signature-quote">« Authentique, naturelle,<br><em>pétillante de vie.</em> »</h2>
      <p class="signature-sub">De la source à la bouteille, chaque gorgée perpétue un savoir-faire né à Tlemcen en 1928.</p>
    </div>
  </section>

  <!-- SAVOIR-FAIRE -->
  <section class="section craft" id="savoir-faire">
    <div class="container craft-grid">
      <div class="craft-content reveal">
        <p class="eyebrow"><span class="line"></span><?php echo esc_html(exquise_get('exquise_craft_eyebrow','Notre savoir-faire')); ?></p>
        <h2 class="section-title"><?php echo esc_html(exquise_get('exquise_craft_title','La qualité comme héritage.')); ?></h2>
        <p class="lead"><?php echo esc_html(exquise_get('exquise_craft_lead',"Depuis plusieurs générations, l'EXQUISE cultive sa notoriété et adapte ses procédés de fabrication aux dernières technologies, tout en respectant mère Nature.")); ?></p>
        <div class="craft-points">
          <div class="craft-point"><span class="craft-point-num">01</span><div><h4><?php echo esc_html(exquise_get('exquise_craft_1_title',"Une eau d'exception")); ?></h4><p><?php echo esc_html(exquise_get('exquise_craft_1_text',"Puisée directement dans une nappe phréatique à 260m de profondeur, indemne de toute pollution, puis traitée avec un suivi sanitaire permanent.")); ?></p></div></div>
          <div class="craft-point"><span class="craft-point-num">02</span><div><h4><?php echo esc_html(exquise_get('exquise_craft_2_title',"Monitoring du process")); ?></h4><p><?php echo esc_html(exquise_get('exquise_craft_2_text',"Un contrôle continu de la production, de l'approvisionnement en matières premières jusqu'à la commercialisation des produits finis.")); ?></p></div></div>
          <div class="craft-point"><span class="craft-point-num">03</span><div><h4><?php echo esc_html(exquise_get('exquise_craft_3_title',"Engagement qualité")); ?></h4><p><?php echo esc_html(exquise_get('exquise_craft_3_text',"L'EXQUISE s'est engagée dans la démarche HACCP, un système de gestion conçu pour garantir la sécurité alimentaire et la qualité de l'eau.")); ?></p></div></div>
        </div>
        <div class="craft-cert">
          <img src="<?php echo esc_url(EXQUISE_URI . '/assets/images/haccp-logo.png'); ?>" alt="HACCP" class="craft-cert-logo" />
          <p>Démarche HACCP — sécurité alimentaire &amp; contrôle de la qualité de l'eau.</p>
        </div>
      </div>
      <div class="craft-visual reveal">
        <div class="craft-photo craft-photo--a"><img src="<?php echo esc_url(exquise_img('exquise_craft_img1', EXQUISE_URI.'/assets/images/brochure-1.jpg')); ?>" alt="Savoir-faire L'Exquise" /></div>
        <div class="craft-photo craft-photo--b"><img src="<?php echo esc_url(exquise_img('exquise_craft_img2', EXQUISE_URI.'/assets/images/brochure-2.jpg')); ?>" alt="Production L'Exquise" /></div>
        <div class="craft-photo craft-photo--c"><img src="<?php echo esc_url(exquise_img('exquise_craft_img3', EXQUISE_URI.'/assets/images/portfolio-detail-img-3.png')); ?>" alt="L'Exquise qualité" /></div>
        <div class="craft-stamp" aria-hidden="true"><span>Qualité</span><strong>1928</strong></div>
      </div>
    </div>
  </section>

  <!-- ACTUALITÉS (latest posts) -->
  <section class="section news" id="actualites">
    <div class="container">
      <div class="section-head section-head--row reveal">
        <div>
          <p class="eyebrow"><span class="line"></span>Actualités</p>
          <h2 class="section-title">La vie de <em>la marque.</em></h2>
        </div>
        <p class="section-lead">Nouveautés, événements et moments forts qui font battre le cœur d'L'EXQUISE.</p>
      </div>
      <div class="news-grid">
        <?php $news = new WP_Query(['post_type'=>'post','posts_per_page'=>3]); if ($news->have_posts()): while($news->have_posts()): $news->the_post(); ?>
          <article class="news-card reveal">
            <div class="news-card-media"><?php if(has_post_thumbnail()) the_post_thumbnail('large'); else echo '<img src="'.esc_url(EXQUISE_URI.'/assets/images/fichier_produit_17.jpg').'" alt="">'; ?></div>
            <div class="news-card-body">
              <p class="news-date"><?php echo esc_html(get_the_date('d F Y')); ?></p>
              <h3 class="news-title"><?php the_title(); ?></h3>
              <p class="news-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); else: ?>
          <article class="news-card reveal"><div class="news-card-media"><img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/fichier_produit_355.jpg'); ?>" alt="Bonne année 2023"></div><div class="news-card-body"><p class="news-date">01 Janvier 2023</p><h3 class="news-title">Bonne année 2023</h3><p class="news-excerpt">A l'occasion de la nouvelle année, nous vous présentons nos meilleurs vœux de bonheur, santé et réussite.</p></div></article>
          <article class="news-card reveal"><div class="news-card-media"><img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/fichier_produit_17.jpg'); ?>" alt="Lancement du nouveau site"></div><div class="news-card-body"><p class="news-date">02 Décembre 2018</p><h3 class="news-title">Lancement du nouveau site</h3><p class="news-excerpt">L'entreprise L'EXQUISE vous accueille sur sa nouvelle plate-forme web, à l'occasion de la célébration des 90 ans de son existence.</p></div></article>
          <article class="news-card reveal"><div class="news-card-media"><img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/fichier_produit_15.jpg'); ?>" alt="Djazagro 2017"></div><div class="news-card-body"><p class="news-date">09 Avril 2017</p><h3 class="news-title">Participation au salon "Djazagro 2017"</h3><p class="news-excerpt">L'entreprise l'EXQUISE a exposé son éventail de produits et ses dernières innovations au salon Djazagro.</p></div></article>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- CONTACT CTA / PARTENAIRE -->
  <section class="section partner-cta" id="partenaires">
    <div class="container partner-cta-grid">
      <div class="partner-cta-content reveal">
        <p class="eyebrow"><span class="line"></span>Distributeurs &amp; partenaires</p>
        <h2 class="section-title">Grandissons <em>ensemble.</em></h2>
        <p class="lead">Vous êtes distributeur, revendeur ou professionnel ? Rejoignez le réseau L'EXQUISE et partagez une marque authentique, aimée depuis 1928.</p>
        <div class="partner-points">
          <span class="partner-point">Une marque patrimoniale</span>
          <span class="partner-point">Des produits de qualité</span>
          <span class="partner-point">Un savoir-faire algérien</span>
        </div>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-primary">Devenir partenaire</a>
      </div>
      <div class="partner-cta-visual reveal">
        <div class="partner-card">
          <img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/fichier_produit_384.jpg'); ?>" alt="Boissons L'Exquise" />
          <div class="partner-card-overlay"><div class="partner-card-inner"><img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/logo-white2.png'); ?>" alt="L'Exquise" class="partner-card-logo" /><p>Tlemcen, Algérie</p></div></div>
        </div>
      </div>
    </div>
  </section>

<?php get_footer(); ?>