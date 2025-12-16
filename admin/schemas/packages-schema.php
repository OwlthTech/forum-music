<?php

/**
 * Packages Custom Post Type Schema
 * File: /admin/schemas/packages-schema.php
 * Auto-discovered by Universal_MetaBox_Handler
 */

if (!class_exists('Packages_Schema')) {
    class Packages_Schema
    {
        public function get_schema()
        {
            return array(

                // Package Settings Section
                'package_settings_section' => array(
                    'title' => 'Package Display Settings',
                    'fields' => array(
                        'button_text' => array(
                            'type' => 'text',
                            'label' => 'Register Button Text',
                            'description' => 'Text for the call-to-action button',
                            'placeholder' => 'Book This Festival Package',
                            'default' => 'Register for 2026 Dates!'
                        ),
                        'hero_background_image' => array(
                            'type' => 'image',
                            'label' => 'Hero Background Image',
                            'description' => 'Background image for CTA section and sidebar'
                        ),
                        'cta_background_image' => array(
                            'type' => 'image',
                            'label' => 'CTA Background Image',
                            'description' => 'Background image for CTA section and sidebar'
                        )
                    )
                )
            );
        }
    }
}
