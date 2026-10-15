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

// メタボックスを登録する
function ichitaka58_works_add_links_meta_box()
{
  // add_meta_box( メタボックスID, メタボックスタイトル, フォームのHTMLを描画するコールバック関数名, 表示する編集画面 );
  add_meta_box(
    'ichitaka58_works_links',
    'Links',
    'ichitaka58_works_render_links_meta_box',
    'work',
  );
}
add_action('add_meta_boxes', 'ichitaka58_works_add_links_meta_box');

// 入力欄を出力する
function ichitaka58_works_render_links_meta_box($post)
{
  // get_post_meta( $post->ID, キー名, true ) で保存済みの値を取り出す
  $github_url = get_post_meta($post->ID, '_ichitaka58_github_url', true);
  $demo_url = get_post_meta($post->ID, '_ichitaka58_demo_url', true);
  // wp_nonce_field( アクション名, フィールド名 ) で nonce を出力する
  wp_nonce_field('ichitaka58_works_links_meta_box_data', 'ichitaka58_works_links_meta_box_nonce');
?>
  <div>
    <label for="ichitaka58_github_url">GitHub URL</label>
    <input type="url" id="ichitaka58_github_url" name="ichitaka58_github_url" value="<?php echo esc_url($github_url); ?>" />
  </div>
  <div>
    <label for="ichitaka58_demo_url">Demo URL</label>
    <input type="url" id="ichitaka58_demo_url" name="ichitaka58_demo_url" value="<?php echo esc_url($demo_url); ?>" />
  </div>
<?php
}

// Linksの入力値を保存する
function ichitaka58_works_save_links_meta_box($post_id)
{
  if (!isset($_POST['ichitaka58_works_links_meta_box_nonce'])) {
    return;
  }
  if (!wp_verify_nonce($_POST['ichitaka58_works_links_meta_box_nonce'], 'ichitaka58_works_links_meta_box_data')) {
    return;
  }
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
    return;
  }
  if (!current_user_can('edit_post', $post_id)) {
    return;
  }
  if (isset($_POST['ichitaka58_github_url'])) {
    $url = esc_url_raw(wp_unslash($_POST['ichitaka58_github_url']));
    if ($url === '') {
      delete_post_meta($post_id, '_ichitaka58_github_url');
    } else {
      update_post_meta($post_id, '_ichitaka58_github_url', $url);
    }
  }
  if (isset($_POST['ichitaka58_demo_url'])) {
    $url = esc_url_raw(wp_unslash($_POST['ichitaka58_demo_url']));
    if ($url === '') {
      delete_post_meta($post_id, '_ichitaka58_demo_url');
    } else {
      update_post_meta($post_id, '_ichitaka58_demo_url', $url);
    }
  }
}
add_action('save_post_work', 'ichitaka58_works_save_links_meta_box');
