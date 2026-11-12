<?php get_header(); ?>
<main id="main">
  <section>
    <div class="container">
      <p class="section-label">404 &mdash; NOT FOUND</p>
      <h1 class="section-title">NOT FOUND</h1>
      <p class="not-found-lead">お探しのページは見つかりませんでした。</p>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="not-found-link">トップへ戻る</a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
