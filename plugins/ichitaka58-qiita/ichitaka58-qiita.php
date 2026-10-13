<?php

/**
 * Plugin Name: ichitaka58 Qiita Articles
 * Description: Qiita API から記事一覧を取得して表示する
 * Version: 0.1.0
 * Author: ichitaka58
 */

if (!defined('ABSPATH')) {
  exit;
}

function ichitaka58_qiita_render()
{
  $articles = get_transient('ichitaka58_qiita_articles');
  if ($articles === false) {
    // APIを呼ぶ
    $response = wp_remote_get('https://qiita.com/api/v2/items?query=user:ichitaka58&per_page=20');
    $error_message = '<p>記事を読み込めませんでした。Qiita で直接ご確認ください。 → <a href="https://qiita.com/ichitaka58" target="_blank" rel="noopener">https://qiita.com/ichitaka58</a></p>';
    if (is_wp_error($response)) {
      error_log('Qiita API request failed: ' . $response->get_error_message());
      return $error_message;
    }
    if (wp_remote_retrieve_response_code($response) !== 200) {
      error_log('Qiita API returned status: ' . wp_remote_retrieve_response_code($response));
      return $error_message;
    }
    // レスポンスの本文を取り出す
    $body = wp_remote_retrieve_body($response);
    // JSONを配列にする
    $articles = json_decode($body, true); // true: 連想配列で受け取る
    set_transient('ichitaka58_qiita_articles', $articles, HOUR_IN_SECONDS);
  }
  $html = '';
  foreach ($articles as $article) {
    $url = esc_url($article['url']);
    $title = esc_html($article['title']);
    // esc_attr: htmlの属性値をエスケープ
    $datetime = esc_attr($article['created_at']);
    // strtotime: 文字列をタイムスタンプに変換 wp_date: タイムスタンプを指定した書式にする
    $date = esc_html(wp_date('Y年n月j日', strtotime($article['created_at'])));
    $html .= '<li class="ichitaka58-qiita__item">
    <a class="ichitaka58-qiita__link" href="' . $url . '" target="_blank" rel="noopener">' . $title . '</a>
    <time class="ichitaka58-qiita__date" datetime="' . $datetime . '">' . $date . '</time>
    </li>';
  }
  return '<ul class="ichitaka58-qiita">' . $html . '</ul>';
}

function ichitaka58_qiita_register_shortcode()
{
  add_shortcode('ichitaka58_qiita', 'ichitaka58_qiita_render');
}
add_action('init', 'ichitaka58_qiita_register_shortcode');

function ichitaka58_qiita_enqueue_style()
{
  wp_enqueue_style(
    'ichitaka58-qiita',
    plugin_dir_url(__FILE__) . 'style.css'
  );
}
add_action('wp_enqueue_scripts', 'ichitaka58_qiita_enqueue_style');
