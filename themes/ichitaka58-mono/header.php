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
    <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">ICHITAKA58</a>
    <nav aria-label="メインメニュー">
      <ul class="site-nav">
        <li><a href="#about">ABOUT</a></li>
        <li><a href="#skills">SKILLS</a></li>
        <li><a href="#works">WORKS</a></li>
        <li><a href="#articles">ARTICLES</a></li>
        <li><a href="#contact">CONTACT</a></li>
      </ul>
    </nav>
  </header>
