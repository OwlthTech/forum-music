<?php

/**
 * Reviews Custom Post Type Schema
 * File: /admin/schemas/reviews-schema.php
 * Auto-discovered by Universal_MetaBox_Handler
 */

if (!class_exists('Reviews_Schema')) {
    class Reviews_Schema
    {
        public function get_schema()
        {
            return array(
                // Customer Reviews Section
                'customer_reviews_section' => array(
                    'title' => 'Customer Reviews',
                    'fields' => array(
                        'reviews' => array(
                            'type' => 'repeater',
                            'label' => 'Customer Reviews',
                            'description' => 'Add customer testimonials and reviews',
                            'max' => 50,
                            'fields' => array(
                                'name' => array(
                                    'type' => 'text',
                                    'label' => 'Reviewer Name',
                                    'placeholder' => 'Enter reviewer name'
                                ),
                                'position' => array(
                                    'type' => 'text',
                                    'label' => 'Position/Title',
                                    'placeholder' => 'Enter position or title'
                                ),
                                'review_text' => array(
                                    'type' => 'textarea',
                                    'label' => 'Review Text',
                                    'rows' => 4,
                                    'placeholder' => 'Enter the review text'
                                )
                            )
                        )
                    )
                )
            );
        }
    }
}
