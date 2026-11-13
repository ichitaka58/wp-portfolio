<?php get_header(); ?>
<main id="main">

  <section id="hero">
    <h1>ichitaka58</h1>
    <div class="hero-copy">
      <p>ＴＶ業界三十年以上<br><span class="hero-copy-indent">×エンジニア挑戦。</span></p>
    </div>
    <img src="<?php echo esc_url(get_theme_file_uri('assets/images/hero.webp')); ?>" alt="空を見上げたヤシの木のシルエット" class="photo hero-photo">
  </section>

  <div class="contributions">
    <p class="section-label">GitHub Contributions</p>
    <img src="https://ghchart.rshah.org/ichitaka58" alt="ichitaka58 の直近1年間の GitHub コントリビューション状況（ヒートマップ）" width="663" height="104" class="photo">
  </div>

  <section id="about">
    <div class="container about-layout">
      <div class="about-side">
        <p class="section-label">01 &mdash; ABOUT</p>
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/about.webp')); ?>" alt="ヨットのマストと茅葺き屋根" class="photo about-photo">
      </div>
      <div class="about-main">
        <h2 class="section-title">About</h2>
        <p class="about-sub">わたしについて</p>
        <div class="about-body">
          <?php
          $about = get_page_by_path('about');
          if ($about) {
            echo apply_filters('the_content', $about->post_content);
          }
          ?>
        </div>
      </div>
    </div>
  </section>

  <section id="skills">
    <div class="container">
      <p class="section-label">02 &mdash; SKILLS</p>
      <div class="skills-head">
        <h2 class="section-title">Skills &amp; <i>Learning</i></h2>
        <p class="skills-lead">これまでに学んだ言語やフレームワーク、ツール等です。開発現場経験はありませんので、学習経験、個人開発レベルとなります。</p>
      </div>
      <div class="skills-columns">
        <div>
          <h3 class="skills-heading">使用頻度が高いもの</h3>
          <ul class="skills-list">
            <?php
            ichitaka58_mono_skills_list('skills_frequent');
            ?>
          </ul>
        </div>
        <div>
          <h3 class="skills-heading">アプリで使用経験あり</h3>
          <ul class="skills-list">
            <?php
            ichitaka58_mono_skills_list('skills_app');
            ?>
          </ul>
          <p class="skills-note"><span class="skills-note-name">AWS</span><span class="skills-note-text">エクスパンション講座を2回受講し、ハンズオンでEC2へのデプロイを経験</span></p>
        </div>
      </div>
    </div>
  </section>

  <section id="works">
    <div class="container">
      <p class="section-label">03 &mdash; WORKS</p>
      <div class="works-head">
        <h2 class="section-title">Works</h2>
        <p class="works-lead">これまでの制作実績の一部です。</p>
      </div>
      <div class="work-list">
        <?php
        $works = new WP_Query([
          'post_type' => 'work',
          'posts_per_page' => -1,
          'orderby' => 'menu_order',
          'order' => 'ASC'
        ]); ?>
        <?php while ($works->have_posts()) : ?>
          <?php $works->the_post(); ?>
          <article class="work">
            <div class="work-photo">
              <?php the_post_thumbnail(); ?>
            </div>
            <div class="work-info">
              <p class="work-number"><?php echo sprintf('%02d', $works->current_post + 1); ?></p>
              <div class="work-body">
                <h3 class="work-title"><?php the_title(); ?></h3>
                <p class="work-excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
                <?php
                $terms = get_the_terms(get_the_ID(), 'skill');
                if (is_array($terms)) :
                  $names = [];
                  foreach ($terms as $term) {
                    $names[] = $term->name;
                  }
                ?>
                  <p class="work-skills"><?php echo esc_html(implode(' / ', $names)); ?></p>
                <?php endif; ?>
                <div class="work-urls">
                  <?php
                  $github_url = esc_url(get_post_meta(get_the_ID(), '_ichitaka58_github_url', true));
                  $demo_url = esc_url(get_post_meta(get_the_ID(), '_ichitaka58_demo_url', true));
                  if ($github_url) :
                  ?>
                    <a href="<?php echo $github_url; ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
                  <?php endif; ?>
                  <?php if ($demo_url) : ?>
                    <a href="<?php echo $demo_url; ?>" target="_blank" rel="noopener noreferrer">Demo</a>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </article>
        <?php endwhile; ?>
        <?php wp_reset_postdata(); ?>
      </div>
    </div>
  </section>

  <section id="articles">
    <div class="container articles-layout">
      <div class="articles-head">
        <p class="section-label">04 &mdash; ARTICLES</p>
        <h2 class="section-title">Articles</h2>
        <p class="articles-lead">Qiitaの記事</p>
      </div>
      <?php echo do_shortcode('[ichitaka58_qiita]'); ?>
    </div>
  </section>

  <section id="contact">
    <div class="contact-bg"></div>
    <div class="contact-inner">
      <p class="section-label">05 &mdash; CONTACT</p>
      <h2 class="section-title">Contact</h2>
      <p class="contact-text">お仕事・勉強会など、お気軽にお問い合わせください。</p>
      <ul class="contact-links">
        <li><a href="https://github.com/ichitaka58" target="_blank" rel="noopener noreferrer">GitHub</a></li>
        <li><a href="https://x.com/taka_ichi58" target="_blank" rel="noopener noreferrer">X</a></li>
      </ul>
    </div>
  </section>

</main>
<?php get_footer(); ?>
