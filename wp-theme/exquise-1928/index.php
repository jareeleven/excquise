<?php get_header(); ?>
<section class="page-hero" style="min-height:40vh;">
  <div class="page-hero-bg"><img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/fichier_produit_386.jpg'); ?>" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <p class="eyebrow hero-eyebrow"><span class="line"></span>Actualités</p>
    <h1 class="hero-title"><span class="hero-title-main"><?php bloginfo('name'); ?></span></h1>
  </div>
</section>
<section class="section news">
  <div class="container">
    <div class="news-grid">
      <?php if (have_posts()): while(have_posts()): the_post(); ?>
        <article class="news-card reveal">
          <div class="news-card-media"><?php if(has_post_thumbnail()) the_post_thumbnail('large'); ?></div>
          <div class="news-card-body">
            <p class="news-date"><?php echo esc_html(get_the_date('d F Y')); ?></p>
            <h3 class="news-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <p class="news-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
          </div>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>
<?php get_footer(); ?>