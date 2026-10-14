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

// カスタム投稿タイプworkを登録する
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

// skillタクソノミーを登録する
function ichitaka58_works_skill_taxonomy()
{
  $labels = array(
    'name' => 'Skills',
    'singular_name' => 'Skill',
  );

  $rewrite = array(
    'slug' => 'skill'
  );

  $args = array(
    'labels' => $labels,
    'hierarchical' => false,
    'show_in_rest' => true,
    'show_admin_column' => true,
    'rewrite' => $rewrite,
  );

  register_taxonomy('skill', 'work', $args);
}
add_action('init', 'ichitaka58_works_skill_taxonomy');
