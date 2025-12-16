<?php

if (!defined('ABSPATH')) {
    exit;
}

class Testimonials_Schema
{
    public function get_schema()
    {
        return array(
            'breadcrumb_section' => array(
                'title' => 'Breadcrumb Section',
                'fields' => array(
                    'background_image' => array(
                        'type' => 'image',
                        'label' => 'Background Image'
                    ),
                    'page_title' => array(
                        'type' => 'text',
                        'label' => 'Page Title',
                        'default' => 'Testimonials'
                    )
                )
            ),

            'testimonials_hero_section' => array(
                'title' => 'Testimonials Hero Section',
                'fields' => array(
                    'main_title' => array(
                        'type' => 'text',
                        'label' => 'Main Title',
                        'default' => 'Testimonials'
                    ),
                    'theme_title' => array(
                        'type' => 'text',
                        'label' => 'Theme Title',
                        'default' => 'Our Testimonials'
                    ),
                    'animated_text_prefix' => array(
                        'type' => 'text',
                        'label' => 'Animated Text Prefix',
                        'default' => "What People's Says About"
                    ),
                    'animated_word' => array(
                        'type' => 'text',
                        'label' => 'Animated Word',
                        'default' => 'FMF'
                    ),
                    'button_text' => array(
                        'type' => 'text',
                        'label' => ' Button Text',
                        'default' => 'Load More'
                    )
                )
            ),
        );
    }
}
