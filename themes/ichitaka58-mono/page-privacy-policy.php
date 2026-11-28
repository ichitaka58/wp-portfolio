<?php get_header(); ?>
<main id="main">
  <section>
    <div class="container">
      <?php while (have_posts()) : ?>
        <?php the_post(); ?>
        <h1 class="section-title">Privacy Policy</h1>
        <p class="about-sub"><?php the_title(); ?></p>
        <div class="privacy-body">
          <?php the_content(); ?>
        </div>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="not-found-link">トップへ戻る</a>
      <?php endwhile; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
