<?php

/**
 * About Page Schema - NO DEFAULTS VERSION
 * File: /admin/schemas/about-schema.php
 * Auto-discovered by Universal_MetaBox_Handler
 */

if (!class_exists('About_Schema')) {
    class About_Schema
    {
        public function get_schema()
        {
            return array(

                // Breadcrumb Section
                'breadcrumb_section' => array(
                    'title' => 'Breadcrumb Section',
                    'fields' => array(
                        'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                        'page_title' => array('type' => 'text', 'label' => 'Page Title', 'default' => 'About Us')
                    )
                ),

                // About Introduction Section
                'about_intro_section' => array(
                    'title' => 'About Introduction Section',
                    'fields' => array(
                        'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'About'),
                        'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Conference Organisation'),
                        'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'Conference, Seminars &'),
                        'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Events'),
                        'description' => array('type' => 'textarea', 'label' => 'Description'),
                        'cta_text' => array('type' => 'text', 'label' => 'Button Text', 'default' => 'Discover Now'),
                        'cta_url' => array('type' => 'url', 'label' => 'Button URL'),
                        'background_image' => array('type' => 'image', 'label' => 'About Images Background Image'),
                        'images' => array(
                            'type' => 'repeater',
                            'label' => 'About Images',
                            'max' => 3,
                            'fields' => array(
                                'image' => array('type' => 'image', 'label' => 'Image')
                            )
                        )
                    )
                ),

                // Team Section - Updated text
                'team_section' => array(
                    'title' => 'Team Section',
                    'fields' => array(
                        'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                        'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Team'),
                        'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Our Team'),
                        'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'Meet our Experienced'),
                        'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Team'),
                        'team' => array(
                            'type' => 'repeater',
                            'label' => 'Team Members',
                            'max' => 10,
                            'fields' => array(
                                'image' => array('type' => 'image', 'label' => 'Member Image'),
                                'name' => array('type' => 'text', 'label' => 'Member Name'),
                                'designation' => array('type' => 'text', 'label' => 'Designation/Position'),
                                'facebook_url' => array('type' => 'url', 'label' => 'Facebook URL'),
                                'twitter_url' => array('type' => 'url', 'label' => 'Twitter URL'),
                                'instagram_url' => array('type' => 'url', 'label' => 'Instagram URL')
                            )
                        )
                    )
                ),

                // Testimonials Display Section
                'testimonials_display_section' => array(
                    'title' => 'Testimonials Display Settings',
                    'fields' => array(
                        'background_title' => array('type' => 'text', 'label' => 'Background Title', 'default' => 'Testimonials'),
                        'heading' => array('type' => 'text', 'label' => 'Heading', 'default' => 'Our Testimonials'),
                        'sub_heading' => array('type' => 'text', 'label' => 'Sub Heading', 'default' => 'What Peoples Says About'),
                        'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Forum Music Festivals'),
                        'right_image' => array('type' => 'image', 'label' => 'Right Side Background Image'),
                    )
                )
            );
        }
    }
}
