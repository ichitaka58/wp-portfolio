<?php

// テーマの機能を有効にする（タイトルを WordPress に出させる）
function ichitaka58_mono_setup()
{
  add_theme_support('title-tag');
}
add_action('after_setup_theme', 'ichitaka58_mono_setup');
