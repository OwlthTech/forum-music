<?php

/**
 * Template Name: About
 * About Page Template - NO DEFAULTS VERSION
 * Removed culture section and updated team text
 */

get_header();

/**
 * About Data Handler Class - No Defaults
 */
class AboutDataHandler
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
        $meta_key = '_about_' . $section_name;
        $saved_data = get_post_meta($this->page_id, $meta_key, true);

        if (!is_array($saved_data) || empty($saved_data)) {
            return array();
        }

        return $this->process_section_data($saved_data);
    }
    /**
     * Process section data without defaults
     */
    private function process_section_data($saved_data)
    {
        $processed_data = array();

        foreach ($saved_data as $key => $value) {
            if (empty($value) && $value !== '0') continue;

            switch ($key) {
                case 'background_image':
                case 'right_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;

                case 'cta_url':
                case 'facebook_url':
                case 'twitter_url':
                case 'instagram_url':
                    if (filter_var($value, FILTER_VALIDATE_URL)) {
                        $processed_data[$key] = esc_url($value);
                    }
                    break;

                case 'images':
                case 'team':
                    if (is_array($value)) {
                        $processed_data[$key] = $this->process_repeater_data($value, $key);
                    }
                    break;

                // NEW: Special handling for description field
                case 'description':
                    $processed_data[$key] = $this->process_description($value);
                    break;

                default:
                    $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                    break;
            }
        }

        return $processed_data;
    }

    /**
     * NEW METHOD: Process description with preserved formatting
     */
    private function process_description($description)
    {
        if (empty($description)) return '';

        // Remove any existing <p> tags to avoid double wrapping
        $description = strip_tags($description, '<br><strong><em><a><ul><ol><li>');

        // Convert double line breaks to paragraph breaks
        $description = str_replace("\r\n", "\n", $description);
        $description = str_replace("\r", "\n", $description);

        // Split by double newlines (paragraphs)
        $paragraphs = preg_split('/\n\s*\n/', $description, -1, PREG_SPLIT_NO_EMPTY);

        // Wrap each paragraph in <p> tags
        $formatted_paragraphs = array();
        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            if (!empty($paragraph)) {
                // Convert single line breaks to <br> within paragraphs
                $paragraph = nl2br($paragraph);
                $formatted_paragraphs[] = '<p class="mb-4">' . $paragraph . '</p>';
            }
        }

        return implode('', $formatted_paragraphs);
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

    /**
     * Process repeater data
     */
    private function process_repeater_data($repeater_data, $type)
    {
        $processed_items = array();

        foreach ($repeater_data as $item) {
            if ($type === 'images') {
                if (!empty($item['image'])) {
                    $processed_items[] = $this->process_image($item['image']);
                }
            } elseif ($type === 'team') {
                if (!empty($item['name']) || !empty($item['image'])) {
                    $processed_item = array();
                    if (!empty($item['image'])) $processed_item['image'] = $this->process_image($item['image']);
                    if (!empty($item['name'])) $processed_item['name'] = esc_html($item['name']);
                    if (!empty($item['designation'])) $processed_item['designation'] = esc_html($item['designation']);
                    if (!empty($item['facebook_url']) && filter_var($item['facebook_url'], FILTER_VALIDATE_URL)) {
                        $processed_item['facebook_url'] = esc_url($item['facebook_url']);
                    }
                    if (!empty($item['twitter_url']) && filter_var($item['twitter_url'], FILTER_VALIDATE_URL)) {
                        $processed_item['twitter_url'] = esc_url($item['twitter_url']);
                    }
                    if (!empty($item['instagram_url']) && filter_var($item['instagram_url'], FILTER_VALIDATE_URL)) {
                        $processed_item['instagram_url'] = esc_url($item['instagram_url']);
                    }
                    $processed_items[] = $processed_item;
                }
            }
        }

        return $processed_items;
    }
}

// Initialize the data handler
$data_handler = new AboutDataHandler(get_the_ID());

// Extract section data (only if exists)
$breadcrumb_data = $data_handler->get_section_data('breadcrumb_section');
$about_intro_data = $data_handler->get_section_data('about_intro_section');
$team_data = $data_handler->get_section_data('team_section');
$testimonials_data = $data_handler->get_section_data('testimonials_display_section');

// Get testimonials from Reviews CPT
$all_reviews = ReviewsPostType::get_all_reviews();

?>

<!-- BREADCRUMB SECTION -->
<?php if (!empty($breadcrumb_data)): ?>
    <section class="breadcrumb-main" <?php if (!empty($breadcrumb_data['background_image'])): ?>style="background-image:url(<?php echo $breadcrumb_data['background_image']; ?>);" <?php endif; ?>>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center pt-14 pb-2">
                    <?php if (!empty($breadcrumb_data['page_title'])): ?>
                        <h1 class="mb-0 white"><?php echo $breadcrumb_data['page_title']; ?></h1>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="bread-overlay"></div>
    </section>
<?php endif; ?>

<!-- ABOUT INTRO SECTION -->
<?php if (!empty($about_intro_data)): ?>
    <section class="about-us about-before pt-12">
        <div class="container">
            <div class="about-image-box">
                <div class="row d-flex align-items-center justify-content-between">
                    <div class="col-lg-5 pe-4">
                        <div class="about-content section-title  text-lg-start text-center mb-4">
                            <?php if (!empty($about_intro_data['background_title'])): ?>
                                <h3 class="h-title"><?php echo $about_intro_data['background_title']; ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($about_intro_data['heading'])): ?>
                                <h4 class="theme"><?php echo $about_intro_data['heading']; ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($about_intro_data['sub_heading']) || !empty($about_intro_data['animated_text'])): ?>
                                <div class="selector4 justify-content-lg-between justify-content-center" style="display: flex;">
                                    <h2 class="ah-headline">
                                        <?php if (!empty($about_intro_data['sub_heading'])): ?>
                                            <span><?php echo $about_intro_data['sub_heading']; ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($about_intro_data['animated_text'])): ?>
                                            <span class="ah-words-wrapper white theme">
                                                <b class="is-visible textcap"><?php echo $about_intro_data['animated_text']; ?></b>
                                                <b><?php echo $about_intro_data['animated_text']; ?></b>
                                            </span>
                                        <?php endif; ?>
                                    </h2>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($about_intro_data['description'])): ?>
                                <div class="about-description mb-4 text-start">
                                    <?php echo $about_intro_data['description']; // Already processed with proper formatting 
                                    ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($about_intro_data['cta_text'])): ?>
                                <a href="<?php echo !empty($about_intro_data['cta_url']) ? $about_intro_data['cta_url'] : '#'; ?>" class="nir-btn">
                                    <?php echo $about_intro_data['cta_text']; ?> <i class="fa fa-angle-right"></i>
                                </a>
                            <?php endif; ?>

                        </div>
                    </div>
                    <?php if (!empty($about_intro_data['images']) && count($about_intro_data['images']) >= 3): ?>
                        <div class="col-lg-7 ps-4">
                            <div class="about-features" <?php if (!empty($about_intro_data['background_image'])): ?>style="background-image:url(<?php echo $about_intro_data['background_image']; ?>);" <?php endif; ?>>
                                <div class="row align-items-center">
                                    <div class="col-lg-6 mb-4">
                                        <img src="<?php echo $about_intro_data['images'][0]; ?>" alt="">
                                    </div>
                                    <div class="col-lg-6">
                                        <img src="<?php echo $about_intro_data['images'][1]; ?>" alt="" class="mb-4">
                                        <img src="<?php echo $about_intro_data['images'][2]; ?>" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>
<!-- TEAM SECTION - Clean with Reduced Width -->
<?php if (!empty($team_data)): ?>
    <section class="event-team pt-2" <?php if (!empty($team_data['background_image'])): ?>style="background-image: url(<?php echo $team_data['background_image']; ?>);" <?php endif; ?>>
        <div class="container">
            <div class="section-title mb-5 w-75 mx-auto text-center">
                <?php if (!empty($team_data['background_title'])): ?>
                    <h3 class="h-title"><?php echo $team_data['background_title']; ?></h3>
                <?php endif; ?>
                <?php if (!empty($team_data['heading'])): ?>
                    <h4 class="theme"><?php echo $team_data['heading']; ?></h4>
                <?php endif; ?>
                <?php if (!empty($team_data['sub_heading']) || !empty($team_data['animated_text'])): ?>
                    <div class="selector4" style="display: flex; justify-content: center;">
                        <h2 class="ah-headline mb-0">
                            <?php if (!empty($team_data['sub_heading'])): ?>
                                <span><?php echo $team_data['sub_heading']; ?> </span>
                            <?php endif; ?>
                            <?php if (!empty($team_data['animated_text'])): ?>
                                <span class="ah-words-wrapper white theme">
                                    <b class="is-visible textcap"><?php echo $team_data['animated_text']; ?></b>
                                    <b><?php echo $team_data['animated_text']; ?></b>
                                </span>
                            <?php endif; ?>
                        </h2>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($team_data['team'])): ?>
                <div class="team-main">
                    <?php
                    $team_members = $team_data['team'];
                    $total_members = count($team_members);
                    ?>

                    <!-- First Row - 2 Members (20% smaller) -->
                    <?php if ($total_members >= 1): ?>
                        <div class="row justify-content-center">
                            <?php
                            $first_row_count = min(2, $total_members);
                            for ($i = 0; $i < $first_row_count; $i++):
                                $speaker = $team_members[$i];
                            ?>
                                <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
                                    <div class="team-list position-relative">
                                        <div class="team-image border-all p-2 bg-white team-img-container">
                                            <img src="<?php echo esc_url($speaker['image']); ?>" alt="<?php echo esc_attr($speaker['name'] ?? 'team'); ?>" class="team-img-fit">
                                        </div>
                                        <div class="team-content text-center p-4">
                                            <h4 class="mb-0 theme"><?php echo esc_html($speaker['name']); ?></h4>
                                            <p class="mb-3 white"><?php echo esc_html($speaker['designation']); ?></p>
                                            <div class="social-links">
                                                <ul>
                                                    <?php if (!empty($speaker['facebook_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['facebook_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($speaker['twitter_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['twitter_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($speaker['instagram_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['instagram_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="overlay"></div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Second Row - Remaining Members (10% smaller) -->
                    <?php if ($total_members > 2): ?>
                        <div class="row justify-content-center">
                            <?php
                            $remaining_start = 2;
                            $remaining_count = min(3, $total_members - 2);
                            for ($i = $remaining_start; $i < $remaining_start + $remaining_count; $i++):
                                $speaker = $team_members[$i];
                            ?>
                                <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
                                    <div class="team-list position-relative">
                                        <div class="team-image border-all p-2 bg-white team-img-container">
                                            <img src="<?php echo esc_url($speaker['image']); ?>" alt="<?php echo esc_attr($speaker['name'] ?? 'team'); ?>" class="team-img-fit">
                                        </div>
                                        <div class="team-content text-center p-4">
                                            <h4 class="mb-0 theme"><?php echo esc_html($speaker['name']); ?></h4>
                                            <p class="mb-3 white"><?php echo esc_html($speaker['designation']); ?></p>
                                            <div class="social-links">
                                                <ul>
                                                    <?php if (!empty($speaker['facebook_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['facebook_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($speaker['twitter_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['twitter_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($speaker['instagram_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['instagram_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="overlay"></div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Third Row - Additional Members (if more than 5) -->
                    <?php if ($total_members > 5): ?>
                        <div class="row justify-content-center">
                            <?php
                            for ($i = 5; $i < $total_members; $i++):
                                $speaker = $team_members[$i];
                            ?>
                                <div class="col-lg-3 col-md-5 col-sm-12 mb-4">
                                    <div class="team-list position-relative">
                                        <div class="team-image border-all p-2 bg-white team-img-container">
                                            <img src="<?php echo esc_url($speaker['image']); ?>" alt="<?php echo esc_attr($speaker['name'] ?? 'team'); ?>" class="team-img-fit">
                                        </div>
                                        <div class="team-content text-center p-4">
                                            <h4 class="mb-0 theme"><?php echo esc_html($speaker['name']); ?></h4>
                                            <p class="mb-3 white"><?php echo esc_html($speaker['designation']); ?></p>
                                            <div class="social-links">
                                                <ul>
                                                    <?php if (!empty($speaker['facebook_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['facebook_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($speaker['twitter_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['twitter_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                    <?php if (!empty($speaker['instagram_url'])): ?>
                                                        <li><a href="<?php echo esc_url($speaker['instagram_url']); ?>" target="_blank" rel="noopener"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                                    <?php endif; ?>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="overlay"></div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endif; ?>
        </div>
        <div class="white-overlay"></div>
    </section>

    <!-- Minimal CSS - Only Image Fitting -->
    <style>
        /* Image Container - Fixed Equal Dimensions */
        .team-img-container {
            width: 100%;
            height: 280px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Image Fitting - Cover with Proper Centering */
        .team-img-fit {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* First Row Larger Images */
        .row:first-child .team-img-container {
            height: 320px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {

            .team-img-container,
            .row:first-child .team-img-container {
                height: 250px;
            }
        }
    </style>
<?php endif; ?>


<!-- TESTIMONIALS SECTION -->
<?php if (!empty($testimonials_data) && !empty($all_reviews)): ?>
    <section class="event-testimonial pt-18 pb-7 bg-grey">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-lg-offset-4">
                    <div class="section-title text-center text-lg-start">
                        <?php if (!empty($testimonials_data['background_title'])): ?>
                            <h3 class="h-title"><?php echo $testimonials_data['background_title']; ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($testimonials_data['heading'])): ?>
                            <h4 class="theme"><?php echo $testimonials_data['heading']; ?></h4>
                        <?php endif; ?>
                        <?php if (!empty($testimonials_data['sub_heading']) || !empty($testimonials_data['animated_text'])): ?>
                            <div class="selector4" style="display: flex; justify-content: center;">
                                <h2 class="ah-headline mb-0">
                                    <?php if (!empty($testimonials_data['sub_heading'])): ?>
                                        <span><?php echo $testimonials_data['sub_heading']; ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($testimonials_data['animated_text'])): ?>
                                        <span class="ah-words-wrapper white theme">
                                            <b class="is-visible textcap"><?php echo $testimonials_data['animated_text']; ?></b>
                                            <b><?php echo $testimonials_data['animated_text']; ?></b>
                                        </span>
                                    <?php endif; ?>
                                </h2>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-7 pe-lg-5">
                    <div class="row review-slider">
                        <?php foreach ($all_reviews as $review): ?>
                            <?php if (!empty($review['name']) || !empty($review['review_text'])): ?>
                                <div class="col-sm-4 item">
                                    <div class="testimonial-item bg-white p-5">
                                        <div class="testi-details mb-4">
                                            <i class="fa fa-quote-left fs-1"></i>
                                            <?php if (!empty($review['review_text'])): ?>
                                                <p class="m-0"><?php echo esc_html($review['review_text']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="author-info  align-items-center">
                                            <?php if (!empty($review['name'])): ?>
                                                <h5 class="m-0 theme"><?php echo esc_html($review['name']); ?></h5>
                                            <?php endif; ?>
                                            <?php if (!empty($review['position'])): ?>
                                                <span><?php echo esc_html($review['position']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if (!empty($testimonials_data['right_image'])): ?>
                    <div class="col-lg-5 ps-lg-5">
                        <div class="testimonial-image">
                            <img src="<?php echo $testimonials_data['right_image']; ?>" alt="Testimonials" class="opacity-50">
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php get_footer(); ?>