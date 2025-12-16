<?php

/**
 * FAQ Page Schema with TinyMCE Editor Support
 */

class Faq_Schema
{
    public static function getInstance()
    {
        return new self();
    }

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
                        'default' => 'FAQ'
                    )
                )
            ),
            'general_faq_section' => array(
                'title' => 'General FAQ Section',
                'fields' => array(
                    'section_title' => array(
                        'type' => 'text',
                        'label' => 'Section Title',
                        'default' => 'Faq'
                    ),
                    'section_subtitle' => array(
                        'type' => 'text',
                        'label' => 'Section Subtitle',
                        'default' => 'General FAQs'
                    ),
                    'animated_text_prefix' => array(
                        'type' => 'text',
                        'label' => 'Animated Text Prefix',
                        'default' => 'Frequently Asked '
                    ),
                    'animated_text' => array(
                        'type' => 'text',
                        'label' => 'Animated Text',
                        'default' => 'Questions'
                    ),
                    'faq_items' => array(
                        'type' => 'repeater',
                        'label' => 'General FAQ Items',
                        'max' => 20,
                        'fields' => array(
                            'question' => array(
                                'type' => 'text',
                                'label' => 'Question'
                            ),
                            'answer' => array(
                                'type' => 'tinymce',
                                'label' => 'Answer',
                                'settings' => array(
                                    'media_buttons' => false,
                                    'teeny' => false,
                                    'textarea_rows' => 8,
                                    'quicktags' => true,
                                    'tinymce' => array(
                                        'toolbar1' => 'bold,italic,underline,link,unlink,bullist,numlist,blockquote',
                                        'toolbar2' => ''
                                    )
                                )
                            )
                        )
                    )
                )
            )
        );
    }
}
