<?php

/**
 * Reviews Custom Post Type - Dashboard shows as "Testimonials"
 * Metaboxes now handled by Universal_MetaBox_Handler
 */

if (!class_exists('ReviewsPostType')) {
    class ReviewsPostType
    {
        public function __construct()
        {
            add_action('init', array($this, 'register_post_type'));
            // Removed manual metabox handling - now handled by Universal_MetaBox_Handler
        }

        /**
         * Register Reviews CPT with Testimonials Labels
         */
        public function register_post_type()
        {
            $args = array(
                'labels' => array(
                    'name' => __('Testimonials'),
                    'singular_name' => __('Testimonial'),
                    'add_new' => __('Add New Testimonial Group'),
                    'add_new_item' => __('Add New Testimonial Group'),
                    'edit_item' => __('Edit Testimonial Group'),
                    'new_item' => __('New Testimonial Group'),
                    'view_item' => __('View Testimonial Group'),
                    'search_items' => __('Search Testimonial Groups'),
                    'not_found' => __('No testimonial groups found'),
                    'not_found_in_trash' => __('No testimonial groups found in Trash'),
                    'all_items' => __('All Testimonial Groups'),
                ),
                'public' => true,
                'has_archive' => false,
                'publicly_queryable' => false,
                'show_ui' => true,
                'show_in_menu' => true,
                'menu_icon' => 'dashicons-format-quote',
                'supports' => array('title', 'editor', 'page-attributes'),
                'rewrite' => false,
                'capability_type' => 'post',
                'hierarchical' => false,
            );

            // Register as 'reviews' post type but with 'Testimonials' labels
            register_post_type('reviews', $args);
        }

        /**
         * Get all reviews from all review posts using universal handler structure
         */
        public static function get_all_reviews()
        {
            $reviews = array();

            $review_posts = get_posts(array(
                'post_type' => 'reviews', // Post type is 'reviews'
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'orderby' => 'menu_order',
                'order' => 'ASC'
            ));

            foreach ($review_posts as $post) {
                // Try new universal handler structure first
                $new_reviews = get_post_meta($post->ID, '_reviews_customer_reviews_section', true);

                if (!empty($new_reviews['reviews']) && is_array($new_reviews['reviews'])) {
                    $processed_reviews = self::process_reviews($new_reviews['reviews']);
                    $reviews = array_merge($reviews, $processed_reviews);
                } else {
                    // Fallback to old structure for backward compatibility
                    $old_reviews = get_post_meta($post->ID, '_testimonials_reviews', true);
                    if (is_array($old_reviews) && !empty($old_reviews)) {
                        $reviews = array_merge($reviews, $old_reviews);
                    }
                }
            }

            return $reviews;
        }

        /**
         * Process reviews from universal handler repeater structure
         */
        private static function process_reviews($reviews_data)
        {
            $processed_reviews = array();

            foreach ($reviews_data as $review) {
                // Only include reviews that have at least a name or review text
                if (!empty($review['name']) || !empty($review['review_text'])) {
                    $processed_reviews[] = array(
                        'name' => sanitize_text_field($review['name'] ?? ''),
                        'position' => sanitize_text_field($review['position'] ?? ''),
                        'review_text' => sanitize_textarea_field($review['review_text'] ?? '')
                        // Note: No image field as requested
                    );
                }
            }

            return $processed_reviews;
        }

        /**
         * Get reviews for a specific review post
         */
        public static function get_testimonial_reviews($post_id)
        {
            // Try new universal handler structure first
            $new_reviews = get_post_meta($post_id, '_reviews_customer_reviews_section', true);

            if (!empty($new_reviews['reviews']) && is_array($new_reviews['reviews'])) {
                return self::process_reviews($new_reviews['reviews']);
            }

            // Fallback to old structure
            $old_reviews = get_post_meta($post_id, '_testimonials_reviews', true);
            return is_array($old_reviews) ? $old_reviews : array();
        }

        /**
         * Get formatted reviews for display (helper method)
         */
        public static function get_formatted_reviews($limit = -1)
        {
            $all_reviews = self::get_all_reviews();

            if ($limit > 0) {
                $all_reviews = array_slice($all_reviews, 0, $limit);
            }

            $formatted_reviews = array();
            foreach ($all_reviews as $review) {
                if (!empty($review['name']) || !empty($review['review_text'])) {
                    $formatted_reviews[] = array(
                        'name' => esc_html($review['name'] ?? ''),
                        'position' => esc_html($review['position'] ?? ''),
                        'review_text' => esc_html($review['review_text'] ?? ''),
                        'display_name' => !empty($review['name']) ? $review['name'] : 'Anonymous',
                        'has_position' => !empty($review['position'])
                    );
                }
            }

            return $formatted_reviews;
        }
    }

    new ReviewsPostType();
}
