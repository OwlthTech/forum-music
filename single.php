<?php

/**
 * Single Post Template - Clean Version
 * Template for displaying single blog posts without static defaults
 */

get_header();

/**
 * Single Blog Data Handler Class
 */
class SingleBlogDataHandler
{
    private $post_id;

    public function __construct($post_id)
    {
        $this->post_id = $post_id;
    }

    /**
     * Get blog settings from schema
     */
    public function get_blog_settings()
    {
        // The universal handler creates meta keys based on schema class name
        $possible_meta_keys = array(
            '_singleblog_blog_display_section',
            '_single-blog_blog_display_section',
            '_post_blog_display_section',
            '_blog_display_section'
        );

        foreach ($possible_meta_keys as $meta_key) {
            $settings_data = get_post_meta($this->post_id, $meta_key, true);
            if (!empty($settings_data) && is_array($settings_data)) {
                return $this->process_blog_settings($settings_data);
            }
        }

        return array();
    }

    /**
     * Process blog settings data
     */
    private function process_blog_settings($settings_data)
    {
        $processed_data = array();

        foreach ($settings_data as $key => $value) {
            if (empty($value) && $value !== '0') continue;

            switch ($key) {
                case 'hero_background_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;
                case 'show_author_box':
                    $processed_data[$key] = (bool)$value;
                    break;
                default:
                    $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                    break;
            }
        }

        return $processed_data;
    }

    /**
     * Process image fields - handles both ID and URL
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
     * Get hero background - ONLY from schema
     */
    public function get_hero_background()
    {
        $settings = $this->get_blog_settings();

        if (!empty($settings['hero_background_image'])) {
            return $settings['hero_background_image'];
        }

        return '';
    }

    /**
     * Get custom excerpt from schema if available
     */
    public function get_custom_excerpt()
    {
        $settings = $this->get_blog_settings();
        return !empty($settings['custom_excerpt']) ? $settings['custom_excerpt'] : '';
    }

    /**
     * Should show author box based on schema setting
     */
    public function should_show_author_box()
    {
        $settings = $this->get_blog_settings();
        return !empty($settings['show_author_box']);
    }
}

// Get the current post data
if (have_posts()) :
    while (have_posts()) : the_post();

        // Initialize data handler
        $blog_handler = new SingleBlogDataHandler(get_the_ID());

        // Get post data
        $post_id = get_the_ID();
        $post_title = get_the_title();
        $post_content = get_the_content();
        $post_date = get_the_date('F j, Y');
        $post_author = get_the_author();
        $author_avatar = get_avatar_url(get_the_author_meta('ID'));
        $author_bio = get_the_author_meta('description');
        $featured_image = get_the_post_thumbnail_url($post_id, 'full');

        // Get schema-based data
        $hero_background = $blog_handler->get_hero_background();
        $custom_excerpt = $blog_handler->get_custom_excerpt();
        $show_author_box = $blog_handler->should_show_author_box();

        // Use custom excerpt if available, otherwise WordPress excerpt
        $page_excerpt = !empty($custom_excerpt) ? $custom_excerpt : get_the_excerpt();

        // Get previous and next posts
        $prev_post = get_previous_post();
        $next_post = get_next_post();

        // Get categories
        $categories = get_the_category();
?>

        <!-- BreadCrumb Starts -->
        <section class="breadcrumb-main" <?php if (!empty($hero_background)): ?>style="background-image:url(<?php echo esc_url($hero_background); ?>);" <?php endif; ?>>
            <div class="breadcrumb-outer">
                <div class="container">
                    <div class="breadcrumb-content text-center pt-14 pb-2">
                        <h2 class="mb-0 white"><?php echo esc_html($post_title); ?></h2>
                    </div>
                </div>
            </div>
            <?php if (!empty($hero_background)): ?>
                <div class="bread-overlay"></div>
            <?php endif; ?>
        </section>
        <!-- BreadCrumb Ends -->

        <!-- blog starts -->
        <section class="blog pt-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="blog-single">

                            <!-- Display excerpt only if it exists -->
                            <?php if (!empty($page_excerpt)): ?>
                                <p class="mb-2 text-start"><?php echo esc_html($page_excerpt); ?></p>
                            <?php endif; ?>

                            <!-- Display featured image only if it exists -->
                            <?php if (!empty($featured_image)): ?>
                                <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo esc_attr($post_title); ?>" class="mb-4 w-100">
                            <?php endif; ?>

                            <!-- Post Content -->
                            <div class="post-content mb-7 text-start">
                                <?php
                                // Process the content and maintain formatting
                                $processed_content = apply_filters('the_content', $post_content);
                                echo $processed_content;
                                ?>
                            </div>

                            <div class="blog-wrapper">

                                <!-- Author detail - Only show if schema says to show it AND author bio exists -->
                                <?php if ($show_author_box && !empty($author_bio)): ?>
                                    <div class="blog-author mb-7 bg-grey border-all p-4 pb-2">
                                        <div class="blog-author-item">
                                            <div class="row d-flex justify-content-between align-items-center text-center text-lg-start">
                                                <?php if (!empty($author_avatar)): ?>
                                                    <div class="col-lg-2 mb-2">
                                                        <div class="blog-thumb">
                                                            <img src="<?php echo esc_url($author_avatar); ?>" alt="<?php echo esc_attr($post_author); ?>">
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="<?php echo !empty($author_avatar) ? 'col-lg-10' : 'col-lg-12'; ?> mb-2">
                                                    <h5 class="mb-1"><?php echo esc_html($post_author); ?></h5>
                                                    <p class="m-0"><?php echo esc_html($author_bio); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <!-- blog next prev - Only show if prev/next posts exist -->
                                <?php if ($prev_post || $next_post): ?>
                                    <div class="blog-next row mb-4 d-flex align-items-center justify-content-between">
                                        <?php if ($prev_post) : ?>
                                            <a href="<?php echo get_permalink($prev_post->ID); ?>" class="d-block border-end col-6">
                                                <div class="prev ps-4">
                                                    <i class="fa fa-arrow-left"></i>
                                                    <p class="m-0 fs-5">Previous</p>
                                                    <p class="m-0 theme1 fw-bold text-truncate"><?php echo esc_html($prev_post->post_title); ?></p>
                                                </div>
                                            </a>
                                        <?php else : ?>
                                            <div class="col-6"></div>
                                        <?php endif; ?>

                                        <?php if ($next_post) : ?>
                                            <a href="<?php echo get_permalink($next_post->ID); ?>" class="d-block col-6">
                                                <div class="next d-flex flex-column align-items-end pe-4">
                                                    <div class="d-flex align-items-center">
                                                        <p class="m-0 me-2 text-end fs-5">
                                                            Next
                                                            <br>
                                                            <span class="fs-6 theme1 fw-bold d-block text-truncate d-block"><?php echo esc_html($next_post->post_title); ?></span>
                                                        </p>
                                                        <i class="fa fa-arrow-right"></i>
                                                    </div>
                                                </div>
                                            </a>
                                        <?php else : ?>
                                            <div class="col-6"></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- blog Ends -->

<?php
    endwhile;
endif;
?>

<?php get_footer(); ?>