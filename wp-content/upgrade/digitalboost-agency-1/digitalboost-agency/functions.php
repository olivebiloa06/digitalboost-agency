<?php
function digitalboost_setup(){
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo');
  register_nav_menus(array('primary' => __('Menu principal','digitalboost-agency')));
}
add_action('after_setup_theme','digitalboost_setup');

function digitalboost_assets(){
  wp_enqueue_style('digitalboost-style', get_stylesheet_uri(), array(), '1.0');
}
add_action('wp_enqueue_scripts','digitalboost_assets');

function digitalboost_excerpt_length($length){ return 22; }
add_filter('excerpt_length','digitalboost_excerpt_length');
