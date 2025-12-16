<?php

/**
 * Template Name: Standard Page with Hero
 * Standardized page template with hero section and content area
 */

get_header();

/**
 * Standard Page Data Handler Class
 */
class StandardPageDataHandler
{
    private $page_id;

    public function __construct($page_id)
    {
        $this->page_id = $page_id;
    }

    /**
     * Get hero section data with defaults
     */
    public function get_hero_data()
    {
        $meta_key = '_page_hero_section';
        $saved_data = get_post_meta($this->page_id, $meta_key, true);

        // Default hero data
        $default_data = array(
            'background_image' => get_template_directory_uri() . '/assets/images/home-bg.png',
            'page_title' => get_the_title(),
            'show_breadcrumb' => true
        );

        // Merge saved data with defaults
        if (is_array($saved_data) && !empty($saved_data)) {
            $processed_data = array();

            foreach ($saved_data as $key => $value) {
                if (empty($value) && $value !== '0') continue;

                switch ($key) {
                    case 'background_image':
                        $processed_data[$key] = $this->process_image($value);
                        break;
                    default:
                        $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                        break;
                }
            }

            return array_merge($default_data, $processed_data);
        }

        return $default_data;
    }

    /**
     * Process image fields
     */
    private function process_image($image_data)
    {
        if (empty($image_data)) return '';

        if (is_numeric($image_data)) {
            $image_url = wp_get_attachment_image_url($image_data, 'full');
            if ($image_url) return esc_url($image_url);
        }

        if (is_string($image_data) && filter_var($image_data, FILTER_VALIDATE_URL)) {
            return esc_url($image_data);
        }

        return '';
    }
}

// Initialize the data handler
$data_handler = new StandardPageDataHandler(get_the_ID());

// Get hero section data
$hero_data = $data_handler->get_hero_data();

?>

<!-- HERO SECTION -->
<section class="breadcrumb-main pb-3" style="background-image: url(<?php echo $hero_data['background_image']; ?>);">
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center pt-12 pb-1">
                <h1 class="mb-1 white"><?php echo $hero_data['page_title']; ?></h1>
            </div>
        </div>
    </div>
    <div class="bread-overlay"></div>
</section>

<!-- MAIN CONTENT AREA with Bootstrap Classes Only -->
<section class="main-content-wrapper py-5">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                <div class="w-100">
                    <?php
                    // Check if we have page content
                    if (have_posts()) :
                        while (have_posts()) : the_post();
                            // Display page content with Bootstrap utility classes
                            echo '<div class="text-break lh-base">';
                            the_content();
                            echo '</div>';
                        endwhile;
                    else :
                        // Fallback message
                        echo '<div class="text-center py-5">';
                        echo '<h3 class="mb-3">' . __('No Content Found', 'textdomain') . '</h3>';
                        echo '<p class="text-muted mb-4">' . __('Sorry, there is no content to display on this page.', 'textdomain') . '</p>';
                        echo '<a href="' . esc_url(home_url('/')) . '" class="btn btn-primary">' . __('Back to Home', 'textdomain') . '</a>';
                        echo '</div>';
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>