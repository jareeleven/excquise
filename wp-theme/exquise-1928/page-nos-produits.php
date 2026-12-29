<?php
/* Template Name: Nos Produits (Exquise) */
get_header(); ?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="<?php echo esc_url(exquise_img('exquise_hero_slide_1', EXQUISE_URI . '/assets/images/fichier_produit_387.jpg')); ?>" alt="Produits L'Exquise" /></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <p class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span class="sep">/</span><span>Nos Produits</span></p>
    <p class="eyebrow hero-eyebrow"><span class="line"></span>La collection</p>
    <h1 class="hero-title"><span class="hero-title-top">Des saveurs</span><span class="hero-title-main">inoubliables.</span></h1>
    <p class="hero-sub" style="opacity:1;max-width:600px;">Sodas pétillants et sirops authentiques — chaque recette L'EXQUISE porte l'empreinte d'un savoir-faire né à Tlemcen en 1928.</p>
  </div>
</section>

  <!-- Flavor marquee -->
  <div class="flavor-marquee" aria-hidden="true">
    <div class="flavor-marquee-track">
      <span><i class="dot"></i>Ananas</span><span><i class="dot"></i>Citron</span><span><i class="dot"></i>Fraise</span><span><i class="dot"></i>Orange</span><span><i class="dot"></i>Menthe</span><span><i class="dot"></i>Pomme Verte</span><span><i class="dot"></i>Bitter</span><span><i class="dot"></i>Cassis</span><span><i class="dot"></i>Grenadine</span><span><i class="dot"></i>Pêche</span><span><i class="dot"></i>Cerise</span><span><i class="dot"></i>Framboise</span><span><i class="dot"></i>Depuis 1928</span>
      <span><i class="dot"></i>Ananas</span><span><i class="dot"></i>Citron</span><span><i class="dot"></i>Fraise</span><span><i class="dot"></i>Orange</span><span><i class="dot"></i>Menthe</span><span><i class="dot"></i>Pomme Verte</span><span><i class="dot"></i>Bitter</span><span><i class="dot"></i>Cassis</span><span><i class="dot"></i>Grenadine</span><span><i class="dot"></i>Pêche</span><span><i class="dot"></i>Cerise</span><span><i class="dot"></i>Framboise</span><span><i class="dot"></i>Depuis 1928</span>
    </div>
  </div>
<section class="section catalog-section" id="catalogue">
  <div class="container">
    <?php
    $gammes = get_terms(['taxonomy'=>'gamme_produit','hide_empty'=>false,'orderby'=>'name','order'=>'ASC']);
    $render_grid = function($q, $label) {
      if (!$q->have_posts()) return false; ?>
      <div class="product-grid product-grid--full">
        <?php while($q->have_posts()): $q->the_post();
          $img = get_the_post_thumbnail_url(get_the_ID(),'large') ?: EXQUISE_URI.'/assets/images/fichier_produit_72.jpg';
          $flavor = get_post_meta(get_the_ID(),'exquise_flavor',true) ?: 'Saveur authentique';
          $formats = get_post_meta(get_the_ID(),'exquise_formats',true);
          $desc = get_post_meta(get_the_ID(),'exquise_short_desc',true) ?: wp_trim_words(get_the_excerpt(), 20);
          $accent = get_post_meta(get_the_ID(),'exquise_accent',true) ?: '#C9A46A';
        ?>
        <article class="product-card reveal" style="--accent:<?php echo esc_attr($accent); ?>;">
          <div class="product-card-media"><div class="product-card-bg"></div><div class="shine"></div><div class="product-fizz" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div><div class="product-hover"><span>Découvrir</span></div><img src="<?php echo esc_url($img); ?>" alt="<?php the_title_attribute(); ?>" class="product-img" loading="lazy"><div class="product-card-tag"><?php echo esc_html($label); ?></div></div>
          <div class="product-card-body"><p class="product-flavor"><?php echo esc_html($flavor); ?></p><h3 class="product-name"><?php the_title(); ?></h3><p class="product-desc"><?php echo esc_html($desc); ?></p><?php if($formats): ?><span class="product-formats"><?php echo esc_html($formats); ?></span><?php endif; ?></div>
        </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php return true; };

    $had = false;
    if (!is_wp_error($gammes) && !empty($gammes)) {
      foreach ($gammes as $gamme) {
        $q = exquise_get_products($gamme->slug, false, -1);
        if ($q->have_posts()):
          $had = true;
          $slug = esc_attr($gamme->slug);
          $name = esc_html($gamme->name);
          $descg = term_description($gamme) ? wp_strip_all_tags(term_description($gamme)) : ($slug==='sirops' ? "Des sirops à la tradition préservée, riches en arômes, à diluer dans de l'eau fraîche pour retrouver le goût vrai des fruits." : "Des boissons gazeuses iconiques, élaborées avec une eau d'exception et des arômes soigneusement sélectionnés. À savourer bien frais.");
          ?>
          <div class="catalog-group" id="<?php echo $slug; ?>">
            <div class="catalog-group-head reveal">
              <div><p class="eyebrow"><span class="line"></span>Gamme</p><h2 class="section-title"><?php echo $name; ?> <em>authentiques.</em></h2></div>
              <p><?php echo esc_html($descg); ?></p>
            </div>
            <?php $render_grid($q, $name); ?>
          </div>
        <?php endif;
      }
    }
    if (!$had) {
      // Fallback: show static full catalog by including the static file's grid (simple redirect to static style)
      echo '<p style="padding:20px 0;color:#6A645D;">Ajoutez vos produits dans l\'admin WordPress (menu "Produits (Boissons)") et créez les gammes "Sodas" et "Sirops". Un affichage de démonstration est disponible sur la version statique.</p>';
      // Static fallback minimal
      $static_sodas = [
        ['Ananas','Tropical & fruité',"Exotique, fruitée et intense — un mélange d'eau pétillante et de concentré d'ananas.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_389.jpg','#F2A93B'],
        ['Fraise','Fruits rouges',"D'un goût succulent, la douceur des fruits rouges.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_259.jpg','#E86A7A'],
        ['Bitter','Caractère & amertume',"Concoction à base d'armoise, un incontournable pour les amateurs d'amertume.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_268.jpg','#D4A017'],
        ['Cassis','Intense & fruité',"Un mélange ingénieux d'eau gazeuse et de cassis.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_271.jpg','#7A4AA0'],
        ['Orange','Méditerranéen',"Classique et indémodable, mélange unique d'agrumes et d'eau pétillante.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_274.jpg','#F28C28'],
        ['Citron','Agrumes & fraîcheur',"De l'eau gazéifiée, un arôme unique de citron.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_277.jpg','#F5C84C'],
        ['Nature',"L'original","Artisanal, à base d'extrait naturel de citron et d'eau pétillante.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_280.jpg','#C9A46A'],
        ['Pomme Rouge','Fruité & gourmand',"Tirant ses origines du cidre, à base d'extraits naturels de pomme.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_262.jpg','#D9534F'],
        ['Pomme Verte','Vif & fruité',"Arôme de belles pommes vertes, léger et goûteux.",'PET 33cl • 1L • 2L',EXQUISE_URI.'/assets/produits/fichier_produit_283.jpg','#7BC67B'],
      ];
      $static_sirops = [
        ['Anis','Subtil & aromatique','Transformée au fil des ans en un nectar subtil et désaltérant.','Verre 75cl • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_329.jpg','#D8C07A'],
        ['Cassis','Intense & fruité','Des baies méticuleusement sélectionnées pour un sirop généreux.','Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_331.jpg','#7A4AA0'],
        ['Citron','Agrumes',"La base d'une citronnade idéale pour les longues journées d'été.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_333.jpg','#F2C14E'],
        ['Fraise','Fruits rouges','Goût fruité exclusivement à la fraise, finement préparée.','Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_335.jpg','#D64545'],
        ['Grenadine','Gourmand & fruité',"Un sirop d'une rare finesse qui a fait les beaux jours des connaisseurs.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_336.jpg','#C23B4A'],
        ['Menthe','Fraîcheur intense',"Macéré depuis la menthe fraîche, un régal allongé dans de l'eau pétillante.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_338.jpg','#7CB86A'],
        ['Orange','Méditerranéen',"Mélange unique d'agrumes, à diluer dans de l'eau pétillante très fraîche.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_340.jpg','#F28C28'],
        ['Pêche','Velouté & solaire',"La saveur ensoleillée de l'été, douce et délicieuse.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_342.jpg','#F59A52'],
        ['Pomme Verte','Vif & fruité',"Arôme de belles pommes vertes, goûteux et équilibré.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_344.jpg','#7BC67B'],
        ['Cerise','Délicat & charnu',"Tlemcen, « Ville des cerises » — un sirop d'une rare délicatesse.",'Verre 1L • Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_346.jpg','#C0394A'],
        ['Framboise','Gourmand & intense',"Un fruit rouge très prisé dont L'EXQUISE a su magnifier l'arôme.",'Plastique 0,9L',EXQUISE_URI.'/assets/produits/fichier_produit_348.jpg','#D2527F'],
      ];
      echo '<div class="catalog-group" id="sodas"><div class="catalog-group-head reveal"><div><p class="eyebrow"><span class="line"></span>Gamme</p><h2 class="section-title">Sodas <em>pétillants.</em></h2></div><p>Des boissons gazeuses iconiques, élaborées avec une eau d\'exception et des arômes soigneusement sélectionnés.</p></div><div class="product-grid product-grid--full">';
      foreach($static_sodas as $p){ echo '<article class="product-card reveal" style="--accent:'.$p[5].';"><div class="product-card-media"><div class="product-card-bg"></div><div class="shine"></div><div class="product-fizz" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div><div class="product-hover"><span>Découvrir</span></div><img src="'.esc_url($p[4]).'" alt="'.esc_attr($p[0]).'" class="product-img" loading="lazy"><div class="product-card-tag">Soda</div></div><div class="product-card-body"><p class="product-flavor">'.esc_html($p[1]).'</p><h3 class="product-name">'.esc_html($p[0]).'</h3><p class="product-desc">'.esc_html($p[2]).'</p><span class="product-formats">'.esc_html($p[3]).'</span></div></article>'; }
      echo '</div></div>';
      echo '<div class="catalog-group" id="sirops"><div class="catalog-group-head reveal"><div><p class="eyebrow"><span class="line"></span>Gamme</p><h2 class="section-title">Sirops <em>authentiques.</em></h2></div><p>Des sirops à la tradition préservée, riches en arômes, à diluer dans de l\'eau fraîche.</p></div><div class="product-grid product-grid--full">';
      foreach($static_sirops as $p){ echo '<article class="product-card reveal" style="--accent:'.$p[5].';"><div class="product-card-media"><div class="product-card-bg"></div><div class="shine"></div><div class="product-fizz" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div><div class="product-hover"><span>Découvrir</span></div><img src="'.esc_url($p[4]).'" alt="'.esc_attr($p[0]).'" class="product-img" loading="lazy"><div class="product-card-tag">Sirop</div></div><div class="product-card-body"><p class="product-flavor">'.esc_html($p[1]).'</p><h3 class="product-name">'.esc_html($p[0]).'</h3><p class="product-desc">'.esc_html($p[2]).'</p><span class="product-formats">'.esc_html($p[3]).'</span></div></article>'; }
      echo '</div></div>';
    }
    ?>
  </div>
</section>
<?php get_footer(); ?>