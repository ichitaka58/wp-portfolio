<?php

// テーマの機能を有効にする（タイトルを WordPress に出させる）
function ichitaka58_mono_setup()
{
  add_theme_support('title-tag');
  register_nav_menus(
    array(
      'primary' => 'メインメニュー',
    )
  );
}
add_action('after_setup_theme', 'ichitaka58_mono_setup');

// CSSとGoogle Fontsを読み込む
function ichitaka58_mono_enqueue()
{
  wp_enqueue_style(
    'ichitaka58-mono-fonts',
    'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Shippori+Mincho:wght@400;500&family=Noto+Sans+JP:wght@300;400;500&display=swap',
    array(),
    null
  );
  wp_enqueue_style(
    'ichitaka58-mono-style',
    get_stylesheet_uri(),
    array('ichitaka58-mono-fonts'),
    wp_get_theme()->get('Version')
  );
  wp_enqueue_script(
    'ichitaka58-mono-nav',
    get_theme_file_uri('assets/js/nav.js'),
    array(),
    wp_get_theme()->get('Version'),
    array(
      'strategy' => 'defer'
    )
  );
}
add_action('wp_enqueue_scripts', 'ichitaka58_mono_enqueue');

// カスタマイザーに Skills の入力欄を作る
function ichitaka58_mono_customize_register($wp_customize)
{
  $wp_customize->add_section('ichitaka58_mono_skills', array(
    'title' => 'Skills'
  ));

  $wp_customize->add_setting('skills_frequent', array(
    'default' => 'TypeScript, React, Next.js, PHP / Laravel, TailwindCSS, JavaScript, GitHub',
    'sanitize_callback' => 'sanitize_text_field'
  ));

  $wp_customize->add_control('skills_frequent', array(
    'label' => '使用頻度が高いもの',
    'section' => 'ichitaka58_mono_skills',
    'type' => 'text'
  ));

  $wp_customize->add_setting('skills_app', array(
    'default' => 'Python, Hono, GitHub Actions, Docker, Cloudflare, Firebase',
    'sanitize_callback' => 'sanitize_text_field'
  ));

  $wp_customize->add_control('skills_app', array(
    'label' => 'アプリで使用経験あり',
    'section' => 'ichitaka58_mono_skills',
    'type' => 'text'
  ));
}
add_action('customize_register', 'ichitaka58_mono_customize_register');

// skillのリストを取得して表示する関数
function ichitaka58_mono_skills_list($mod_name)
{
  $skills = get_theme_mod($mod_name);
  $skills = explode(',', $skills);
  foreach ($skills as $skill) {
    $skill = trim($skill);
    if ($skill === '') continue;
    echo '<li>' . esc_html($skill) . '</li>';
  }
}
