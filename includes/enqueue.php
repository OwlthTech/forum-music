<?php

/**
 * 
 * Load a specific version of jQuery (3.5.1)
 */
add_action('wp_enqueue_scripts', 'load_custom_jquery_version');
function load_custom_jquery_version() {
    // Deregister WordPress bundled jQuery
    wp_deregister_script('jquery');

    // Register your custom jQuery version, load in footer
    wp_register_script(
        'jquery',
        get_template_directory_uri() . '/assets/js/jquery-3.5.1.min.js',
        array(),     // no dependencies
        '3.5.1',
        true         // load in footer
    );

    // Enqueue the custom jQuery
    wp_enqueue_script('jquery');
}

/**
 * 
 * Enqueue
 */
add_action('wp_enqueue_scripts', 'fmt_enqueue');
function fmt_enqueue()
{
    // Enqueue main stylesheet (style.css in theme root)
    wp_enqueue_style('fmt-style', get_stylesheet_uri());

    // Enqueue Bootstrap CSS from assets/css/
    wp_enqueue_style('bootstrap-css', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '4.5.0', 'all');

    // Enqueue custom style.css from assets/css/
    wp_enqueue_style('custom-style', get_template_directory_uri() . '/assets/css/style.css', array('bootstrap-css'), '1.0.1', 'all');

    // Enqueue plugin CSS from assets/css/
    wp_enqueue_style('plugin-style', get_template_directory_uri() . '/assets/css/plugin.css', array(), '1.0.0', 'all');

    // Enqueue line-icons CSS (assuming fonts/ is in theme root)
    wp_enqueue_style('line-icons', get_template_directory_uri() . '/assets/fonts/line-icons.css', array(), '1.0.0', 'all');

    // Enqueue Font Awesome (only one version recommended, I chose latest 6.0.0 here)
    wp_enqueue_style('fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0', 'all');

    // jQuery comes bundled with WordPress — enqueue the WP core jQuery (no path needed)
    wp_enqueue_script('jquery');

    // Enqueue jQuery 3.5.1 from assets/js/ (if you want this version instead of WP core jQuery)
    // Note: Usually not recommended to replace WP core jQuery; uncomment only if necessary
    // wp_deregister_script('jquery');
    // wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/js/jquery-3.5.1.min.js', array(), '3.5.1', true);

    // Enqueue Bootstrap JS from assets/js/, depends on jQuery, load in footer
    wp_enqueue_script('bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), '4.5.0', true);

    // Enqueue plugin.js from assets/js/, depends on jQuery, footer
    wp_enqueue_script('plugin-js', get_template_directory_uri() . '/assets/js/plugin.js', array('jquery'), '1.0.0', true);

    // Enqueue main.js from assets/js/, depends on jQuery, footer
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);

    // Enqueue custom-nav.js from assets/js/, depends on jQuery, footer
    wp_enqueue_script('custom-nav-js', get_template_directory_uri() . '/assets/js/custom-nav.js', array('jquery'), '1.0.0', true);
}
