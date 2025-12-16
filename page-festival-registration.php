<?php

/**
 * Template for Festival Registration Page - CORRECTED PAGE ID HANDLING  
 * Uses current page ID like FAQ page, not hardcoded ID
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}
get_header();

// Get the CURRENT page ID (like FAQ page does)
$target_page_id = get_the_ID();

/**
 * Festival Registration Data Handler Class - No Defaults
 */
class FestivalRegistrationDataHandler
{
    private $page_id;

    public function __construct($page_id)
    {
        $this->page_id = $page_id;
    }

    /**
     * Get section data - only return what's actually saved
     */
    public function get_section_data($section_name)
    {
        $meta_key = '_festival-registration_' . $section_name;
        $saved_data = get_post_meta($this->page_id, $meta_key, true);

        if (!is_array($saved_data) || empty($saved_data)) {
            return array();
        }

        return $this->process_section_data($saved_data, $section_name);
    }

    /**
     * Process section data without defaults
     */
    private function process_section_data($saved_data, $section_name)
    {
        $processed_data = array();

        foreach ($saved_data as $key => $value) {
            if (empty($value) && $value !== '0') continue;

            switch ($key) {
                case 'background_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;

                case 'festivals_per_page':
                    $processed_data[$key] = !empty($value) ? intval($value) : 10;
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
}

// Initialize the data handler with CURRENT page ID
$data_handler = new FestivalRegistrationDataHandler($target_page_id);

// Extract sections based on actual schema names  
$breadcrumb_data = $data_handler->get_section_data('breadcrumb_section');
$festivals_data = $data_handler->get_section_data('festivals_listing_section');

// Set up festivals query
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$festivals_per_page = !empty($festivals_data['festivals_per_page']) ? $festivals_data['festivals_per_page'] : 10;

$festivals_query = new WP_Query(array(
    'post_type' => 'packages',
    'posts_per_page' => $festivals_per_page,
    'paged' => $paged,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'ASC'
));

?>

<!-- BREADCRUMB SECTION -->
<?php if (!empty($breadcrumb_data)): ?>
    <section class="breadcrumb-main" <?php if (!empty($breadcrumb_data['background_image'])): ?>style="background-image:url(<?php echo esc_url($breadcrumb_data['background_image']); ?>);" <?php endif; ?>>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center pt-14 pb-2">
                    <?php if (!empty($breadcrumb_data['page_title'])): ?>
                        <h1 class="mb-0 white"><?php echo esc_html($breadcrumb_data['page_title']); ?></h1>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="bread-overlay"></div>
    </section>
<?php endif; ?>

<!-- FESTIVALS LISTING SECTION -->
<?php if (!empty($festivals_data) || $festivals_query->have_posts()): ?>
    <section class="event-schedule py-8 about-after">
        <div class="container">

            <!-- Section Headers - Only if festivals_data exists -->
            <?php if (!empty($festivals_data)): ?>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title mb-5 text-center">
                            <?php if (!empty($festivals_data['section_title'])): ?>
                                <h3 class="h-title"><?php echo esc_html($festivals_data['section_title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($festivals_data['theme_text'])): ?>
                                <h4 class="theme mb-3"><?php echo esc_html($festivals_data['theme_text']); ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($festivals_data['animated_text_before']) || !empty($festivals_data['animated_text'])): ?>
                                <div class="selector4">
                                    <h2 class="ah-headline mb-0">
                                        <?php if (!empty($festivals_data['animated_text_before'])): ?>
                                            <span><?php echo esc_html($festivals_data['animated_text_before']); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($festivals_data['animated_text'])): ?>
                                            <span class="ah-words-wrapper white theme">
                                                <b class="is-visible textcap"><?php echo esc_html($festivals_data['animated_text']); ?></b>
                                                <b><?php echo esc_html($festivals_data['animated_text']); ?></b>
                                            </span>
                                        <?php endif; ?>
                                    </h2>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Festivals Grid -->
            <div class="festivals-grid">
                <?php if ($festivals_query->have_posts()) : ?>
                    <?php
                    $counter = 0;
                    $bg_classes = array('bg-theme', 'bg-theme3', 'bg-theme', 'bg-theme3');
                    ?>
                    <?php while ($festivals_query->have_posts()) : $festivals_query->the_post();
                        // Get package custom data
                        $package_price = get_post_meta(get_the_ID(), '_package_price', true);
                        $package_duration = get_post_meta(get_the_ID(), '_package_duration', true);
                        $package_features = get_post_meta(get_the_ID(), '_package_features', true);
                        $is_featured = get_post_meta(get_the_ID(), '_featured_package', true);
                    ?>
                        <div class="package-item-wrapper mb-4 <?php echo $is_featured ? 'featured-package' : ''; ?>">
                            <div class="about-image-box bg-white shadow-sm">
                                <?php if ($is_featured): ?>
                                    <div class="featured-badge">
                                        <span class="badge bg-warning text-dark">Most Popular</span>
                                    </div>
                                <?php endif; ?>

                                <div class="row no-gutters">
                                    <!-- Festivals Title & Thumbnail Section -->
                                    <div class="col-lg-4 d-flex">
                                        <div class="package-header text-center text-lg-start p-4 py-5 <?php echo $bg_classes[$counter % 4]; ?> w-100 position-relative">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <div class="package-thumbnail mb-3">
                                                    <?php the_post_thumbnail('medium', array('class' => 'img-fluid rounded-circle', 'style' => 'width: 80px; height: 80px; object-fit: cover;')); ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="package-icon mb-3">
                                                    <i class="fa fa-gift white" style="font-size: 3rem;"></i>
                                                </div>
                                            <?php endif; ?>

                                            <h3 class="white mb-2 h4"><?php the_title(); ?></h3>

                                            <?php if (!empty($package_price)): ?>
                                                <div class="package-price mb-2">
                                                    <span class="price-tag white fw-bold fs-5"><?php echo esc_html($package_price); ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($package_duration)): ?>
                                                <div class="package-duration">
                                                    <small class="white opacity-75">
                                                        <i class="fa fa-clock me-1"></i><?php echo esc_html($package_duration); ?>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <!-- Festivals Content Section -->
                                    <div class="col-lg-5 d-flex">
                                        <div class="package-content text-lg-start text-center py-4 px-4 w-100 align-self-center">
                                            <?php
                                            // Get the special short excerpt for festivals
                                            $special_excerpt = get_post_meta(get_the_ID(), '_package_short_excerpt', true);
                                            $booking_url = home_url('/book-now/' . get_the_ID());

                                            if (!empty($special_excerpt)) {
                                                echo '<p class="mb-3 text-muted">' . esc_html($special_excerpt) . '</p>';
                                            } elseif (has_excerpt() || get_the_content()) {
                                                echo '<p class="mb-3 text-muted">' . wp_trim_words(get_the_content(), 46, '...') . '</p>';
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <!-- Festivals Action Section -->
                                    <div class="col-lg-3 d-flex">
                                        <div class="package-actions text-center p-4 w-100 d-flex flex-column justify-content-center border-start">
                                            <div class="action-buttons">
                                                <a href="<?php the_permalink(); ?>" class="nir-btn btn-sm w-100 mb-2">
                                                    <i class="fa fa-eye me-2"></i>
                                                    <?php
                                                    // Use schema button text if available
                                                    if (!empty($festivals_data['package_button_text'])) {
                                                        echo esc_html($festivals_data['package_button_text']);
                                                    } else {
                                                        echo 'View Details';
                                                    }
                                                    ?>
                                                </a>

                                                <a href="<?php echo esc_url($booking_url); ?>" class="btn border btn-outline-theme btn-sm w-100">
                                                    <i class="fa fa-calendar me-2"></i>Book Now
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php $counter++; ?>
                    <?php endwhile; ?>

                    <!-- Enhanced Pagination -->
                    <div class="pagination-wrapper text-center mt-5">
                        <div class="custom-pagination">
                            <?php
                            echo paginate_links(array(
                                'total' => $festivals_query->max_num_pages,
                                'current' => $paged,
                                'mid_size' => 2,
                                'prev_text' => '<i class="fa fa-chevron-left"></i> Previous',
                                'next_text' => 'Next <i class="fa fa-chevron-right"></i>',
                                'type' => 'list'
                            ));
                            ?>
                        </div>
                    </div>

                <?php else : ?>
                    <!-- Enhanced No Festivals Message -->
                    <div class="no-festivals-found text-center py-5">
                        <div class="about-image-box bg-white shadow-sm">
                            <div class="row">
                                <div class="col-12 p-5">
                                    <div class="empty-state">
                                        <i class="fa fa-inbox display-1 text-muted mb-3"></i>
                                        <h4 class="text-dark">No festivals available at the moment</h4>
                                        <p class="text-muted mb-4">We're working on adding exciting new festivals. Please check back soon!</p>
                                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn btn-theme">
                                            <i class="fa fa-envelope me-2"></i>Contact Us for Custom Festivals
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php get_footer(); ?>