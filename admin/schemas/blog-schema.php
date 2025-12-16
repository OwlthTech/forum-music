<?php
class Blog_Schema
{
    public function get_schema()
    {
        return array(
            'hero_section' => array(
                'title' => 'Blog Hero Section',
                'fields' => array(
                    'background_image' => array('type' => 'image', 'label' => 'Hero Background Image'),
                    'page_title' => array('type' => 'text', 'label' => 'Page Title', 'default' => 'Our Blogs'),
                )
            ),
            'layout_settings' => array(
                'title' => 'Blog Grid Layout Settings',
                'fields' => array(
                    'show_sidebar' => array('type' => 'checkbox', 'label' => 'Show Sidebar', 'default' => true),
                    'sidebar_position' => array('type' => 'select', 'label' => 'Sidebar Position', 'default' => 'right', 'options' => array(
                        'right' => 'Right Sidebar',
                        'left' => 'Left Sidebar'
                    )),
                    'posts_per_page' => array('type' => 'number', 'label' => 'Posts Per Page', 'default' => 6),
                    'grid_columns' => array('type' => 'select', 'label' => 'Grid Columns', 'default' => '2', 'options' => array(
                        '1' => '1 Column (Full Width)',
                        '2' => '2 Columns (Default)',
                        '3' => '3 Columns (Compact)'
                    )),
                    'show_post_meta' => array('type' => 'checkbox', 'label' => 'Show Post Meta (Date, Comments)', 'default' => true),
                    'show_category_tags' => array('type' => 'checkbox', 'label' => 'Show Category Tags on Posts', 'default' => true),
                    'read_more_text' => array('type' => 'text', 'label' => 'Read More Text', 'default' => 'Continue Reading')
                )
            ),
            'search_widget' => array(
                'title' => 'Search Widget Settings',
                'fields' => array(
                    'show_search_widget' => array('type' => 'checkbox', 'label' => 'Show Search Widget in Sidebar', 'default' => true),
                    'search_placeholder' => array('type' => 'text', 'label' => 'Search Placeholder Text', 'default' => 'Search your keyword here..')
                )
            ),
            'author_widget' => array(
                'title' => 'Author Profile Widget Settings',
                'fields' => array(
                    'show_author_widget' => array('type' => 'checkbox', 'label' => 'Show Author Profile Widget', 'default' => true),
                    'author_name' => array('type' => 'text', 'label' => 'Author Name', 'default' => 'Jenny Loral'),
                    'author_image' => array('type' => 'image', 'label' => 'Author Profile Image'),
                    'author_greeting' => array('type' => 'text', 'label' => 'Author Greeting', 'default' => 'Hi, Jenny Loral'),
                    'author_bio' => array('type' => 'textarea', 'label' => 'Author Bio', 'default' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor dolore magna aliqua.')
                )
            ),
            'categories_widget' => array(
                'title' => 'Categories Widget Settings',
                'fields' => array(
                    'show_categories_widget' => array('type' => 'checkbox', 'label' => 'Show Categories Widget', 'default' => true),
                    'categories_title' => array('type' => 'text', 'label' => 'Categories Widget Title', 'default' => 'All Categories'),
                    'show_post_counts' => array('type' => 'checkbox', 'label' => 'Show Post Counts in Categories', 'default' => true)
                )
            ),
            'recent_posts_widget' => array(
                'title' => 'Recent Posts Widget Settings',
                'fields' => array(
                    'show_recent_posts' => array('type' => 'checkbox', 'label' => 'Show Recent Posts Widget', 'default' => true),
                    'recent_posts_title' => array('type' => 'text', 'label' => 'Recent Posts Widget Title', 'default' => 'Recent Posts'),
                    'recent_posts_count' => array('type' => 'number', 'label' => 'Number of Recent Posts', 'default' => 4)
                )
            ),
            'social_widget' => array(
                'title' => 'Social Media Widget Settings',
                'fields' => array(
                    'show_social_widget' => array('type' => 'checkbox', 'label' => 'Show Social Media Widget', 'default' => true),
                    'social_title' => array('type' => 'text', 'label' => 'Social Widget Title', 'default' => 'Social Media'),
                    'facebook_url' => array('type' => 'url', 'label' => 'Facebook URL', 'default' => ''),
                    'twitter_url' => array('type' => 'url', 'label' => 'Twitter URL', 'default' => ''),
                    'instagram_url' => array('type' => 'url', 'label' => 'Instagram URL', 'default' => ''),
                    'linkedin_url' => array('type' => 'url', 'label' => 'LinkedIn URL', 'default' => '')
                )
            )
        );
    }
}
