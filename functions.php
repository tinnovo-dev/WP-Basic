<?php
/**
 * WP Basic: funciones del tema.
 */

if (!defined('ABSPATH')) {
    exit;
}

function wp_basic_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

    register_nav_menus(array(
        'primary' => __('Menú principal', 'wp-basic'),
    ));
}
add_action('after_setup_theme', 'wp_basic_setup');

function wp_basic_assets() {
    // Fuentes Ubuntu y Ubuntu Mono.
    wp_enqueue_style(
        'wp-basic-fonts',
        'https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,400&family=Ubuntu+Mono:ital,wght@0,400;0,700;1,400&display=swap',
        array(),
        null
    );

    // Bootstrap 5.
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
        array(),
        '5.3.3'
    );
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.3',
        true
    );

    // Estilos del tema, después de Bootstrap para poder ajustarlo.
    wp_enqueue_style(
        'wp-basic-style',
        get_stylesheet_uri(),
        array('bootstrap', 'wp-basic-fonts'),
        wp_get_theme()->get('Version')
    );
}
add_action('wp_enqueue_scripts', 'wp_basic_assets');

/**
 * Clases de Bootstrap para los enlaces del menú principal.
 */
function wp_basic_menu_link_class($atts, $item, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $atts['class'] = 'nav-link';
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'wp_basic_menu_link_class', 10, 3);

function wp_basic_menu_item_class($classes, $item, $args) {
    if (isset($args->theme_location) && $args->theme_location === 'primary') {
        $classes[] = 'nav-item';
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'wp_basic_menu_item_class', 10, 3);
