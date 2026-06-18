<?php

function digitalboost_setup_theme() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'menu-principal' => 'Menu principal'
    ]);
}
add_action('after_setup_theme', 'digitalboost_setup_theme');


function digitalboost_enqueue_styles() {
    wp_enqueue_style('digitalboost-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'digitalboost_enqueue_styles');


function digitalboost_create_pages_and_menu() {

    if (get_option('digitalboost_site_created')) {
        return;
    }

    $pages = [
        'Accueil' => 'accueil',
        'À propos' => 'a-propos',
        'Services' => 'services',
        'Portfolio' => 'portfolio',
        'Blog' => 'blog',
        'FAQ' => 'faq',
        'Témoignages' => 'temoignages',
        'Contact' => 'contact',
        'Demande de devis' => 'demande-de-devis',
        'Rendez-vous' => 'rendez-vous'
    ];

    $page_ids = [];

    foreach ($pages as $title => $slug) {
        $existing_page = get_page_by_path($slug);

        if (!$existing_page) {
            $page_id = wp_insert_post([
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => ''
            ]);
        } else {
            $page_id = $existing_page->ID;
        }

        $page_ids[$slug] = $page_id;
    }

    update_option('show_on_front', 'page');
    update_option('page_on_front', $page_ids['accueil']);
    update_option('page_for_posts', $page_ids['blog']);

    $menu_name = 'Menu principal';
    $menu = wp_get_nav_menu_object($menu_name);

    if (!$menu) {
        $menu_id = wp_create_nav_menu($menu_name);

        $menu_pages = [
            'accueil',
            'a-propos',
            'services',
            'portfolio',
            'blog',
            'faq',
            'contact'
        ];

        foreach ($menu_pages as $slug) {
            wp_update_nav_menu_item($menu_id, 0, [
                'menu-item-title'     => get_the_title($page_ids[$slug]),
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $page_ids[$slug],
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish'
            ]);
        }

        set_theme_mod('nav_menu_locations', [
            'menu-principal' => $menu_id
        ]);
    }

    update_option('digitalboost_site_created', true);
}
add_action('after_switch_theme', 'digitalboost_create_pages_and_menu');