<?php

function ichitaka58_fix_rss_titles($block_content, $block)
{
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
    $broken = esc_html(trim(strip_tags($original)));
    $correct = esc_html(trim($original));
    if ($broken === $correct) {
      continue;
    }
    $block_content = str_replace('>' . $broken . '</a>', '>' . $correct . '</a>', $block_content);
  }
  return $block_content;
}

add_filter('render_block_core/rss', 'ichitaka58_fix_rss_titles', 10, 2);
