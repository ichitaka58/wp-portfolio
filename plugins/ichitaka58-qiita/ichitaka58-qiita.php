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
  $response = wp_remote_get('https://qiita.com/api/v2/items?query=user:ichitaka58&per_page=20');
  $body = wp_remote_retrieve_body($response);
  $articles = json_decode($body, true);
  $html = '';
  foreach($articles as $article) {
    $url = esc_url($article['url']);
    $title = esc_html($article['title']);
    $html .= '<li>
    <a href="' . $url . '" target="_blank" rel="noopener">' . $title . '</a>
    </li>';
  }
  return '<ul>' . $html . '</ul>';
}

function ichitaka58_qiita_register_shortcode()
{
  add_shortcode('ichitaka58_qiita', 'ichitaka58_qiita_render');
}
add_action('init', 'ichitaka58_qiita_register_shortcode');
