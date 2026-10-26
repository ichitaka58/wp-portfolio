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

// [work_links] の中身：GitHub / Demo へのリンクを出力する（URLが入力されているものだけ）
// 出力例：<div class="work-links"><a href="https://github.com/..." ...>GitHub</a><a href="https://..." ...>Demo</a></div>
function ichitaka58_works_links_render()
{
  // Query Loop の中で呼ばれるので、今表示しているカードの work の ID が取れる
  $ID = get_the_ID();
  // URLが未入力のときは '' が返る
  $github_url = esc_url(get_post_meta($ID, '_ichitaka58_github_url', true));
  $demo_url = esc_url(get_post_meta($ID, '_ichitaka58_demo_url', true));

  // URLがあるものだけ <a> を作る（target="_blank" で新しいタブで開く）
  $github_links = $github_url === '' ? '' : '<a href="' . $github_url . '" target="_blank" rel="noopener noreferrer">GitHub</a>' ;
  $demo_links = $demo_url === '' ? '' : '<a href="' . $demo_url . '" target="_blank" rel="noopener noreferrer">Demo</a>';
  $html = $github_links . $demo_links;

  // どちらも無いときは、空の <div> を出さずに何も表示しない
  return $html === '' ? '' : '<div class="work-links">' . $html . '</div>';
}

// ショートコード [work_links] を登録する
function ichitaka58_works_register_links_shortcode()
{
  // add_shortcode( ショートコード名, 呼び出す関数名 );
  add_shortcode('work_links', 'ichitaka58_works_links_render');
}
add_action('init', 'ichitaka58_works_register_links_shortcode');

// ショートコードブロックは通常、Query Loop が終わってから実行されるため、
// get_the_ID() がカードの work ではなく固定ページ Home の ID になってしまう。
// ブロックを描いた時点で実行して、カードの work の ID が取れるようにする
function ichitaka58_works_do_shortcode_in_loop($block_content)
{
  return do_shortcode($block_content);
}
add_filter('render_block_core/shortcode', 'ichitaka58_works_do_shortcode_in_loop');
