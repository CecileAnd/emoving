<?php
function mon_theme_enqueue_scripts() {
  // Swiper CSS et JS via CDN
  wp_enqueue_style(
    'swiper-css',
    'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css'
  );
  wp_enqueue_script(
    'swiper-js',
    'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
    array(),
    null,
    true
  );

  // Script d'initialisation Swiper – doit être dans /assets/js/
  wp_enqueue_script(
    'swiper-init',
    get_template_directory_uri() . '/assets/js/swiper-init.js',
    array('swiper-js'),
    null,
    true
  );

  // Style principal (style.css à la racine du thème)
  wp_enqueue_style('mon-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'mon_theme_enqueue_scripts');
