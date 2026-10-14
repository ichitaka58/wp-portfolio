<?php

/**
 * Plugin Name: ichitaka58 Works
 * Description: works（制作実績）のカスタム投稿タイプを追加する
 * Version: 0.1.0
 * Author: ichitaka58
 */

if (!defined('ABSPATH')) {
  exit;
}

function ichitaka58_works_custom_post_type()
{
  $labels = array(
    'name' => 'Works',
    'singular_name' => 'Work'
  );

  $rewrite = array(
    'slug' => 'works',
  );

  $supports = array(
    'title',
    'editor',
    'thumbnail',
    'excerpt',
  );

  $args = array(
    'labels' => $labels,
    'public' => true,
    'has_archive' => true,
    'rewrite' => $rewrite,
    'show_in_rest' => true,
    'supports' => $supports,
    'menu_icon' => 'dashicons-portfolio'
  );
  register_post_type('work', $args);
}
add_action('init', 'ichitaka58_works_custom_post_type');
