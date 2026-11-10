<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <header class="site-header">
    <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">ICHITAKA58</a>
    <nav aria-label="メインメニュー">
      <button type="button" class="nav-toggle" aria-controls="site-nav" aria-expanded="false">
        <span class="screen-reader-text">メニュー</span>
        <span></span>
        <span></span>
        <span></span>
      </button>
      <?php wp_nav_menu(array(
        'theme_location' => 'primary',
        'container' => false,
        'menu_class' => 'site-nav',
        'menu_id' => 'site-nav'
      )); ?>
    </nav>
  </header>
  