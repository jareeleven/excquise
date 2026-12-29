<?php get_header(); ?>
<?php if (have_posts()): while(have_posts()): the_post(); ?>
<section class="page-hero" style="min-height:46vh;">
  <div class="page-hero-bg">
    <?php if (has_post_thumbnail()): the_post_thumbnail('full'); else: ?><img src="<?php echo esc_url(EXQUISE_URI.'/assets/images/fichier_produit_386.jpg'); ?>" alt=""><?php endif; ?>
  </div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-content">
    <p class="breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Accueil</a><span class="sep">/</span><span><?php the_title(); ?></span></p>
    <h1 class="hero-title"><span class="hero-title-main"><?php the_title(); ?></span></h1>
  </div>
</section>
<section class="section" style="background:var(--paper);">
  <div class="container" style="max-width:980px;">
    <div class="body-text" style="font-size:17px; color:#3E3A36;">
      <?php the_content(); ?>
    </div>
  </div>
</section>
<?php endwhile; endif; ?>
<?php get_footer(); ?>