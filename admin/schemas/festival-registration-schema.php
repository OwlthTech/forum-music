<?php

/**
 * Archive Schema Definition
 * Schema for archive pages including festivals archive
 */

class FestivalRegistration_Schema
{

    public function get_schema()
    {
        return array(
            // Breadcrumb Section
            'breadcrumb_section' => array(
                'title' => 'Breadcrumb Section',
                'fields' => array(
                    'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                    // 'site_name' => array('type' => 'text', 'label' => 'Site Name', 'default' => 'Forum Music Festivals'),
                    'page_title' => array('type' => 'text', 'label' => 'Page Title', 'default' => 'Festival Registration')
                )
            ),

            // Festivals Listing Section
            'festivals_listing_section' => array(
                'title' => 'Festivals Listing Section',
                'fields' => array(
                    'section_title' => array('type' => 'text', 'label' => 'Section Title', 'default' => 'Festivals'),
                    'theme_text' => array('type' => 'text', 'label' => 'Theme Text', 'default' => 'Event Package Organisation'),
                    'animated_text_before' => array('type' => 'text', 'label' => 'Animated Text Before', 'default' => 'List Of Available Festivals That Are '),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'Available'),
                    'festivals_per_page' => array('type' => 'number', 'label' => 'Festivals Per Page', 'default' => 10),
                    'package_button_text' => array('type' => 'text', 'label' => 'Package Button Text', 'default' => 'Choose Package')
                )
            ),


        );
    }
}
