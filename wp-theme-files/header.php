<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <meta http-equiv="cache-control" content="public">
  <meta http-equiv="cache-control" content="private">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 

  <title><?php echo esc_html(bloginfo('name')); ?></title>

  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>
  <header id="header">
    <div class="header-top-wrapper">
      <div class="container-fluid">
        <div class="navbar-top">
          <a href="<?php echo esc_url(home_url()); ?>" class="header-logo">
            <?php 
              $header_logo = get_field('header_logo', 'option');
              if($header_logo): ?>
                <img src="<?php echo esc_url($header_logo['url']); ?>" alt="<?php echo esc_attr($header_logo['alt']); ?>" />
            <?php else: ?>
              <h1><?php echo esc_html(bloginfo('name')); ?></h1>
            <?php endif; ?>
          </a>

          <?php
            $header_logo_2_link = get_field('header_logo_2_link', 'option');
            $header_logo_2 = get_field('header_logo_2', 'option');
            if($header_logo_2): ?>
              <a href="<?php echo esc_url($header_logo_2_link['url']); ?>" class="header-logo-2">
                <img src="<?php echo esc_url($header_logo_2['url']); ?>" alt="<?php echo esc_attr($header_logo_2['alt']); ?>" />
              </a>
          <?php endif; ?>

          <div class="header-quick-links">
            <?php get_template_part('partials/content', 'header_quick_links'); ?>
          </div>  
        </div>
      </div>
    </div>

    <div class="navbar-bottom">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-xl">
          <button type="button"
              class="navbar-toggler collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#header-nav"
              aria-controls="header-nav"
              aria-expanded="false"
              aria-label="<?php echo esc_attr__('Toggle Navigation', 'ffv'); ?>">
            <svg class="icon-bars">
              <use href="#icon-bars" />
            </svg>
          </button>

          <div id="header-nav" class="collapse navbar-collapse">
            <div class="mobile-quick-links">
              <?php get_template_part('partials/content', 'header_quick_links'); ?>
            </div>

            <?php
              $header_nav_args = array(
                'theme_location' => 'header-nav',
                'menu' => '',
                'container' => '',
                'container_id' => '',
                'container_class' => '',
                'menu_id' => '',
                'menu_class' => 'navbar-nav',
                'echo' => true,
                'fallback_cb' => 'ffv_header_fallback_menu',
                'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                'depth' => 2,
                'walker' => new bootstrap_5_wp_nav_menu_walker()
              );
              wp_nav_menu($header_nav_args);
            ?>
          </div>
        </nav>
      </div>
    </div>
  </header>