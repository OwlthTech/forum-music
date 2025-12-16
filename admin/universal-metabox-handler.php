<?php

/**
 * Universal Metabox Handler - Complete Universal Solution
 * 
 * Features:
 * - Auto-detects schema files from directory
 * - Works with all post types (pages, posts, custom post types)
 * - Dynamic schema mapping without hardcoding
 * - Supports single post templates and custom post type singles
 * - Reusable across any theme
 * - Fixed value persistence for checkboxes and dropdowns
 */
if (!defined('ABSPATH')) {
    exit;
}

class Universal_MetaBox_Handler
{
    private $schema;
    private $page_slug;
    private $current_section;
    private $schemas_path;
    private $schema_cache = array();

    public function __construct()
    {
        $this->schemas_path = get_template_directory() . '/admin/schemas/';

        add_action('add_meta_boxes', array($this, 'add_metaboxes'));
        add_action('save_post', array($this, 'save_sections'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * Auto-discover and load schemas from directory
     */
    private function get_available_schemas()
    {
        if (!empty($this->schema_cache)) {
            return $this->schema_cache;
        }

        $schemas = array();

        if (!is_dir($this->schemas_path)) {
            return $schemas;
        }

        $files = glob($this->schemas_path . '*-schema.php');

        foreach ($files as $file) {
            $filename = basename($file, '.php');
            $schema_key = str_replace('-schema', '', $filename);

            // Convert filename to class name (e.g., 'single-blog-schema' -> 'SingleBlog_Schema')
            $class_parts = explode('-', $schema_key);
            $class_name = '';
            foreach ($class_parts as $part) {
                $class_name .= ucfirst($part);
            }
            $class_name .= '_Schema';

            $schemas[$schema_key] = array(
                'file' => $file,
                'class' => $class_name
            );
        }

        $this->schema_cache = $schemas;
        return $schemas;
    }

    /**
     * Load schema for current page/post
     */
    private function load_page_schema($schema_key)
    {
        $available_schemas = $this->get_available_schemas();

        if (!isset($available_schemas[$schema_key])) {
            return false;
        }

        $schema_info = $available_schemas[$schema_key];

        if (file_exists($schema_info['file'])) {
            require_once $schema_info['file'];

            if (class_exists($schema_info['class'])) {
                $schema_instance = new $schema_info['class']();

                // Support both getInstance() and direct instantiation
                if (method_exists($schema_instance, 'getInstance')) {
                    $schema_instance = $schema_instance->getInstance();
                }

                return $schema_instance->get_schema();
            }
        }

        return false;
    }

    /**
     * Determine schema key based on post type and context
     */
    private function get_schema_key($post)
    {
        $schema_key = '';

        switch ($post->post_type) {
            case 'page':
                $front_page_id = get_option('page_on_front');
                if ($post->ID == $front_page_id) {
                    $schema_key = 'home';
                } else {
                    $schema_key = $post->post_name;
                }
                break;

            case 'post':
                $schema_key = 'single-blog';
                break;

            default:
                // For custom post types, try multiple patterns:
                // 1. single-{post_type} (e.g., single-destination)
                // 2. {post_type} (e.g., destination)
                $possible_keys = array(
                    'single-' . $post->post_type,
                    $post->post_type
                );

                $available_schemas = $this->get_available_schemas();

                foreach ($possible_keys as $key) {
                    if (isset($available_schemas[$key])) {
                        $schema_key = $key;
                        break;
                    }
                }
                break;
        }

        return $schema_key;
    }

    /**
     * Add metaboxes - Universal version
     */
    public function add_metaboxes()
    {
        global $post;

        if (!$post) return;

        $schema_key = $this->get_schema_key($post);

        if (empty($schema_key)) return;

        $this->page_slug = $schema_key;
        $this->schema = $this->load_page_schema($schema_key);

        if ($this->schema && is_array($this->schema)) {
            foreach ($this->schema as $section_key => $section_data) {
                add_meta_box(
                    $this->page_slug . '_' . $section_key,
                    $section_data['title'],
                    array($this, 'render_section_metabox'),
                    $post->post_type, // Dynamic post type
                    'normal',
                    'high',
                    array('section' => $section_key)
                );
            }
        }
    }

    /**
     * UPGRADED: Render metabox with proper value persistence
     */
    public function render_section_metabox($post, $metabox)
    {
        $section_key = $metabox['args']['section'];
        $this->current_section = $section_key;
        $section_schema = $this->schema[$section_key];

        // Get saved data
        $meta_key = '_' . $this->page_slug . '_' . $section_key;
        $section_data = get_post_meta($post->ID, $meta_key, true);

        // UPGRADE: Check if meta was ever saved before
        $meta_exists = metadata_exists('post', $post->ID, $meta_key);

        // Handle max limits for repeaters
        if (isset($section_schema['fields'])) {
            foreach ($section_schema['fields'] as $field_key => $field_config) {
                if ($field_config['type'] === 'repeater' && isset($field_config['max'])) {
                    if (isset($section_data[$field_key]) && is_array($section_data[$field_key])) {
                        $max_items = $field_config['max'];
                        if (count($section_data[$field_key]) > $max_items) {
                            $section_data[$field_key] = array_slice($section_data[$field_key], 0, $max_items);
                        }
                    }
                }
            }
        }

        if (!is_array($section_data)) $section_data = array();

        // Security nonce
        wp_nonce_field('save_' . $this->page_slug . '_section_' . $section_key, $this->page_slug . '_section_nonce_' . $section_key);

        echo '<div class="universal-metabox-wrapper">';
        echo '<table class="form-table metabox-table">';

        foreach ($section_schema['fields'] as $field_key => $field_config) {
            $field_name = '_' . $this->page_slug . '_' . $section_key . '[' . $field_key . ']';

            // UPGRADE: Enhanced field value handling with proper null/empty distinction
            if (array_key_exists($field_key, $section_data)) {
                // Field exists in saved data (could be 0, false, '', etc.) - use saved value
                $field_value = $section_data[$field_key];
            } elseif (!$meta_exists && isset($field_config['default'])) {
                // Never saved before AND has default - use default
                $field_value = $field_config['default'];
            } else {
                // Was saved before but this field wasn't included OR no default - use null
                $field_value = null;
            }

            echo '<tr>';
            echo '<th scope="row"><strong>' . esc_html($field_config['label']) . '</strong></th>';
            echo '<td>';

            if ($field_config['type'] === 'repeater') {
                $this->render_repeater_field($field_config, $field_name, $field_value);
            } else {
                $this->render_field($field_config, $field_name, $field_value);
            }

            echo '</td>';
            echo '</tr>';
        }

        echo '</table>';
        echo '</div>';
    }

    /**
     * UPGRADED: Render individual field with TinyMCE support
     */
    private function render_field($field_config, $field_name, $field_value)
    {
        // UPGRADE: Only use default value if field_value is null (never been set)
        // Don't override empty strings, 0, or false (which are valid saved values)
        if ($field_value === null && isset($field_config['default'])) {
            $field_value = $field_config['default'];
        }

        switch ($field_config['type']) {
            case 'text':
                echo '<input type="text" name="' . esc_attr($field_name) . '" value="' . esc_attr($field_value) . '" class="widefat" />';
                break;

            case 'number':
                echo '<input type="number" name="' . esc_attr($field_name) . '" value="' . esc_attr($field_value) . '" class="widefat" />';
                break;

            case 'url':
                echo '<div class="url-field-container"><input type="url" name="' . esc_attr($field_name) . '" value="' . esc_attr($field_value) . '" style="width: 100%;" /><small class="description">Leave empty for default (#) or enter a complete URL</small></div>';
                break;

            case 'textarea':
                echo '<textarea name="' . esc_attr($field_name) . '" class="widefat" rows="4">' . esc_textarea($field_value) . '</textarea>';
                break;

            // NEW: TinyMCE Editor Support
            case 'tinymce':
                $editor_id = sanitize_key(str_replace(array('[', ']'), '_', $field_name));
                $editor_settings = array(
                    'textarea_name' => $field_name,
                    'media_buttons' => false,
                    'teeny' => false,
                    'textarea_rows' => 8,
                    'quicktags' => true,
                    'tinymce' => array(
                        'toolbar1' => 'bold,italic,underline,link,unlink,bullist,numlist,blockquote',
                        'toolbar2' => ''
                    )
                );

                if (isset($field_config['settings']) && is_array($field_config['settings'])) {
                    $editor_settings = array_merge($editor_settings, $field_config['settings']);
                }

                wp_editor($field_value, $editor_id, $editor_settings);
                break;

            case 'date':
                echo '<input type="date" name="' . esc_attr($field_name) . '" value="' . esc_attr($field_value) . '" class="widefat" />';
                break;

            case 'checkbox':
                // UPGRADE: Better checkbox handling - only use default if never set
                if ($field_value === null) {
                    $field_value = isset($field_config['default']) ? $field_config['default'] : 0;
                }

                // Convert to boolean for checking
                $is_checked = ($field_value == 1 || $field_value === 'on' || $field_value === true);
                $checked = $is_checked ? 'checked="checked"' : '';

                echo '<div class="checkbox-field">';
                echo '<input type="checkbox" name="' . esc_attr($field_name) . '" value="1" id="' . esc_attr($field_name) . '" ' . $checked . '>';
                echo '<label for="' . esc_attr($field_name) . '">' . esc_html($field_config['label']) . '</label>';
                echo '</div>';
                break;

            case 'image':
                $this->render_image_field($field_name, $field_value);
                break;

            case 'select':
                echo '<select name="' . esc_attr($field_name) . '" class="widefat">';
                if (isset($field_config['options'])) {
                    foreach ($field_config['options'] as $option_value => $option_label) {
                        // UPGRADE: Handle empty strings and null values properly
                        $selected = '';
                        if ($field_value !== null) {
                            $selected = ((string)$field_value === (string)$option_value) ? 'selected="selected"' : '';
                        } elseif (isset($field_config['default']) && (string)$field_config['default'] === (string)$option_value) {
                            $selected = 'selected="selected"';
                        }
                        echo '<option value="' . esc_attr($option_value) . '" ' . $selected . '>' . esc_html($option_label) . '</option>';
                    }
                }
                echo '</select>';
                break;

            case 'select_category':
                $this->render_category_select($field_name, $field_value);
                break;

            default:
                echo '<input type="text" name="' . esc_attr($field_name) . '" value="' . esc_attr($field_value) . '" class="widefat" />';
                break;
        }
    }

    /**
     * UPGRADED: Render category select with proper value handling
     */
    private function render_category_select($field_name, $field_value)
    {
        $categories = get_categories(array('hide_empty' => false));
        echo '<select name="' . esc_attr($field_name) . '" class="widefat">';
        echo '<option value="all"' . selected($field_value, 'all', false) . '>All Categories (Latest Posts)</option>';

        foreach ($categories as $category) {
            echo '<option value="' . esc_attr($category->slug) . '"' . selected($field_value, $category->slug, false) . '>' . esc_html($category->name) . '</option>';
        }

        echo '</select>';
    }

    /**
     * Enhanced repeater with template system
     */
    private function render_repeater_field($field_config, $field_name, $field_value)
    {
        if (!is_array($field_value)) $field_value = array();

        $max = isset($field_config['max']) ? intval($field_config['max']) : false;
        $current_count = count($field_value);

        echo '<div class="repeater-container" data-field-name="' . esc_attr($field_name) . '" data-max="' . ($max ? $max : 'false') . '">';
        echo '<div class="repeater-items">';

        // If we have existing items, render them
        if (!empty($field_value)) {
            foreach ($field_value as $index => $item_data) {
                $this->render_repeater_item($field_config, $field_name, $index, $item_data, false);
            }
        }

        // Always render a hidden template item for cloning
        $this->render_repeater_item($field_config, $field_name, -1, array(), true);

        echo '</div>';

        // Add button controls
        $show_add_button = ($max === false || $current_count < $max);
        echo '<div class="repeater-controls">';
        echo '<button type="button" class="button add-repeater-item" data-section="' . esc_attr($this->current_section ?? '') . '" data-field="' . esc_attr($field_name) . '"' . ($show_add_button ? '' : ' style="display:none;"') . '>';
        echo 'Add ' . esc_html($field_config['label']) . ' Item';
        echo '</button>';

        // Show limit info if max is set
        if ($max !== false) {
            echo '<span class="repeater-limit-info">(' . $current_count . '/' . $max . ' items)</span>';
        }

        echo '</div>';
        echo '</div>';
    }

    /**
     * UPGRADED: Render individual repeater item with TinyMCE support
     */
    private function render_repeater_item($field_config, $field_name, $index, $item_data, $is_template = false)
    {
        $template_class = $is_template ? ' repeater-template' : '';
        $style = $is_template ? ' style="display: none !important;"' : '';

        echo '<div class="repeater-item' . $template_class . '" data-index="' . $index . '"' . $style . '>';
        echo '<div class="repeater-item-header">';
        echo '<span class="repeater-item-title">Item ' . ($index + 1) . '</span>';

        // Only show remove button for non-template items
        echo '<button type="button" class="button-link-delete remove-repeater-item">Remove</button>';

        echo '</div>';
        echo '<div class="repeater-item-content">';

        foreach ($field_config['fields'] as $sub_field_name => $sub_field_config) {
            $sub_field_value = isset($item_data[$sub_field_name]) ? $item_data[$sub_field_name] : '';
            $full_field_name = $field_name . '[' . $index . '][' . $sub_field_name . ']';

            echo '<div class="repeater-field">';
            echo '<label>' . esc_html($sub_field_config['label']) . '</label>';

            // NEW: Special handling for TinyMCE in repeater
            if ($sub_field_config['type'] === 'tinymce') {
                if ($is_template) {
                    // For template, use textarea with special class
                    echo '<textarea name="' . esc_attr($full_field_name) . '" rows="8" class="widefat tinymce-field"></textarea>';
                } else {
                    // For existing items, render full TinyMCE editor
                    $editor_id = sanitize_key(str_replace(array('[', ']'), '_', $full_field_name));
                    $editor_settings = array(
                        'textarea_name' => $full_field_name,
                        'media_buttons' => false,
                        'teeny' => false,
                        'textarea_rows' => 8,
                        'quicktags' => true,
                        'tinymce' => array(
                            'toolbar1' => 'bold,italic,underline,link,unlink,bullist,numlist,blockquote',
                            'toolbar2' => ''
                        )
                    );

                    if (isset($sub_field_config['settings'])) {
                        $editor_settings = array_merge($editor_settings, $sub_field_config['settings']);
                    }

                    wp_editor($sub_field_value, $editor_id, $editor_settings);
                }
            } else {
                $this->render_field($sub_field_config, $full_field_name, $sub_field_value);
            }

            echo '</div>';
        }

        echo '</div>';
        echo '</div>';
    }

    /**
     * Render image field with media uploader
     */
    private function render_image_field($field_name, $field_value)
    {
        $image_url = '';
        $button_text = 'Select Image';
        $remove_style = 'style="display: none;"';

        if (!empty($field_value)) {
            $image_url = wp_get_attachment_image_url($field_value, 'thumbnail');
            $button_text = 'Change Image';
            $remove_style = '';
        }

        echo '<div class="image-field">';
        echo '<input type="hidden" name="' . esc_attr($field_name) . '" value="' . esc_attr($field_value) . '" />';
        echo '<div class="image-preview">';

        if (!empty($image_url)) {
            echo '<img src="' . esc_url($image_url) . '" style="max-width: 150px; height: auto; border: 1px solid #ddd; padding: 2px;" />';
        }

        echo '</div>';
        echo '<button type="button" class="button select-image-btn">' . $button_text . '</button> ';
        echo '<button type="button" class="button remove-image-btn" ' . $remove_style . '>Remove Image</button>';
        echo '</div>';
    }

    /**
     * Enqueue scripts - Enhanced for universal use
     */
    public function enqueue_scripts($hook)
    {
        global $post;

        if ($hook !== 'post.php' && $hook !== 'post-new.php') return;
        if (!$post) return;

        $schema_key = $this->get_schema_key($post);
        if (empty($schema_key)) return;

        // Check if current page/post has a schema
        $page_schema = $this->load_page_schema($schema_key);
        if (!$page_schema) return;

        wp_enqueue_media();

        // Enqueue CSS if it exists
        $css_file = get_template_directory_uri() . '/admin/css/metabox-style.css';
        if (file_exists(get_template_directory() . '/admin/css/metabox-style.css')) {
            wp_enqueue_style('universal-metabox-css', $css_file, array(), '1.0.0');
        }

        // Enqueue JS if it exists
        $js_file = get_template_directory_uri() . '/admin/js/metabox.js';
        if (file_exists(get_template_directory() . '/admin/js/metabox.js')) {
            wp_enqueue_script('universal-metabox-js', $js_file, array('jquery'), '1.0.0', true);
        } else {
            // Fallback inline JS for basic functionality
            wp_add_inline_script('jquery', $this->get_inline_js());
        }
    }

    /**
     * Get inline JS for basic functionality
     */
    private function get_inline_js()
    {
        return '
        jQuery(document).ready(function($) {
            // Image upload functionality
            $(document).on("click", ".select-image-btn", function(e) {
                e.preventDefault();
                var button = $(this);
                var imageField = button.closest(".image-field");
                
                var mediaUploader = wp.media({
                    title: "Select Image",
                    button: { text: "Use Image" },
                    multiple: false
                });
                
                mediaUploader.on("select", function() {
                    var attachment = mediaUploader.state().get("selection").first().toJSON();
                    imageField.find("input[type=hidden]").val(attachment.id);
                    imageField.find(".image-preview").html("<img src=\"" + attachment.url + "\" style=\"max-width: 150px; height: auto; border: 1px solid #ddd; padding: 2px;\" />");
                    button.text("Change Image");
                    imageField.find(".remove-image-btn").show();
                });
                
                mediaUploader.open();
            });
            
            // Remove image functionality
            $(document).on("click", ".remove-image-btn", function(e) {
                e.preventDefault();
                var button = $(this);
                var imageField = button.closest(".image-field");
                
                imageField.find("input[type=hidden]").val("");
                imageField.find(".image-preview").empty();
                imageField.find(".select-image-btn").text("Select Image");
                button.hide();
            });
            
            // Basic repeater functionality
            $(document).on("click", ".add-repeater-item", function(e) {
                e.preventDefault();
                var container = $(this).closest(".repeater-container");
                var template = container.find(".repeater-template").first();
                var itemsContainer = container.find(".repeater-items");
                var currentCount = itemsContainer.find(".repeater-item:not(.repeater-template)").length;
                
                var newItem = template.clone();
                newItem.removeClass("repeater-template");
                newItem.attr("data-index", currentCount);
                newItem.find(".repeater-item-title").text("Item " + (currentCount + 1));
                newItem.show();
                
                // Update field names
                newItem.find("[name]").each(function() {
                    var name = $(this).attr("name");
                    if (name) {
                        name = name.replace("[-1]", "[" + currentCount + "]");
                        $(this).attr("name", name);
                    }
                });
                
                itemsContainer.append(newItem);
                
                // Check max limit
                var max = container.data("max");
                if (max && currentCount + 1 >= max) {
                    $(this).hide();
                }
            });
            
            $(document).on("click", ".remove-repeater-item", function(e) {
                e.preventDefault();
                $(this).closest(".repeater-item").remove();
            });
        });
        ';
    }

    /**
     * UPGRADED: Save metabox data with proper checkbox and TinyMCE handling
     */
    public function save_sections($post_id)
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!current_user_can('edit_post', $post_id)) return;

        $post = get_post($post_id);
        if (!$post) return;

        $schema_key = $this->get_schema_key($post);
        if (empty($schema_key)) return;

        $schema = $this->load_page_schema($schema_key);
        if (!$schema) return;

        foreach ($schema as $section_key => $section_config) {
            $nonce_field = $schema_key . '_section_nonce_' . $section_key;

            if (!isset($_POST[$nonce_field]) || !wp_verify_nonce($_POST[$nonce_field], 'save_' . $schema_key . '_section_' . $section_key)) {
                continue;
            }

            $field_name = '_' . $schema_key . '_' . $section_key;
            $post_data = isset($_POST[$field_name]) && is_array($_POST[$field_name]) ? $_POST[$field_name] : array();

            // UPGRADE: Handle checkboxes that weren't checked (they won't be in $_POST)
            foreach ($section_config['fields'] as $field_key => $field_config) {
                if ($field_config['type'] === 'checkbox' && !isset($post_data[$field_key])) {
                    $post_data[$field_key] = 0; // Explicitly set unchecked checkboxes to 0
                }
            }

            $sanitized_data = $this->sanitize_section_data($post_data, $section_config['fields']);
            update_post_meta($post_id, $field_name, $sanitized_data);
        }
    }

    /**
     * UPGRADED: Sanitize data recursively with TinyMCE support
     */
    private function sanitize_section_data($data, $fields_schema)
    {
        $sanitized = array();

        foreach ($fields_schema as $field_key => $field_config) {
            $value = isset($data[$field_key]) ? $data[$field_key] : '';

            switch ($field_config['type']) {
                case 'text':
                    $sanitized[$field_key] = sanitize_text_field($value);
                    break;

                case 'url':
                    $url = trim($value);
                    if (empty($url) || $url === '#') {
                        $sanitized[$field_key] = '';
                    } else {
                        $sanitized[$field_key] = esc_url_raw($url);
                    }
                    break;

                case 'textarea':
                    $sanitized[$field_key] = sanitize_textarea_field($value);
                    break;

                // NEW: TinyMCE sanitization - allows safe HTML
                case 'tinymce':
                    $sanitized[$field_key] = wp_kses_post($value);
                    break;

                case 'image':
                case 'number':
                    $sanitized[$field_key] = intval($value);
                    break;

                case 'date':
                    $sanitized[$field_key] = sanitize_text_field($value);
                    if (!empty($sanitized[$field_key]) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sanitized[$field_key])) {
                        $sanitized[$field_key] = '';
                    }
                    break;

                case 'checkbox':
                    // UPGRADE: Proper checkbox sanitization - preserve 0 and 1 values
                    $sanitized[$field_key] = ($value == 1 || $value === 'on' || $value === true) ? '1' : '0';
                    break;

                case 'select':
                    $sanitized[$field_key] = sanitize_text_field($value);
                    break;

                case 'select_category':
                    $sanitized[$field_key] = sanitize_key($value);
                    break;

                case 'repeater':
                    $sanitized[$field_key] = array();
                    if (is_array($value)) {
                        $max_items = isset($field_config['max']) ? intval($field_config['max']) : false;
                        $item_count = 0;

                        foreach ($value as $index => $item) {
                            if ($index < 0) continue; // Skip template items

                            if (is_array($item)) {
                                $sanitized_item = $this->sanitize_section_data($item, $field_config['fields']);

                                // Only save non-empty items
                                $has_content = false;
                                foreach ($sanitized_item as $item_value) {
                                    if (!empty($item_value)) {
                                        $has_content = true;
                                        break;
                                    }
                                }

                                if ($has_content) {
                                    $sanitized[$field_key][] = $sanitized_item;
                                    $item_count++;

                                    if ($max_items && $item_count >= $max_items) {
                                        break;
                                    }
                                }
                            }
                        }

                        $sanitized[$field_key] = array_values($sanitized[$field_key]);
                    }
                    break;

                default:
                    $sanitized[$field_key] = sanitize_text_field($value);
                    break;
            }
        }

        return $sanitized;
    }

    /**
     * Helper method to get page schema (for use in templates)
     */
    public function get_page_schema($schema_key)
    {
        return $this->load_page_schema($schema_key);
    }

    /**
     * Get all available schemas (useful for debugging)
     */
    public function get_all_schemas()
    {
        return $this->get_available_schemas();
    }
}

// Initialize the handler
new Universal_MetaBox_Handler();
