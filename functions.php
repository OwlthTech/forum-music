<?php

/**
 * 
 * Setup
 */
add_action('after_setup_theme', 'fmt_setup');
function fmt_setup()
{
    load_theme_textdomain('forum-travel', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', array('search-form', 'navigation-widgets'));
    add_theme_support('appearance-tools');
    add_theme_support('woocommerce');

    global $content_width;
    if (!isset($content_width)) {
        $content_width = 1920;
    }
    register_nav_menus(array('main-menu' => esc_html__('Main Menu', 'forum-travel')));
    register_nav_menus(array('primary-menu' => esc_html__('Primary Menu', 'forum-travel'), 'footer' => __('Footer Menu', 'textdomain')));
}
// add_filter('nav_menu_css_class', function ($classes, $item, $args) {
//     if ($args->theme_location === 'footer') {
//         $classes[] = 'pb-2'; // 👈 here we inject pb-2
//     }
//     return $classes;
// }, 10, 3);
add_filter('nav_menu_css_class', function ($classes, $item, $args) {
    $theme_location = is_object($args) ? ($args->theme_location ?? '') : ($args['theme_location'] ?? '');

    if ($theme_location === 'footer') {
        $classes[] = 'pb-2';
    }

    return $classes;
}, 10, 3);

/**
 * 
 * Footer
 */
add_action('wp_footer', 'fmt_footer');
function fmt_footer()
{
?>
    <script>
        jQuery(document).ready(function($) {
            var deviceAgent = navigator.userAgent.toLowerCase();
            if (deviceAgent.match(/(iphone|ipod|ipad)/)) {
                $("html").addClass("ios");
                $("html").addClass("mobile");
            }
            if (deviceAgent.match(/(Android)/)) {
                $("html").addClass("android");
                $("html").addClass("mobile");
            }
            if (navigator.userAgent.search("MSIE") >= 0) {
                $("html").addClass("ie");
            } else if (navigator.userAgent.search("Chrome") >= 0) {
                $("html").addClass("chrome");
            } else if (navigator.userAgent.search("Firefox") >= 0) {
                $("html").addClass("firefox");
            } else if (navigator.userAgent.search("Safari") >= 0 && navigator.userAgent.search("Chrome") < 0) {
                $("html").addClass("safari");
            } else if (navigator.userAgent.search("Opera") >= 0) {
                $("html").addClass("opera");
            }
        });
    </script>
<?php
}

/**
 * 
 * Title Seperator
 */
add_filter('document_title_separator', 'fmt_document_title_separator');
function fmt_document_title_separator($sep)
{
    $sep = esc_html('|');
    return $sep;
}

/**
 * 
 * If the title is an empty string, replace it with '...'.
 * Otherwise, sanitize the title to allow safe HTML output
 */
add_filter('the_title', 'fmt_title');
function fmt_title($title)
{
    if ($title == '') {
        return esc_html('...');
    } else {
        return wp_kses_post($title);
    }
}



/**
 * 
 * Add "Skip to the content" hidden link
 */
add_action('wp_body_open', 'fmt_skip_link', 5);
function fmt_skip_link()
{
    echo '<a href="#content" class="skip-link screen-reader-text">' . esc_html__('Skip to the content', 'forum-travel') . '</a>';
?>
    <!-- Preloader -->
    <div id="preloader">
        <div id="status"></div>
    </div>
    <!-- Preloader Ends -->
<?php
}

/**
 * 
 * Disable the threshold for "big images" introduced in WordPress 5.3+
 * By default, WordPress generates a "scaled" version of images larger than 2560px on upload.
 * This filter disables that behavior, so images are not automatically scaled down.
 */
add_filter('big_image_size_threshold', '__return_false');


// Modify the list of intermediate image sizes that WordPress generates when uploading an image.
add_filter('intermediate_image_sizes_advanced', 'fmt_image_insert_override');

/**
 * Removes specific intermediate image sizes from being generated on image upload.
 * 
 * @param array $sizes Array of intermediate image sizes and their dimensions.
 * @return array Modified array of image sizes with some sizes removed.
 */
function fmt_image_insert_override($sizes)
{
    // Remove 'medium_large' image size (typically 768px width)
    unset($sizes['medium_large']);

    // Remove '1536x1536' image size (introduced for high-res images in WP 5.3+)
    unset($sizes['1536x1536']);

    // Remove '2048x2048' image size (introduced for high-res images in WP 5.3+)
    unset($sizes['2048x2048']);

    // Return the modified array of sizes, so WordPress won't generate these sizes on upload
    return $sizes;
}


/**
 * 
 * Include all custom theme specific cuntions
 */

// CPT
require_once get_template_directory() . '/includes/packages-post-type.php';


// Enqueue assets
require_once __DIR__ . '/includes/enqueue.php';


add_filter('use_block_editor_for_post', '__return_false', 10);
add_action('admin_init', 'disable_editor_for_homepage');
function disable_editor_for_homepage()
{
    $front_page_id = get_option('page_on_front'); // Get the ID of the static front page
    if (isset($_GET['post']) && $_GET['post'] == $front_page_id) {
        remove_post_type_support('page', 'editor'); // Remove editor support for the page post type
    }
}
/**
 * Remove Discussion, Comments, and Author meta boxes from all post types edit screens.
 */
add_action('admin_menu', function () {
    foreach (get_post_types() as $post_type) {
        // Remove "Discussion" meta box
        remove_meta_box('commentstatusdiv', $post_type, 'normal');

        // Remove "Comments" meta box
        remove_meta_box('commentsdiv', $post_type, 'normal');

        // Remove "Author" meta box
        remove_meta_box('authordiv', $post_type, 'normal');
    }
}, 999);


// Initialize Universal Metabox System
if (is_admin()) {
    require_once get_template_directory() . '/admin/universal-metabox-handler.php';
    // new Universal_MetaBox_Handler();
}

class Custom_Walker_Nav_Menu extends Walker_Nav_Menu
{

    // Start Level - Wrapper for sub-menus
    function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
    }

    // End Level
    function end_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    // Start Element
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        // Check if item has children
        $has_children = in_array('menu-item-has-children', $classes);

        if ($has_children && $depth === 0) {
            $classes[] = 'submenu';
            $classes[] = 'dropdown';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names . '>';

        $attributes = ! empty($item->attr_title) ? ' title="'  . esc_attr($item->attr_title) . '"' : '';
        $attributes .= ! empty($item->target)     ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= ! empty($item->xfn)        ? ' rel="'    . esc_attr($item->xfn) . '"' : '';
        $attributes .= ! empty($item->url)        ? ' href="'   . esc_attr($item->url) . '"' : '';

        // Add dropdown classes and attributes for parent items
        if ($has_children && $depth === 0) {
            $attributes .= ' class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"';
        }

        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . '>';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . apply_filters('the_title', $item->title, $item->ID) . (isset($args->link_after) ? $args->link_after : '');

        // Add dropdown arrow for parent items
        if ($has_children && $depth === 0) {
            $item_output .= ' <i class="fas fa-caret-down ms-1" aria-hidden="true"></i>';
        }

        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    // End Element
    function end_el(&$output, $item, $depth = 0, $args = null)
    {
        $output .= "</li>\n";
    }
}

// Include testimonials functionality
require_once get_template_directory() . '/includes/reviews-post-type.php';

function enqueue_faq_page_scripts()
{
    // Check if we're on the FAQ page specifically
    if (is_page('faq') || is_page_template('page-faq.php')) {
        wp_enqueue_script(
            'faq-page-script',
            get_template_directory_uri() . '/assets/js/custom-accordian.js',
            array('jquery'),
            '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_faq_page_scripts');




/**
 * COMPLETE FESTIVAL REGISTRATION URL ROUTING
 * Handles both listing page and individual packages
 */

// 1. Custom rewrite rules
function festival_custom_rewrite_rules()
{
    // Individual package: /festival-registration/{slug}/
    add_rewrite_rule(
        '^festival-registration/([^/]+)/?$',
        'index.php?post_type=packages&name=$matches[1]',
        'top'
    );
}
add_action('init', 'festival_custom_rewrite_rules');

// 2. Modify package permalinks
function festival_custom_package_permalink($permalink, $post)
{
    if ($post->post_type === 'packages') {
        return home_url('/festival-registration/' . $post->post_name . '/');
    }
    return $permalink;
}
add_filter('post_type_link', 'festival_custom_package_permalink', 10, 2);

// 3. Template loading for individual packages
function festival_custom_template($template)
{
    if (is_singular('packages')) {
        $custom_template = locate_template('single-packages.php');
        if ($custom_template) {
            return $custom_template;
        }
    }
    return $template;
}
add_filter('template_include', 'festival_custom_template', 99);

// 4. Enqueue jQuery on festival pages
function festival_enqueue_jquery()
{
    if (is_singular('packages') || is_page_template('page-festival-registration.php')) {
        wp_enqueue_script('jquery');
    }
}
add_action('wp_enqueue_scripts', 'festival_enqueue_jquery');

// 5. Fix admin preview links
function festival_fix_preview_link($preview_link, $post)
{
    if ($post->post_type === 'packages') {
        $preview_link = home_url('/festival-registration/' . $post->post_name . '/');
    }
    return $preview_link;
}
add_filter('preview_post_link', 'festival_fix_preview_link', 10, 2);
