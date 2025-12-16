<?php

/**
 * Single Blog Post Schema
 * File: /admin/schemas/single-blog-schema.php
 * Auto-discovered by Universal_MetaBox_Handler
 */

if (!class_exists('SingleBlog_Schema')) {
    class SingleBlog_Schema
    {
        public function get_schema()
        {
            return array(
                // Blog Display Settings Section
                'blog_display_section' => array(
                    'title' => 'Blog Display Settings',
                    'fields' => array(
                        'hero_background_image' => array(
                            'type' => 'image',
                            'label' => 'Hero Background Image',
                            'description' => 'Custom background image for the blog post header (overrides featured image)'
                        ),
                        'custom_excerpt' => array(
                            'type' => 'textarea',
                            'label' => 'Custom Excerpt',
                            'description' => 'Custom excerpt for this blog post (overrides auto-generated excerpt)',
                            'rows' => 3
                        ),
                        'show_author_box' => array(
                            'type' => 'checkbox',
                            'label' => 'Show Author Box',
                            'description' => 'Display author information box at the bottom of the post'
                        )
                    )
                )
            );
        }
    }
}
