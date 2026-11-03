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
    <div class="container about-layout">
      <div class="about-side">
        <p class="section-label">01 &mdash; ABOUT</p>
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/about.webp')); ?>" alt="ヨットのマストと茅葺き屋根" class="about-photo">
      </div>
      <div class="about-main">
        <h2 class="section-title">About</h2>
      </div>
    </div>
  </section>
  <section id="skills">
    <div class="container">
      <p class="section-label">02 &mdash; SKILLS</p>
      <h2 class="section-title">Skills &amp; <i>Learning</i></h2>
    </div>
  </section>
  <section id="works">
    <div class="container">
      <p class="section-label">03 &mdash; WORKS</p>
      <h2 class="section-title">Works</h2>
    </div>
  </section>
  <section id="articles">
    <div class="container">
      <p class="section-label">04 &mdash; ARTICLES</p>
      <h2 class="section-title">Articles</h2>
    </div>
  </section>
  <section id="contact">
    <h2>Contact</h2>
    <img src="<?php echo esc_url(get_theme_file_uri('assets/images/contact.webp')); ?>" alt="">
  </section>
</main>
<?php get_footer(); ?>