<?php

/**
 * Single Package Template
 */

// Check if we're coming from festival-registration URL but no post is set
if (empty($post) || !isset($post->ID)) {
    // Get the URL path
    $request_uri = $_SERVER['REQUEST_URI'];

    // Extract slug from festival-registration/{slug}
    if (preg_match('#/festival-registration/([^/]+)/?$#', $request_uri, $matches)) {
        $package_slug = $matches[1];

        // Query the package
        $args = array(
            'name'        => $package_slug,
            'post_type'   => 'packages',
            'post_status' => 'publish',
            'numberposts' => 1
        );

        $package_posts = get_posts($args);

        if (!empty($package_posts)) {
            $post = $package_posts[0];
            setup_postdata($post);

            // Tell WordPress this is not a 404
            global $wp_query;
            $wp_query->is_404 = false;
            status_header(200);
        }
    }
}

get_header();

// Rest of your existing single-packages.php code continues here...


/**
 * Single Package Data Handler Class - No Defaults
 */
class SinglePackageDataHandler
{
    private $post_id;

    public function __construct($post_id)
    {
        $this->post_id = $post_id;
    }

    /**
     * Get hero settings from both new schema and old metaboxes
     */
    public function get_hero_data()
    {
        $processed_data = array();

        // TRY NEW SCHEMA FIRST (Universal Handler)
        $schema_data = get_post_meta($this->post_id, '_packages_package_settings_section', true);

        if (!empty($schema_data)) {
            // Use new schema data
            if (!empty($schema_data['button_text'])) {
                $processed_data['button_text'] = esc_html($schema_data['button_text']);
            }
            if (!empty($schema_data['hero_background_image'])) {
                $processed_data['hero_background_image'] = $this->process_image($schema_data['hero_background_image']);
            }
            if (!empty($schema_data['cta_background_image'])) {
                $processed_data['cta_background_image'] = $this->process_image($schema_data['cta_background_image']);
            }
        } else {
            // FALLBACK TO OLD METABOX DATA
            $old_data = get_post_meta($this->post_id, '_single_package_settings', true);
            if (!empty($old_data) && is_array($old_data)) {
                $processed_data = $this->process_hero_data($old_data);
            }
        }

        return $processed_data;
    }

    /**
     * Process old hero data without defaults
     */
    private function process_hero_data($saved_data)
    {
        $processed_data = array();

        foreach ($saved_data as $key => $value) {
            if (empty($value) && $value !== '0') continue;

            switch ($key) {
                case 'hero_background_image':
                case 'cta_background_image':
                case 'background_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;
                default:
                    $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                    break;
            }
        }

        return $processed_data;
    }

    /**
     * Process image fields - only if they exist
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

    /**
     * Format content - preserve existing HTML formatting exactly as entered
     */
    public function format_content_with_bullets($content)
    {
        if (empty($content)) return '';

        // Use apply_filters to get the exact WordPress processed content
        $formatted_content = apply_filters('the_content', $content);

        return $formatted_content;
    }
}

// Initialize the data handler
$data_handler = new SinglePackageDataHandler(get_the_ID());

// Get hero data (only if exists)
$hero_data = $data_handler->get_hero_data();

// Process hero fields
$hero_bg_image = !empty($hero_data['hero_background_image']) ? $hero_data['hero_background_image'] : '';
$hero_button_text = !empty($hero_data['button_text']) ? $hero_data['button_text'] : '';
$cta_bg_image = !empty($hero_data['cta_background_image']) ? $hero_data['cta_background_image'] : '';

// Fallback to old 'background_image' field if cta_background_image is empty
if (empty($cta_bg_image) && !empty($hero_data['background_image'])) {
    $cta_bg_image = $hero_data['background_image'];
}

// Use featured image as fallback only if no hero background
if (empty($hero_bg_image) && has_post_thumbnail()) {
    $hero_bg_image = get_the_post_thumbnail_url();
}

// ✅ UPDATED: Generate booking URL and button text based on login status
$package_id = get_the_ID();

if (is_user_logged_in()) {
    // User is logged in - direct to booking page
    $booking_url = home_url('/book-now/' . $package_id);
    $button_text = !empty($hero_button_text) ? $hero_button_text : 'Register for 2026 Dates';
    $button_icon = 'fa-calendar';
} else {
    // User NOT logged in - redirect to login with return URL
    $return_url = home_url('/book-now/' . $package_id);
    $booking_url = home_url('/login/?redirect_to=' . urlencode($return_url));
    $button_text = !empty($hero_button_text) ? 'Login to ' . $hero_button_text : 'Login to Register';
    $button_icon = 'fa-sign-in-alt';
}
?>

<!-- BREADCRUMB SECTION -->
<section class="breadcrumb-main" <?php if (!empty($hero_bg_image)): ?>style="background-image:url(<?php echo esc_url($hero_bg_image); ?>);" <?php endif; ?>>
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center pt-14 pb-2">
                <h1 class="mb-0 white"><?php the_title(); ?></h1>
            </div>
        </div>
    </div>
    <div class="bread-overlay"></div>
</section>

<!-- BOOKING CTA SECTION -->
<?php if (!empty($button_text)): ?>
    <section class="p-0 mt-0 bg-theme">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 ps-lg-4 text-center countdown-para p-lg-0 p-4">
                    <a href="<?php echo esc_url($booking_url); ?>"
                        class="btn btn-light btn-lg px-4 py-3 mb-3 mt-3 d-inline-block register-btn">
                        <i class="fa <?php echo esc_attr($button_icon); ?> me-2"></i>
                        <?php echo esc_html($button_text); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- PACKAGE CONTENT SECTION -->
<section class="event-detail pt-8">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 pe-lg-4">
                <div class="event-detail-inner text-center text-md-start">
                    <?php if (has_post_thumbnail()): ?>
                        <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>" class="mb-3">
                    <?php endif; ?>

                    <!-- Package Title -->
                    <h2 class="mb-3"><?php the_title(); ?></h2>

                    <!-- Package Content - Preserve Exact WordPress Formatting -->
                    <?php if (get_the_content()): ?>
                        <div class="package-content mb-4 text-start">
                            <?php echo $data_handler->format_content_with_bullets(get_the_content()); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Main Registration Button -->
                    <div class="text-center mt-5 mb-4">
                        <a href="<?php echo esc_url($booking_url); ?>"
                            class="nir-btn btn-lg px-5 py-3">
                            <i class="fa <?php echo esc_attr($button_icon); ?> me-2"></i>
                            <?php echo esc_html($button_text); ?>
                            <i class="fa fa-angle-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div class="col-lg-4 ps-lg-4">
                <div class="sidebar-sticky">
                    <div class="list-sidebar">
                        <?php if (!empty($cta_bg_image)): ?>
                            <div class="sidebar-item p-5 text-center position-relative" style="background-image:url(<?php echo esc_url($cta_bg_image); ?>); background-size: cover;">
                                <div class="sidebar-item-content position-relative z-index2">
                                    <h3 class="mb-3 theme">Need Help?</h3>
                                    <p class="mb-3 white">Our event specialists are here to help you find the perfect package for your special occasion. Get personalized recommendations and expert guidance.</p>
                                    <a href="<?php echo home_url('/contact'); ?>" class="nir-btn">Contact Us <i class="fa fa-angle-right"></i></a>
                                </div>
                                <div class="theme-overlay"></div>
                            </div>
                        <?php else: ?>
                            <div class="sidebar-item p-5 text-center bg-theme">
                                <div class="sidebar-item-content">
                                    <h3 class="mb-3 white">Need Help?</h3>
                                    <p class="mb-3 white">Our event specialists are here to help you find the perfect package for your special occasion.</p>
                                    <a href="<?php echo home_url('/contact'); ?>" class="btn btn-light">Contact Us <i class="fa fa-angle-right"></i></a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS for proper content display -->
<style>
    .package-content ul {
        margin: 1rem 0;
        padding-left: 0;
    }

    .package-content ul li {
        list-style: none;
        position: relative;
        padding-left: 1.5rem;
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }

    .package-content ul li:before {
        content: "•";
        color: var(--theme-color, #007cba);
        font-size: 1.1em;
        position: absolute;
        left: 0;
        top: 0;
    }

    .package-content p {
        margin-bottom: 1rem;
        line-height: 1.6;
    }

    /* Button hover effects */
    .register-btn,
    .nir-btn {
        transition: all 0.3s ease;
    }

    .register-btn:hover,
    .nir-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>

<?php get_footer(); ?>