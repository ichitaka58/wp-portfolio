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
    'page-attributes',
  );

  $args = array(
    'labels' => $labels,
    'public' => true,
    'has_archive' => false,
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

  $github_icon = '<svg width="14" height="14" aria-hidden="true" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>';

  $demo_icon = '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"/><path d="m21 3-9 9"/><path d="M15 3h6v6"/></svg>';

  $new_tab_text = '<span class="screen-reader-text">（新しいタブで開く）</span>';

  // URLがあるものだけ <a> を作る（target="_blank" で新しいタブで開く）
  $github_links = $github_url === '' ? '' :
    '<a href="' . $github_url . '" target="_blank" rel="noopener noreferrer">' . $github_icon . '<span>GitHub</span>'
    . $new_tab_text . '</a>';
  $demo_links = $demo_url === '' ? '' :
    '<a href="' . $demo_url . '" target="_blank" rel="noopener noreferrer">' . $demo_icon . '<span>Demo</span>'
    . $new_tab_text . '</a>';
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
// ショートコードブロックは中身を <p> で包むため、そのまま実行すると
// <p><div class="work-links">...</div></p> となり、ブラウザが空の <p> を作ってしまう。
// ショートコードだけを包んでいる <p> を shortcode_unautop() で外してから実行する
function ichitaka58_works_do_shortcode_in_loop($block_content)
{
  $block_content = shortcode_unautop($block_content);
  return do_shortcode($block_content);
}
add_filter('render_block_core/shortcode', 'ichitaka58_works_do_shortcode_in_loop');

// プラグインのstyle.cssを読み込む（バージョンにファイルの更新時刻を使い、CSSを直すたびにキャッシュが更新されるようにする）
function ichitaka58_works_enqueue_style()
{
  wp_enqueue_style(
    'ichitaka58-works',
    plugin_dir_url(__FILE__) . 'style.css',
    array(),
    filemtime(plugin_dir_path(__FILE__) . 'style.css')
  );
}
add_action('wp_enqueue_scripts', 'ichitaka58_works_enqueue_style');

// Works の Query Loopを「順序」の小さい順に並べる
function ichitaka58_works_order_by_menu_order($query)
{
  if ($query['post_type'] === 'work') {
    $query['orderby'] = 'menu_order';
    $query['order'] = 'ASC';
  }
  return $query;
}
add_filter('query_loop_block_query_vars', 'ichitaka58_works_order_by_menu_order');

// work の詳細ページと skill の一覧ページを 404 にする
function ichitaka58_works_redirect_to_404()
{
  if (is_singular('work') || is_tax('skill')) {
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
  }
}
add_action('template_redirect', 'ichitaka58_works_redirect_to_404');