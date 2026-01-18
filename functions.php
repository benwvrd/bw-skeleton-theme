<?php

require_once get_template_directory() . '/includes/class-vite.php';

add_action('wp_enqueue_scripts', function() {
    $is_dev = defined('WP_DEBUG') && WP_DEBUG;

    // Enqueue JS
    wp_enqueue_script(
        'theme-main', 
        Vite_Loader::get_asset('resources/js/main.js'), 
        [], 
        null, 
        true
    );

    // Enqueue CSS
    // In Dev, Vite injects CSS via JS, but in Prod we need the link tag
    if (!$is_dev) {
        wp_enqueue_style(
            'theme-style', 
            Vite_Loader::get_asset('resources/css/app.css'), 
            [], 
            null
        );
    }
});

// Important: When using Vite JS, you must add type="module" to the script tag
add_filter('script_loader_tag', function($tag, $handle, $src) {
    if ('theme-main' !== $handle) return $tag;
    return '<script type="module" src="' . esc_url($src) . '"></script>';
}, 10, 3);