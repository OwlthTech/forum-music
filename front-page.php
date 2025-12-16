<?php

/**
 * Page Template - Homepage Without Defaults - FIXED VERSION
 * Fixed button display and festival structure issues
 */

get_header();

// Check if this is the homepage/front page
$is_homepage = is_front_page() || is_home() || (is_page() && get_option('page_on_front') == get_the_ID());

if ($is_homepage) {
    $target_page_id = get_the_ID();

    /**
     * Simplified Data Handler Class - No Defaults
     */
    class HomepageDataHandler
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
            $meta_key = '_home_' . $section_name;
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
                    case 'right_image':
                        $processed_data[$key] = $this->process_image($value);
                        break;

                    case 'cta_url':
                    case 'facebook_url':
                    case 'twitter_url':
                    case 'instagram_url':
                        $processed_data[$key] = $this->process_url($value);
                        break;

                    case 'images':
                        $processed_data[$key] = $this->process_image_repeater($value);
                        break;

                    case 'steps':
                        $processed_data[$key] = $this->process_steps_repeater($value);
                        break;

                    case 'festival_items':
                        $processed_data[$key] = $this->process_festival_items($value);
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
         * Process URL fields - only if they exist
         */
        private function process_url($url_value)
        {
            if (empty($url_value) || trim($url_value) === '') {
                return '';
            }
            return esc_url($url_value);
        }

        /**
         * Process image repeater fields - only existing images
         */
        private function process_image_repeater($images_data)
        {
            if (empty($images_data) || !is_array($images_data)) {
                return array();
            }

            $processed_images = array();
            foreach ($images_data as $image_item) {
                if (!empty($image_item['image'])) {
                    $image_url = $this->process_image($image_item['image']);
                    if (!empty($image_url)) {
                        $processed_images[] = $image_url;
                    }
                }
            }

            return $processed_images;
        }

        /**
         * Process steps repeater - only existing steps
         * FIXED: Ensures button text and URL are properly processed
         */
        private function process_steps_repeater($steps_data)
        {
            if (empty($steps_data) || !is_array($steps_data)) {
                return array();
            }

            $processed_steps = array();
            foreach ($steps_data as $step) {
                $processed_step = array();

                if (!empty($step['icon'])) {
                    $processed_step['icon'] = $this->process_image($step['icon']);
                }
                if (!empty($step['bg_class'])) {
                    $processed_step['bg_class'] = esc_attr($step['bg_class']);
                }
                if (!empty($step['heading'])) {
                    $processed_step['heading'] = esc_html($step['heading']);
                }
                if (!empty($step['description'])) {
                    $processed_step['description'] = esc_html($step['description']);
                }
                // FIXED: Process button text even if it's simple text
                if (!empty($step['cta_text']) && trim($step['cta_text']) !== '') {
                    $processed_step['cta_text'] = esc_html($step['cta_text']);
                }
                // FIXED: Process button URL even if it's simple URL
                if (!empty($step['cta_url']) && trim($step['cta_url']) !== '') {
                    $processed_step['cta_url'] = $this->process_url($step['cta_url']);
                }

                // Only add step if it has at least some content
                if (!empty($processed_step)) {
                    $processed_steps[] = $processed_step;
                }
            }

            return $processed_steps;
        }

        /**
         * Process festival items - only existing items
         * FIXED: Properly handles the festival items structure
         */
        private function process_festival_items($items_data)
        {
            if (empty($items_data) || !is_array($items_data)) {
                return array();
            }

            $processed_items = array();
            foreach ($items_data as $item) {
                $processed_item = array();

                if (!empty($item['image'])) {
                    $processed_item['image'] = $this->process_image($item['image']);
                }
                if (!empty($item['title']) && trim($item['title']) !== '') {
                    $processed_item['title'] = esc_html($item['title']);
                }
                if (!empty($item['description']) && trim($item['description']) !== '') {
                    $processed_item['description'] = esc_html($item['description']);
                }
                if (!empty($item['facebook_url']) && trim($item['facebook_url']) !== '') {
                    $processed_item['facebook_url'] = $this->process_url($item['facebook_url']);
                }
                if (!empty($item['twitter_url']) && trim($item['twitter_url']) !== '') {
                    $processed_item['twitter_url'] = $this->process_url($item['twitter_url']);
                }
                if (!empty($item['instagram_url']) && trim($item['instagram_url']) !== '') {
                    $processed_item['instagram_url'] = $this->process_url($item['instagram_url']);
                }

                // Only add item if it has at least image or title
                if (!empty($processed_item['image']) || !empty($processed_item['title'])) {
                    $processed_items[] = $processed_item;
                }
            }

            return $processed_items;
        }
    }

    // Initialize the data handler
    $data_handler = new HomepageDataHandler($target_page_id);

    // Extract all section data
    $hero_data = $data_handler->get_section_data('hero');
    $about_data = $data_handler->get_section_data('about');
    $event_data = $data_handler->get_section_data('event');
    $festival_data = $data_handler->get_section_data('festival');
    $testimonials_data = $data_handler->get_section_data('testimonials');
    // $affiliates_data = $data_handler->get_section_data('affiliates');
    $articles_data = $data_handler->get_section_data('articles');

    // Get testimonials from custom post type
    $all_reviews = class_exists('ReviewsPostType') ? ReviewsPostType::get_all_reviews() : array();

    // Set up articles query
    $articles_per_page = !empty($articles_data['number_of_posts']) ? intval($articles_data['number_of_posts']) : 3;
    $news_query_args = array(
        'post_type' => 'post',
        'posts_per_page' => $articles_per_page,
        'ignore_sticky_posts' => 1,
        'post_status' => 'publish'
    );

    if (!empty($articles_data['post_category']) && $articles_data['post_category'] !== 'all') {
        $news_query_args['category_name'] = $articles_data['post_category'];
    }

    $articles_query = new WP_Query($news_query_args);
?>

    <!-- HOMEPAGE HERO SECTION -->
    <?php if (!empty($hero_data)): ?>
        <section class="banner pt-10 pb-0 overflow-hidden" <?php if (!empty($hero_data['background_image'])): ?>style="background-image:url(<?php echo $hero_data['background_image']; ?>);" <?php endif; ?>>
            <div class="container">
                <div class="banner-in pt-6">
                    <div class="row align-items-end">
                        <div>
                            <div class="banner-content text-lg-start text-center" style="text-align: center !important;">
                                <div class="selector4" style="display: flex; justify-content: center;">
                                    <h1 class="ah-headline white">
                                        <?php if (!empty($hero_data['heading_text'])): ?>
                                            <span><?php echo $hero_data['heading_text']; ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($hero_data['animated_heading'])): ?>
                                            <span class="ah-words-wrapper white">
                                                <b class="is-visible textcap"><?php echo $hero_data['animated_heading']; ?></b>
                                                <b><?php echo $hero_data['animated_heading']; ?></b>
                                            </span>
                                        <?php endif; ?>
                                    </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="color-overlay"></div>
        </section>
    <?php endif; ?>
    <!--END HERO SECTION -->

    <!-- ABOUT-US SECTION -->
    <?php if (!empty($about_data)): ?>
        <section class="about-us about-before pt-12">
            <div class="container">
                <div class="about-image-box">
                    <div class="row d-flex align-items-center justify-content-between">
                        <div class="col-lg-5 pe-4">
                            <div class="about-content section-title text-lg-start text-center mb-4">
                                <?php if (!empty($about_data['background_title'])): ?>
                                    <h3 class="h-title"><?php echo $about_data['background_title']; ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($about_data['heading'])): ?>
                                    <h4 class="theme"><?php echo $about_data['heading']; ?></h4>
                                <?php endif; ?>
                                <?php if (!empty($about_data['sub_heading']) || !empty($about_data['animated_text'])): ?>
                                    <div class="selector4" style="display: flex; justify-content: center;">
                                        <h2 class="ah-headline">
                                            <?php if (!empty($about_data['sub_heading'])): ?>
                                                <span><?php echo $about_data['sub_heading']; ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($about_data['animated_text'])): ?>
                                                <span class="ah-words-wrapper white theme">
                                                    <b class="is-visible textcap"><?php echo $about_data['animated_text']; ?></b>
                                                    <b><?php echo $about_data['animated_text']; ?></b>
                                                </span>
                                            <?php endif; ?>
                                        </h2>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($about_data['description'])): ?>
                                    <p class="mb-4"><?php echo $about_data['description']; ?></p>
                                <?php endif; ?>
                                <?php if (!empty($about_data['cta_text']) && !empty($about_data['cta_url'])): ?>
                                    <a href="<?php echo $about_data['cta_url']; ?>" class="nir-btn">
                                        <?php echo $about_data['cta_text']; ?> <i class="fa fa-angle-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-7 ps-4">
                            <?php if (!empty($about_data['images'])): ?>
                                <div class="about-features" <?php if (!empty($about_data['background_image'])): ?>style="background-image: url('<?php echo $about_data['background_image']; ?>');" <?php endif; ?>>
                                    <div class="row align-items-center">
                                        <?php
                                        $images = $about_data['images'];
                                        $first_image = $images[0] ?? '';
                                        $remaining_images = array_slice($images, 1);
                                        ?>

                                        <?php if (!empty($first_image)): ?>
                                            <div class="col-lg-6 mb-4">
                                                <img src="<?php echo esc_url($first_image); ?>"
                                                    alt="<?php echo esc_attr($about_data['heading'] ?? ''); ?>">
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($remaining_images)): ?>
                                            <div class="col-lg-6">
                                                <?php foreach ($remaining_images as $index => $image_url): ?>
                                                    <?php if (!empty($image_url)): ?>
                                                        <img src="<?php echo esc_url($image_url); ?>"
                                                            alt="<?php echo esc_attr($about_data['heading'] ?? ''); ?>"
                                                            <?php echo ($index < count($remaining_images) - 1) ? 'class="mb-4"' : ''; ?>>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- EVENT SCHEDULE SECTION - FIXED BUTTON ISSUE -->
    <?php if (!empty($event_data)): ?>
        <section class="event-schedule pb-8 about-after">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-lg-offset-4">
                        <div class="about-content section-title text-lg-start text-center mb-4">
                            <?php if (!empty($event_data['background_title'])): ?>
                                <h3 class="h-title"><?php echo $event_data['background_title']; ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($event_data['heading'])): ?>
                                <h4 class="theme"><?php echo $event_data['heading']; ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($event_data['sub_heading']) || !empty($event_data['animated_text'])): ?>
                                <div class="selector4 justify-content-lg-between justify-content-center" style="display: flex;">
                                    <h2 class="ah-headline mb-0">
                                        <?php if (!empty($event_data['sub_heading'])): ?>
                                            <span><?php echo $event_data['sub_heading']; ?> </span>
                                        <?php endif; ?>
                                        <?php if (!empty($event_data['animated_text'])): ?>
                                            <span class="ah-words-wrapper white theme">
                                                <b class="is-visible textcap"><?php echo $event_data['animated_text']; ?></b>
                                                <b><?php echo $event_data['animated_text']; ?></b>
                                            </span>
                                        <?php endif; ?>
                                    </h2>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php if (!empty($event_data['steps'])): ?>
                    <div class="schedule-item">
                        <?php foreach ($event_data['steps'] as $step_index => $step): ?>
                            <div class="about-image-box bg-white mb-4">
                                <div class="row">
                                    <div class="col-lg-3 d-flex">
                                        <div class="about-content text-center text-lg-start<?php echo esc_attr($step['bg_class'] ?? 'bg-theme'); ?> w-100">
                                            <?php if (!empty($step['icon'])): ?>
                                                <img style="aspect-ratio: 16/9;"
                                                    src="<?php echo esc_url($step['icon']); ?>"
                                                    alt="<?php echo esc_attr($step['heading'] ?? ''); ?>"
                                                    class="object-fit-cover w-100 h-auto ">
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 d-flex">
                                        <div class="schedule-content text-lg-start text-center py-4" style="align-content: center;">
                                            <?php if (!empty($step['heading'])): ?>
                                                <h4 class="mb-1"><?php echo $step['heading']; ?></h4>
                                            <?php endif; ?>
                                            <?php if (!empty($step['description'])): ?>
                                                <p class="mb-3"><?php echo $step['description']; ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 d-flex">
                                        <div class="schedule-speaker d-lg-flex p-4 align-items-center text-center text-lg-start w-100 border-start">
                                            <!-- FIXED: Button will show if text exists, regardless of URL -->
                                            <?php if (!empty($step['cta_text'])): ?>
                                                <?php if (!empty($step['cta_url'])): ?>
                                                    <a href="<?php echo esc_url($step['cta_url']); ?>" class="nir-btn">
                                                        <?php echo $step['cta_text']; ?> <i class="fa fa-angle-right"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <span class="nir-btn disabled">
                                                        <?php echo $step['cta_text']; ?> <i class="fa fa-angle-right"></i>
                                                    </span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- FESTIVAL DATES & PRICING SECTION - PROPER STRUCTURE -->
    <?php if (!empty($festival_data)): ?>
        <section class="event-team" <?php if (!empty($festival_data['background_image'])): ?>style="background-image: url('<?php echo $festival_data['background_image']; ?>');" <?php endif; ?>>
            <div class="container">
                <div class="section-title mb-5 w-75 mx-auto text-center">
                    <?php if (!empty($festival_data['background_title'])): ?>
                        <h3 class="h-title"><?php echo $festival_data['background_title']; ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($festival_data['heading'])): ?>
                        <h4 class="theme"><?php echo $festival_data['heading']; ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($festival_data['sub_heading']) || !empty($festival_data['animated_text'])): ?>
                        <div class="selector4" style="display: flex; justify-content: center;">
                            <h2 class="ah-headline mb-0">
                                <?php if (!empty($festival_data['sub_heading'])): ?>
                                    <span><?php echo $festival_data['sub_heading']; ?></span>
                                <?php endif; ?>
                                <?php if (!empty($festival_data['animated_text'])): ?>
                                    <span class="ah-words-wrapper white theme">
                                        <b class="is-visible textcap"><?php echo $festival_data['animated_text']; ?></b>
                                        <b><?php echo $festival_data['animated_text']; ?></b>
                                    </span>
                                <?php endif; ?>
                            </h2>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- STRUCTURED FESTIVAL LAYOUT -->
                <?php
                // Convert festival_items to layout_items structure
                $layout_items = array();
                if (!empty($festival_data['festival_items']) && is_array($festival_data['festival_items'])) {
                    $items = $festival_data['festival_items'];

                    // Structure: Column 1 (single item), Column 2 (2 items), Column 3 (2 items), Column 4 (single item)
                    $layout_items = array(
                        'column_1' => isset($items[0]) ? $items[0] : array(),
                        'column_2' => array(
                            isset($items[1]) ? $items[1] : array(),
                            isset($items[2]) ? $items[2] : array()
                        ),
                        'column_3' => array(
                            isset($items[3]) ? $items[3] : array(),
                            isset($items[4]) ? $items[4] : array()
                        ),
                        'column_4' => isset($items[5]) ? $items[5] : array()
                    );
                }
                ?>

                <?php if (!empty($layout_items)): ?>
                    <div class="team-main">
                        <div class="row align-items-center">

                            <!-- COLUMN 1 - Single Large Item -->
                            <?php if (!empty($layout_items['column_1'])): ?>
                                <div class="col-lg-3 mb-4">
                                    <div class="team-list position-relative">
                                        <?php if (!empty($layout_items['column_1']['image'])): ?>
                                            <div class="team-image border-all p-2 bg-white">
                                                <img src="<?php echo esc_url($layout_items['column_1']['image']); ?>"
                                                    alt="<?php echo esc_attr($layout_items['column_1']['title'] ?? ''); ?>">
                                            </div>
                                        <?php endif; ?>
                                        <div class="team-content text-center p-4">
                                            <?php if (!empty($layout_items['column_1']['title'])): ?>
                                                <h4 class="mb-0 theme"><?php echo $layout_items['column_1']['title']; ?></h4>
                                            <?php endif; ?>
                                            <?php if (!empty($layout_items['column_1']['description'])): ?>
                                                <p class="mb-3 white"><?php echo $layout_items['column_1']['description']; ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($layout_items['column_1']['facebook_url']) || !empty($layout_items['column_1']['twitter_url']) || !empty($layout_items['column_1']['instagram_url'])): ?>
                                                <div class="social-links">
                                                    <ul>
                                                        <?php if (!empty($layout_items['column_1']['facebook_url'])): ?>
                                                            <li><a href="<?php echo esc_url($layout_items['column_1']['facebook_url']); ?>"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                                        <?php endif; ?>
                                                        <?php if (!empty($layout_items['column_1']['twitter_url'])): ?>
                                                            <li><a href="<?php echo esc_url($layout_items['column_1']['twitter_url']); ?>"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                                        <?php endif; ?>
                                                        <?php if (!empty($layout_items['column_1']['instagram_url'])): ?>
                                                            <li><a href="<?php echo esc_url($layout_items['column_1']['instagram_url']); ?>"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="overlay"></div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- COLUMNS 2 & 3 - Double Items Each -->
                            <?php foreach (array('column_2', 'column_3') as $column_key): ?>
                                <?php if (!empty($layout_items[$column_key]) && is_array($layout_items[$column_key])): ?>
                                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                                        <?php $column_items = $layout_items[$column_key]; ?>
                                        <?php foreach ($column_items as $index => $item): ?>
                                            <?php if (!empty($item) && (!empty($item['image']) || !empty($item['title']))): ?>
                                                <div class="team-list position-relative <?php echo ($index < 1) ? 'mb-4' : ''; ?>">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <div class="team-image border-all p-2 bg-white">
                                                            <img src="<?php echo esc_url($item['image']); ?>"
                                                                alt="<?php echo esc_attr($item['title'] ?? ''); ?>">
                                                        </div>
                                                    <?php endif; ?>
                                                    <div class="team-content text-center p-4">
                                                        <?php if (!empty($item['title'])): ?>
                                                            <h4 class="mb-0 theme"><?php echo $item['title']; ?></h4>
                                                        <?php endif; ?>
                                                        <?php if (!empty($item['description'])): ?>
                                                            <p class="mb-3 white"><?php echo $item['description']; ?></p>
                                                        <?php endif; ?>
                                                        <?php if (!empty($item['facebook_url']) || !empty($item['twitter_url']) || !empty($item['instagram_url'])): ?>
                                                            <div class="social-links">
                                                                <ul>
                                                                    <?php if (!empty($item['facebook_url'])): ?>
                                                                        <li><a href="<?php echo esc_url($item['facebook_url']); ?>"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($item['twitter_url'])): ?>
                                                                        <li><a href="<?php echo esc_url($item['twitter_url']); ?>"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                                                    <?php endif; ?>
                                                                    <?php if (!empty($item['instagram_url'])): ?>
                                                                        <li><a href="<?php echo esc_url($item['instagram_url']); ?>"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                                                    <?php endif; ?>
                                                                </ul>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="overlay"></div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>

                            <!-- COLUMN 4 - Single Large Item -->
                            <?php if (!empty($layout_items['column_4'])): ?>
                                <div class="col-lg-3 mb-4">
                                    <div class="team-list position-relative">
                                        <?php if (!empty($layout_items['column_4']['image'])): ?>
                                            <div class="team-image border-all p-2 bg-white">
                                                <img src="<?php echo esc_url($layout_items['column_4']['image']); ?>"
                                                    alt="<?php echo esc_attr($layout_items['column_4']['title'] ?? ''); ?>">
                                            </div>
                                        <?php endif; ?>
                                        <div class="team-content text-center p-4">
                                            <?php if (!empty($layout_items['column_4']['title'])): ?>
                                                <h4 class="mb-0 theme"><?php echo $layout_items['column_4']['title']; ?></h4>
                                            <?php endif; ?>
                                            <?php if (!empty($layout_items['column_4']['description'])): ?>
                                                <p class="mb-3 white"><?php echo $layout_items['column_4']['description']; ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($layout_items['column_4']['facebook_url']) || !empty($layout_items['column_4']['twitter_url']) || !empty($layout_items['column_4']['instagram_url'])): ?>
                                                <div class="social-links">
                                                    <ul>
                                                        <?php if (!empty($layout_items['column_4']['facebook_url'])): ?>
                                                            <li><a href="<?php echo esc_url($layout_items['column_4']['facebook_url']); ?>"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                                        <?php endif; ?>
                                                        <?php if (!empty($layout_items['column_4']['twitter_url'])): ?>
                                                            <li><a href="<?php echo esc_url($layout_items['column_4']['twitter_url']); ?>"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                                        <?php endif; ?>
                                                        <?php if (!empty($layout_items['column_4']['instagram_url'])): ?>
                                                            <li><a href="<?php echo esc_url($layout_items['column_4']['instagram_url']); ?>"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                                        <?php endif; ?>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="overlay"></div>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>

                        <!-- CTA BUTTON -->
                        <?php if (!empty($festival_data['cta_text']) && !empty($festival_data['cta_url'])): ?>
                            <div class="speaker-btn text-center">
                                <a href="<?php echo esc_url($festival_data['cta_url']); ?>" class="nir-btn">
                                    <?php echo $festival_data['cta_text']; ?> <i class="fa fa-angle-right"></i>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="white-overlay"></div>
        </section>
    <?php endif; ?>


    <!-- TESTIMONIALS SECTION -->
    <?php if (!empty($testimonials_data)): ?>
        <section class="event-testimonial pt-18 pb-7 bg-grey">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-lg-offset-4">
                        <div class="section-title text-center text-lg-start">
                            <?php if (!empty($testimonials_data['background_title'])): ?>
                                <h3 class="h-title"><?php echo esc_html($testimonials_data['background_title']); ?></h3>
                            <?php endif; ?>
                            <?php if (!empty($testimonials_data['heading'])): ?>
                                <h4 class="theme"><?php echo esc_html($testimonials_data['heading']); ?></h4>
                            <?php endif; ?>
                            <?php if (!empty($testimonials_data['sub_heading']) || !empty($testimonials_data['animated_text'])): ?>
                                <div class="selector4 justify-content-lg-between justify-content-center" style="display: flex;">
                                    <h2 class="ah-headline mb-0">
                                        <?php if (!empty($testimonials_data['sub_heading'])): ?>
                                            <span><?php echo esc_html($testimonials_data['sub_heading']); ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($testimonials_data['animated_text'])): ?>
                                            <span class="ah-words-wrapper white theme">
                                                <b class="is-visible textcap"><?php echo esc_html($testimonials_data['animated_text']); ?></b>
                                                <b><?php echo esc_html($testimonials_data['animated_text']); ?></b>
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
                            <?php if (!empty($all_reviews)): ?>
                                <?php foreach ($all_reviews as $index => $review): ?>
                                    <?php if (!empty($review['name']) || !empty($review['review_text'])): ?>
                                        <div class="col-sm-4 item">
                                            <div class="testimonial-item bg-white p-5">
                                                <div class="testi-details mb-4">
                                                    <i class="fa fa-quote-left fs-1"></i>
                                                    <?php if (!empty($review['review_text'])): ?>
                                                        <p class="m-0"><?php echo esc_html($review['review_text']); ?></p>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="author-info d-flex align-items-center">
                                                    <?php if (!empty($review['image'])):
                                                        $reviewer_image = wp_get_attachment_image_url($review['image'], 'thumbnail');
                                                        if ($reviewer_image): ?>
                                                            <img src="<?php echo esc_url($reviewer_image); ?>"
                                                                alt="<?php echo esc_attr($review['name']); ?>">
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                    <div class="author-title ms-3">
                                                        <?php if (!empty($review['name'])): ?>
                                                            <h5 class="m-0 theme"><?php echo esc_html($review['name']); ?></h5>
                                                        <?php endif; ?>
                                                        <?php if (!empty($review['position'])): ?>
                                                            <span><?php echo esc_html($review['position']); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($testimonials_data['right_image'])): ?>
                        <div class="col-lg-5 ps-lg-5">
                            <div class="testimonial-image">
                                <img src="<?php echo esc_url($testimonials_data['right_image']); ?>"
                                    alt="Testimonials"
                                    class="opacity-50">
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>


    <!-- STAY IN TUNE SECTION -->
    <?php if (!empty($articles_data)): ?>
        <section class="event-articles pb-8">
            <div class="container">
                <div class="section-title mb-5 w-75 mx-auto text-center">
                    <?php if (!empty($articles_data['background_title'])): ?>
                        <h3 class="h-title"><?php echo $articles_data['background_title']; ?></h3>
                    <?php endif; ?>
                    <?php if (!empty($articles_data['heading'])): ?>
                        <h4 class="theme"><?php echo $articles_data['heading']; ?></h4>
                    <?php endif; ?>
                    <?php if (!empty($articles_data['sub_heading']) || !empty($articles_data['animated_text'])): ?>
                        <div class="selector4" style="display: flex; justify-content: center;">
                            <h2 class="ah-headline mb-0">
                                <?php if (!empty($articles_data['sub_heading'])): ?>
                                    <span><?php echo $articles_data['sub_heading']; ?></span>
                                <?php endif; ?>
                                <?php if (!empty($articles_data['animated_text'])): ?>
                                    <span class="ah-words-wrapper white theme">
                                        <b class="is-visible textcap"><?php echo $articles_data['animated_text']; ?></b>
                                        <b><?php echo $articles_data['animated_text']; ?></b>
                                    </span>
                                <?php endif; ?>
                            </h2>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="recent-articles-inner">
                    <div class="row">
                        <?php if ($articles_query->have_posts()) : ?>
                            <?php while ($articles_query->have_posts()) : $articles_query->the_post(); ?>
                                <div class="col-lg-4 col-md-6 mb-4 d-flex">
                                    <div class="articles-item border-all bg-white overflow-hidden position-relative h-100 d-flex flex-column">
                                        <div class="articles-image">
                                            <?php if (has_post_thumbnail()) : ?>
                                                <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title_attribute(); ?>">
                                            <?php endif; ?>
                                            <div class="articles-cats position-absolute top-0 end-0 bg-theme p-1 px-2 white mt-2 me-3">
                                                <?php
                                                $categories = get_the_category();
                                                if (!empty($categories)) {
                                                    echo esc_html($categories[0]->name);
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="articles-content-main flex-grow-1 d-flex flex-column">
                                            <div class="articles-content p-4 pb-2 flex-grow-1">
                                                <h4>
                                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                                </h4>
                                                <a href="<?php the_permalink(); ?>" class="theme textupper small">Continue Reading</a>
                                            </div>
                                            <ul class="border-top d-block w-100 p-4 py-2 mt-auto">
                                                <li><?php echo get_the_date(); ?></li> |
                                                <li> <?php comments_number('No Comments', '1 Comment', '% Comments'); ?></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                            <?php wp_reset_postdata(); ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="testimonial-load-more text-center">
                <button id="load-more-btn" class="btn-load-more nir-btn">View More</button>
            </div>
        </section>
    <?php endif; ?>

    <?php
} else {
    // REGULAR PAGE CONTENT
    while (have_posts()) : the_post(); ?>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <h1 class="entry-title"><?php the_title(); ?></h1>
                        </header>
                        <div class="entry-content">
                            <?php
                            the_content();
                            wp_link_pages(array(
                                'before' => '<div class="page-links">' . esc_html__('Pages:', 'textdomain'),
                                'after'  => '</div>',
                            ));
                            ?>
                        </div>
                        <?php if (get_edit_post_link()) : ?>
                            <footer class="entry-footer">
                                <?php edit_post_link(
                                    sprintf(
                                        wp_kses(
                                            __('Edit <span class="screen-reader-text">%s</span>', 'textdomain'),
                                            array('span' => array('class' => array()))
                                        ),
                                        get_the_title()
                                    ),
                                    '<span class="edit-link">',
                                    '</span>'
                                ); ?>
                            </footer>
                        <?php endif; ?>
                    </article>
                </div>
            </div>
        </div>
<?php endwhile;
}

get_footer();
?>