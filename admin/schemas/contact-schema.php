<?php

if (!defined('ABSPATH')) {
    exit;
}

class Contact_Schema
{
    public function get_schema()
    {
        return array(
            'breadcrumb_section' => array(
                'title' => 'Breadcrumb Section',
                'fields' => array(
                    'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                    'page_title' => array('type' => 'text', 'label' => 'Page Title', 'default' => 'Contact us'),
                    // 'subtitle' => array('type' => 'text', 'label' => 'Subtitle', 'default' => 'Forum Music Festivals'),
                ),
            ),
            'contact_hero_section' => array(
                'title' => 'Contact Hero Section',
                'fields' => array(
                    'background_image' => array('type' => 'image', 'label' => 'Background Image'),
                    'main_title' => array('type' => 'text', 'label' => 'Main Title', 'default' => 'Contact'),
                    'sub_title' => array('type' => 'text', 'label' => 'Sub Title', 'default' => 'Touch With Us'),
                    'animated_text_prefix' => array('type' => 'text', 'label' => 'Animated Text Prefix', 'default' => 'How Can We '),
                    'animated_text' => array('type' => 'text', 'label' => 'Animated Text', 'default' => 'help?'),
                ),
            ),
            'contact_info_section' => array(
                'title' => 'Contact Info Section',
                'fields' => array(
                    'contact_items' => array(
                        'type' => 'repeater',
                        'label' => 'Contact Info Items',
                        'max' => 3,
                        'fields' => array(
                            'icon' => array('type' => 'text', 'label' => 'Font Awesome Icon Class', 'default' => 'fa fa-map-marker'),
                            'title' => array('type' => 'text', 'label' => 'Title'),
                            'content' => array('type' => 'textarea', 'label' => 'Content'),
                            // 'additional_content' => array('type' => 'textarea', 'label' => 'Additional Content (Optional)'),
                        ),
                    ),
                ),
            ),
            'contact_form_section' => array(
                'title' => 'Contact Form Section',
                'fields' => array(
                    'form_title' => array('type' => 'text', 'label' => 'Form Title', 'default' => 'Send Message'),
                    'first_name_placeholder' => array('type' => 'text', 'label' => 'First Name Placeholder', 'default' => 'First Name'),
                    'email_placeholder' => array('type' => 'text', 'label' => 'Email Placeholder', 'default' => 'Email'),
                    'phone_placeholder' => array('type' => 'text', 'label' => 'Phone Placeholder', 'default' => 'Phone'),
                    'subject_placeholder' => array('type' => 'text', 'label' => 'Subject Placeholder', 'default' => 'Subject'),
                    'message_placeholder' => array('type' => 'textarea', 'label' => 'Message Placeholder', 'default' => 'Enter a message'),
                    'submit_text' => array('type' => 'text', 'label' => 'Submit Button Text', 'default' => 'Send Message'),
                    'form_action' => array('type' => 'url', 'label' => 'Form Action URL', 'default' => ''),
                ),
            ),
            'map_section' => array(
                'title' => 'Map Section',
                'fields' => array(
                    'map_embed_url' => array('type' => 'textarea', 'label' => 'Google Maps Embed URL', 'default' => 'https://maps.google.com/maps?width=100%25&height=600&hl=en&q=+(mangal%20bazar)&t=&z=14&ie=UTF8&iwloc=B&output=embed'),
                    'map_height' => array('type' => 'number', 'label' => 'Map Height (px)', 'default' => 500),
                ),
            ),
        );
    }
}
