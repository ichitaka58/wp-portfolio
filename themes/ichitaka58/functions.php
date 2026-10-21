<?php

// RSSブロックで、Qiita記事のタイトルに含まれる<や>などの記号が消えてしまうのを直す
function ichitaka58_fix_rss_titles($block_content, $block)
{
  // $block['attrs'] には、管理画面でブロックに設定した値が入っている
  $feed_url = $block['attrs']['feedURL'] ?? '';
  if ($feed_url === '') {
    return $block_content;
  }
  $feed = fetch_feed($feed_url);
  if (is_wp_error($feed)) {
    return $block_content;
  }
  $items = $feed->get_items(0, $block['attrs']['itemsToShow'] ?? 5);
  foreach ($items as $item) {
    $original = html_entity_decode($item->get_title());
    // $broken：RSSブロックが出力した（記号が消えた）タイトル、$correct：本来のタイトル
    $broken = esc_html(trim(strip_tags($original)));
    $correct = esc_html(trim($original));
    if ($broken === $correct) {
      continue;
    }
    $block_content = str_replace('>' . $broken . '</a>', '>' . $correct . '</a>', $block_content);
  }
  return $block_content;
}

// add_filter( フック名, 関数名, 優先度（小さいほど先に実行・標準は10）, 関数が受け取る引数の数 );
add_filter('render_block_core/rss', 'ichitaka58_fix_rss_titles', 10, 2);

// 子テーマのstyle.cssを読み込む（ブロックテーマでは自動で読み込まれないため）
function ichitaka58_enqueue_style()
{
  // wp_enqueue_style( ハンドル名, URL, 依存するCSS, バージョン );
  // バージョンにファイルの更新時刻を使い、CSSを直すたびにブラウザのキャッシュが更新されるようにする
  wp_enqueue_style(
    'ichitaka58',
    get_stylesheet_uri(),
    array(),
    filemtime(get_stylesheet_directory() . '/style.css')
  );
}
add_action('wp_enqueue_scripts', 'ichitaka58_enqueue_style');

// スキルブロック（投稿タームブロック）のリンクを外して、バッジ用の<span>にする
// 変換前：<a href="http://localhost:8080/skill/php/" rel="tag">PHP</a>
// 変換後：<span class="skill-badges__item">PHP</span>
function ichitaka58_remove_skill_link($block_content, $block)
{
  // カテゴリー・タグなど、skill以外の投稿タームブロックはそのまま返す
  $taxonomy = $block['attrs']['term'] ?? '';
  if ($taxonomy !== 'skill') {
    return $block_content;
  }
  // 開きタグ：hrefのURLがスキルごとに違うので、正規表現で「<a から最初の > まで」を探して置き換える
  $block_content = preg_replace('/<a [^>]*>/', '<span class="skill-badges__item">', $block_content);
  // 閉じタグ：毎回同じ文字なので、普通の置き換えでよい
  $block_content = str_replace('</a>', '</span>', $block_content);
  return $block_content;
}
add_filter('render_block_core/post-terms', 'ichitaka58_remove_skill_link', 10, 2);
