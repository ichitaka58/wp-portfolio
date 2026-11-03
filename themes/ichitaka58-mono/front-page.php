<?php get_header(); ?>
<main id="main">
  <section id="hero">
    <h1>ichitaka58</h1>
    <div class="hero-copy">
      <p>三十年以上勤めたＴＶ業界を退社<br>Ｏｖｅｒ５０でプログラミングを始めた人</p>
    </div>
    <img src="<?php echo esc_url(get_theme_file_uri('assets/images/hero.webp')); ?>" alt="空を見上げたヤシの木のシルエット" class="hero-photo">
  </section>
  <section id="about">
    <h2>About</h2>
    <img src="<?php echo esc_url(get_theme_file_uri('assets/images/about.webp')); ?>" alt="ヨットのマストと茅葺き屋根">
  </section>
  <section id="skills">
    <h2>Skills &amp; Learning</h2>
  </section>
  <section id="works">
    <h2>Works</h2>
  </section>
  <section id="articles">
    <h2>Articles</h2>
  </section>
  <section id="contact">
    <h2>Contact</h2>
    <img src="<?php echo esc_url(get_theme_file_uri('assets/images/contact.webp')); ?>" alt="">
  </section>
</main>
<?php get_footer(); ?>