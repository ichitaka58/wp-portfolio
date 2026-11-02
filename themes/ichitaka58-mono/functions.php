<?php

// テーマの機能を有効にする（タイトルを WordPress に出させる）
function ichitaka58_mono_setup()
{
  add_theme_support('title-tag');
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
}
add_action('wp_enqueue_scripts', 'ichitaka58_mono_enqueue');
