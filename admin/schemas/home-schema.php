<?php

/**
 * Homepage Schema Configuration
 */

if (!defined('ABSPATH')) {
    exit;
}

class Home_Schema
{
    public function get_schema()
    {
        return array(
            'hero' => array(
                'title' => 'Hero Section',
                'fields' => array(
                    'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                    'heading_text' => array('type' => 'text', 'label' => 'Heading Text', 'default' => "Enriching Students' Lives through"),
                    'animated_heading' => array('type' => 'text', 'label' => 'Animated Heading', 'default' => 'Performance')
                )
            ),
            'about' => array(
                'title' => 'About Section',
                'fields' => array(
                    'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Festival'),
                    'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Festival'),
                    'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'One-day or Overnight'),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Performances'),
                    'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                    'description' => array('type' => 'textarea', 'label' => 'Description', 'default' => 'One-day or Overnight festival performances in Anaheim, Los Angeles, San Diego, and San Francisco.'),
                    'cta_text' => array('type' => 'text', 'label' => 'CTA Text', 'default' => 'Explore'),
                    'cta_url' => array('type' => 'url', 'label' => 'CTA URL', 'default' => ''),
                    'images' => array(
                        'type' => 'repeater',
                        'label' => 'Images',
                        'max' => 3,
                        'fields' => array(
                            'image' => array('type' => 'image', 'label' => 'Image')
                        )
                    )
                )
            ),
            'event' => array(
                'title' => 'Event Section',
                'fields' => array(
                    'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Selection'),
                    'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Begin'),
                    'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => "Let's Get"),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Started'),
                    'steps' => array(
                        'type' => 'repeater',
                        'label' => 'Steps',
                        'max' => 3,
                        'fields' => array(
                            'icon' => array('type' => 'image', 'label' => 'Step Icon'),
                            'heading' => array('type' => 'text', 'label' => 'Step Heading'),
                            'description' => array('type' => 'textarea', 'label' => 'Step Description'),
                            'cta_text' => array('type' => 'text', 'label' => 'Button Text'),
                            'cta_url' => array('type' => 'url', 'label' => 'Button URL'),
                            'bg_class' => array('type' => 'text', 'label' => 'Background CSS Class', 'default' => 'bg-theme')
                        )
                    )
                )
            ),
            'festival' => array(
                'title' => 'Festival Dates Section',
                'fields' => array(
                    'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Dates & Pricing'),
                    'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Festivals'),
                    'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'Festival Dates and'),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Pricing'),
                    'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                    'cta_text' => array('type' => 'text', 'label' => 'CTA Text', 'default' => 'View All'),
                    'cta_url' => array('type' => 'url', 'label' => 'CTA URL', 'default' => ''),
                    'festival_items' => array(
                        'type' => 'repeater',
                        'label' => 'Festivals',
                        'max' => 6,
                        'fields' => array(
                            'image' => array('type' => 'image', 'label' => 'Festival Image'),
                            'title' => array('type' => 'text', 'label' => 'Festival Name'),
                            'description' => array('type' => 'text', 'label' => 'Event Description'),
                            'facebook_url' => array('type' => 'url', 'label' => 'Facebook URL'),
                            'twitter_url' => array('type' => 'url', 'label' => 'Twitter URL'),
                            'instagram_url' => array('type' => 'url', 'label' => 'Instagram URL')
                        )
                    )
                )
            ),
            'testimonials' => array(
                'title' => 'Testimonials Display Settings',
                'fields' => array(
                    'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Testimonials'),
                    'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Our Testimonials'),
                    'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'What People Say About'),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'FMF'),
                    'right_image' => array('type' => 'image', 'label' => 'Right Side Image')
                )
            ),
            // 'affiliates' => array(
            //     'title' => 'Affiliates Section',
            //     'fields' => array(
            //         'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Affiliates'),
            //         'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Our Affiliates'),
            //         'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'Our Affiliates & '),
            //         'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Partners'),
            //         'background_image' => array('type' => 'image', 'label' => 'Background Image'),
            //         'affiliates' => array(
            //             'type' => 'repeater',
            //             'label' => 'Affiliates',
            //             'max' => 8,
            //             'fields' => array(
            //                 'logo' => array('type' => 'image', 'label' => 'Affiliate Logo'),
            //                 'company_name' => array('type' => 'text', 'label' => 'Company Name')
            //             )
            //         )
            //     )
            // ),
            'articles' => array(
                'title' => 'Stay in Tune Section',
                'fields' => array(
                    'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Updates'),
                    'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Updates'),
                    'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'Stay in '),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Tune'),
                    'number_of_posts' => array('type' => 'number', 'label' => 'Number of Posts to Display', 'default' => 3),
                    'post_category' => array('type' => 'select_category', 'label' => 'Display Posts from Category', 'default' => 'all')
                )
            )
        );
    }
}
