<?php

function wedding_files()
{

  /* CSS */

  wp_enqueue_style(
    'reset',
    get_template_directory_uri() . '/css/reset.css'
  );

  /* Swiper CSS */

  wp_enqueue_style(
    'swiper-css',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css'
  );

  /* メインCSS */

  wp_enqueue_style(
    'style',
    get_template_directory_uri() . '/css/style.css'
  );


  /* JS */

  wp_enqueue_script(
    'jquery',
    get_template_directory_uri() . '/js/jquery-3.7.1.min.js',
    array(),
    null,
    true
  );

  wp_enqueue_script(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    array('jquery'),
    null,
    true
  );

  wp_enqueue_script(
    'main-js',
    get_template_directory_uri() . '/js/script.js',
    array('jquery'),
    null,
    true
  );
}

add_action('wp_enqueue_scripts', 'wedding_files');


function force_404_except_front()
{
  if (!is_front_page()) {
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    include(get_template_directory() . '/page-coming-soon.php');
    exit;
  }
}
add_action('template_redirect', 'force_404_except_front');