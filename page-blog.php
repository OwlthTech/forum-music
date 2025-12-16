<?php

/**
 * Blog Page Template - NO DEFAULTS VERSION
 * Only shows content that is actually set - no fallback values
 */

get_header();

// Get current page for consistent URL building
$current_page_id = get_the_ID();
$current_page_url = get_permalink($current_page_id);

/**
 * Blog Data Handler Class - No Defaults
 */
class BlogDataHandler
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
        $meta_key = '_blog_' . $section_name;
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
                case 'author_image':
                    $processed_data[$key] = $this->process_image($value);
                    break;

                case 'facebook_url':
                case 'twitter_url':
                case 'instagram_url':
                case 'linkedin_url':
                    if (filter_var($value, FILTER_VALIDATE_URL)) {
                        $processed_data[$key] = esc_url($value);
                    }
                    break;

                case 'show_sidebar':
                case 'show_post_meta':
                case 'show_category_tags':
                case 'show_search_widget':
                case 'show_author_widget':
                case 'show_categories_widget':
                case 'show_post_counts':
                case 'show_recent_posts':
                case 'show_social_widget':
                    $processed_data[$key] = (bool)$value;
                    break;

                case 'posts_per_page':
                case 'grid_columns':
                case 'recent_posts_count':
                    $processed_data[$key] = intval($value);
                    break;

                default:
                    $processed_data[$key] = is_string($value) ? esc_html($value) : $value;
                    break;
            }
        }

        return $processed_data;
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
$data_handler = new BlogDataHandler($current_page_id);

// Extract section data (only if exists)
$hero_data = $data_handler->get_section_data('hero_section');
$layout_data = $data_handler->get_section_data('layout_settings');
$search_widget_data = $data_handler->get_section_data('search_widget');
$author_widget_data = $data_handler->get_section_data('author_widget');
$categories_widget_data = $data_handler->get_section_data('categories_widget');
$recent_posts_widget_data = $data_handler->get_section_data('recent_posts_widget');
$social_widget_data = $data_handler->get_section_data('social_widget');

// Query parameters
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$search_query = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
$category_filter = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

// Build WordPress query with dynamic settings
$posts_per_page = !empty($layout_data['posts_per_page']) ? $layout_data['posts_per_page'] : 6;

$args = array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => $posts_per_page,
    'paged' => $paged,
    'ignore_sticky_posts' => 1
);

if (!empty($search_query)) {
    $args['s'] = $search_query;
}

if ($category_filter > 0) {
    $args['cat'] = $category_filter;
}

$blog_query = new WP_Query($args);

// Calculate classes based on actual settings
$grid_columns = !empty($layout_data['grid_columns']) ? $layout_data['grid_columns'] : '2';
$column_class = 'col-lg-6'; // Default
switch ($grid_columns) {
    case '1':
        $column_class = 'col-12';
        break;
    case '2':
        $column_class = 'col-lg-6';
        break;
    case '3':
        $column_class = 'col-lg-4';
        break;
}

$show_sidebar = !empty($layout_data['show_sidebar']);
$sidebar_position = !empty($layout_data['sidebar_position']) ? $layout_data['sidebar_position'] : 'right';

$content_class = $show_sidebar ? 'col-lg-8' : 'col-12';
$content_class .= $sidebar_position === 'left' ? ' order-2' : '';
if ($show_sidebar) {
    $content_class .= $sidebar_position === 'right' ? ' pe-lg-4' : ' ps-lg-4';
}

$sidebar_class = 'col-lg-4' . ($sidebar_position === 'left' ? ' order-1 pe-lg-4' : ' ps-lg-4');

// SINGLE REUSABLE SIDEBAR FUNCTION - NO DEFAULTS
function render_blog_sidebar()
{
    global $current_page_url, $search_query, $category_filter,
        $search_widget_data, $author_widget_data, $categories_widget_data,
        $recent_posts_widget_data, $social_widget_data;

?>
    <div class="sidebar-sticky">
        <div class="list-sidebar">

            <!-- Search Widget -->
            <?php if (!empty($search_widget_data['show_search_widget'])): ?>
                <div class="subscribe-form overflow-hidden position-relative mb-4">
                    <form method="GET" action="<?php echo esc_url($current_page_url); ?>">
                        <?php if ($category_filter > 0): ?>
                            <input type="hidden" name="cat" value="<?php echo esc_attr($category_filter); ?>">
                        <?php endif; ?>
                        <input type="text" name="s"
                            placeholder="<?php echo !empty($search_widget_data['search_placeholder']) ? esc_attr($search_widget_data['search_placeholder']) : 'Search...'; ?>"
                            value="<?php echo esc_attr($search_query); ?>">
                        <input type="submit" class="nir-btn bordernone position-absolute end-0" value="Search">
                    </form>
                </div>
            <?php endif; ?>

            <!-- Author Widget -->
            <?php if (!empty($author_widget_data['show_author_widget'])): ?>
                <div class="author-news mb-4 bg-grey p-5 text-center">
                    <div class="author-news-content">
                        <?php if (!empty($author_widget_data['author_image'])): ?>
                            <div class="author-thumb mb-3">
                                <img src="<?php echo esc_url($author_widget_data['author_image']); ?>"
                                    alt="<?php echo !empty($author_widget_data['author_name']) ? esc_attr($author_widget_data['author_name']) : 'Author'; ?>">
                            </div>
                        <?php endif; ?>
                        <div class="author-content">
                            <?php if (!empty($author_widget_data['author_greeting'])): ?>
                                <h5 class="title mb-1"><?php echo $author_widget_data['author_greeting']; ?></h5>
                            <?php endif; ?>
                            <?php if (!empty($author_widget_data['author_bio'])): ?>
                                <p class="mb-3"><?php echo $author_widget_data['author_bio']; ?></p>
                            <?php endif; ?>

                            <!-- Social Links in Author Widget -->
                            <?php if (
                                !empty($social_widget_data['show_social_widget']) &&
                                (!empty($social_widget_data['facebook_url']) || !empty($social_widget_data['twitter_url']) ||
                                    !empty($social_widget_data['instagram_url']) || !empty($social_widget_data['linkedin_url']))
                            ): ?>
                                <div class="social-links">
                                    <ul>
                                        <?php if (!empty($social_widget_data['facebook_url'])): ?>
                                            <li><a href="<?php echo $social_widget_data['facebook_url']; ?>"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                                        <?php endif; ?>
                                        <?php if (!empty($social_widget_data['twitter_url'])): ?>
                                            <li><a href="<?php echo $social_widget_data['twitter_url']; ?>"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                                        <?php endif; ?>
                                        <?php if (!empty($social_widget_data['instagram_url'])): ?>
                                            <li><a href="<?php echo $social_widget_data['instagram_url']; ?>"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                                        <?php endif; ?>
                                        <?php if (!empty($social_widget_data['linkedin_url'])): ?>
                                            <li><a href="<?php echo $social_widget_data['linkedin_url']; ?>"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Categories Widget -->
            <?php if (!empty($categories_widget_data['show_categories_widget'])): ?>
                <div class="sidebar-item mb-4 bg-grey p-4">
                    <?php if (!empty($categories_widget_data['categories_title'])): ?>
                        <h5 class="bg-white p-3"><?php echo $categories_widget_data['categories_title']; ?></h5>
                    <?php endif; ?>
                    <ul class="sidebar-category">
                        <li<?php echo ($category_filter == 0) ? ' class="active"' : ''; ?>>
                            <a href="<?php echo esc_url($current_page_url); ?>">All</a>
                            </li>
                            <?php
                            $categories = get_categories();
                            foreach ($categories as $category) {
                                $active_class = ($category_filter == $category->term_id) ? ' class="active"' : '';
                                $post_count = !empty($categories_widget_data['show_post_counts']) ? ' (' . $category->count . ')' : '';

                                // Build category URL with search preservation
                                $params = array('cat' => $category->term_id);
                                if (!empty($search_query)) {
                                    $params['s'] = $search_query;
                                }
                                $category_url = add_query_arg($params, $current_page_url);

                                echo '<li' . $active_class . '><a href="' . esc_url($category_url) . '">' .
                                    esc_html($category->name . $post_count) . '</a></li>';
                            }
                            ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Recent Posts Widget -->
            <?php if (!empty($recent_posts_widget_data['show_recent_posts'])): ?>
                <div class="sidebar-item mb-4 bg-grey p-4">
                    <?php if (!empty($recent_posts_widget_data['recent_posts_title'])): ?>
                        <h5 class="bg-white p-3"><?php echo $recent_posts_widget_data['recent_posts_title']; ?></h5>
                    <?php endif; ?>
                    <?php
                    $recent_count = !empty($recent_posts_widget_data['recent_posts_count']) ? $recent_posts_widget_data['recent_posts_count'] : 4;
                    $recent_posts = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => $recent_count,
                        'ignore_sticky_posts' => 1,
                        'post_status' => 'publish'
                    ));

                    if ($recent_posts->have_posts()) :
                        $post_count = 0;
                        while ($recent_posts->have_posts()) : $recent_posts->the_post();
                            $post_count++;
                            $is_last = ($post_count == $recent_posts->post_count);
                            $border_class = $is_last ? '' : ' border-b pb-2 mb-2';

                            $recent_image = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                    ?>
                            <article class="post<?php echo $border_class; ?>">
                                <div class="s-content d-flex align-items-center">
                                    <?php if ($recent_image): ?>
                                        <div class="sidebar-image w-25 me-3 overflow-hidden" style="width: 80px; height: 60px; min-width: 80px;">
                                            <a href="<?php the_permalink(); ?>">
                                                <img src="<?php echo esc_url($recent_image); ?>"
                                                    alt="<?php the_title_attribute(); ?>"
                                                    class="img-fluid w-100 h-100"
                                                    style="object-fit: cover;"
                                                    loading="lazy">
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="content-list <?php echo $recent_image ? 'w-75' : 'w-100'; ?>">
                                        <h6 class="mb-1">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h6>
                                        <div class="date"><?php echo get_the_date('j M Y'); ?></div>
                                    </div>
                                </div>
                            </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>
            <?php endif; ?>

            <!-- Standalone Social Media Widget -->
            <?php if (
                !empty($social_widget_data['show_social_widget']) && empty($author_widget_data['show_author_widget']) &&
                (!empty($social_widget_data['facebook_url']) || !empty($social_widget_data['twitter_url']) ||
                    !empty($social_widget_data['instagram_url']) || !empty($social_widget_data['linkedin_url']))
            ): ?>
                <div class="sidebar-item bg-grey p-4 pb-3">
                    <?php if (!empty($social_widget_data['social_title'])): ?>
                        <h5 class="bg-white p-3"><?php echo $social_widget_data['social_title']; ?></h5>
                    <?php endif; ?>
                    <div class="social-links mt-2">
                        <ul class="row">
                            <?php if (!empty($social_widget_data['facebook_url'])): ?>
                                <li class="mb-1 col-6">
                                    <a href="<?php echo $social_widget_data['facebook_url']; ?>" class="w-100 h-100 p-1 px-3 text-start bg-theme white">
                                        <i class="fab fa-facebook" aria-hidden="true"></i> Facebook
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if (!empty($social_widget_data['twitter_url'])): ?>
                                <li class="mb-1 col-6"><a href="<?php echo $social_widget_data['twitter_url']; ?>" class="w-100 h-100 p-1 px-3 text-start bg-theme white"><i class="fab fa-twitter" aria-hidden="true"></i> Twitter</a></li>
                            <?php endif; ?>
                            <?php if (!empty($social_widget_data['instagram_url'])): ?>
                                <li class="mb-1 col-6"><a href="<?php echo $social_widget_data['instagram_url']; ?>" class="w-100 h-100 p-1 px-3 text-start bg-theme white"><i class="fab fa-instagram" aria-hidden="true"></i> Instagram</a></li>
                            <?php endif; ?>
                            <?php if (!empty($social_widget_data['linkedin_url'])): ?>
                                <li class="mb-1 col-6"><a href="<?php echo $social_widget_data['linkedin_url']; ?>" class="w-100 h-100 p-1 px-3 text-start bg-theme white"><i class="fab fa-linkedin" aria-hidden="true"></i> Linkedin</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
<?php
}
?>

<!-- BREADCRUMB SECTION -->
<?php if (!empty($hero_data)): ?>
    <section class="breadcrumb-main" <?php if (!empty($hero_data['background_image'])): ?>style="background-image:url(<?php echo $hero_data['background_image']; ?>);" <?php endif; ?>>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center pt-14 pb-2">
                    <?php if (!empty($hero_data['page_title'])): ?>
                        <h1 class="mb-0 white"><?php echo $hero_data['page_title']; ?></h1>
                    <?php endif; ?>

                    <?php if (!empty($search_query)): ?>
                        <p class="mt-2">Search results for: "<?php echo esc_html($search_query); ?>"</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="bread-overlay"></div>
    </section>
<?php endif; ?>

<!-- BLOG SECTION -->
<section class="blog pt-12">
    <div class="container">
        <div class="row">

            <!-- Left Sidebar -->
            <?php if ($show_sidebar && $sidebar_position === 'left'): ?>
                <div class="<?php echo esc_attr($sidebar_class); ?>">
                    <?php render_blog_sidebar(); ?>
                </div>
            <?php endif; ?>

            <div class="<?php echo esc_attr($content_class); ?>">
                <div class="listing-inner">
                    <div class="row">
                        <?php if ($blog_query->have_posts()) : ?>
                            <?php while ($blog_query->have_posts()) : $blog_query->the_post(); ?>
                                <?php
                                $post_id = get_the_ID();
                                $post_title = get_the_title();
                                $post_date = get_the_date('F j, Y');
                                $featured_image = get_the_post_thumbnail_url($post_id, 'medium');
                                $post_permalink = get_permalink();
                                $comments_count = get_comments_number();

                                // Get category info
                                $categories = get_the_category($post_id);
                                $first_category = !empty($categories) ? $categories[0]->name : 'Uncategorized';
                                ?>

                                <div class="<?php echo esc_attr($column_class); ?> col-md-6 mb-4">
                                    <div class="articles-item border-all bg-white overflow-hidden position-relative">
                                        <?php if ($featured_image): ?>
                                            <div class="articles-image">
                                                <img src="<?php echo esc_url($featured_image); ?>"
                                                    alt="<?php echo esc_attr($post_title); ?>"
                                                    class="img-fluid w-100"
                                                    loading="lazy"
                                                    style="height: 200px; object-fit: cover;">
                                                <?php if (!empty($layout_data['show_category_tags'])): ?>
                                                    <div class="articles-cats position-absolute top-0 end-0 bg-theme p-1 px-2 white mt-2 me-3">
                                                        <?php echo esc_html($first_category); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="articles-content-main">
                                            <div class="articles-content p-4 pb-2">
                                                <h4><a href="<?php echo esc_url($post_permalink); ?>"><?php echo esc_html($post_title); ?></a></h4>
                                                <a href="<?php echo esc_url($post_permalink); ?>" class="theme textupper small">
                                                    <?php echo !empty($layout_data['read_more_text']) ? esc_html($layout_data['read_more_text']) : 'Read More'; ?>
                                                </a>
                                            </div>
                                            <?php if (!empty($layout_data['show_post_meta'])): ?>
                                                <ul class="border-top d-block w-100 p-4 py-2">
                                                    <li><?php echo esc_html($post_date); ?></li> |
                                                    <li><?php echo $comments_count > 0 ? $comments_count . ' Comments' : 'No Comments'; ?></li>
                                                </ul>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                            <?php endwhile; ?>
                        <?php else : ?>
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <h3>No posts found</h3>
                                    <p>Sorry, no blog posts match your criteria. Please try a different search or category.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if ($blog_query->max_num_pages > 1) : ?>
                        <div class="pagination-main text-center">
                            <ul class="pagination">
                                <?php
                                $pagination_args = array(
                                    'total' => $blog_query->max_num_pages,
                                    'current' => $paged,
                                    'prev_text' => '<i class="fa fa-angle-double-left" aria-hidden="true"></i>',
                                    'next_text' => '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                                    'type' => 'array'
                                );

                                if (!empty($search_query) || $category_filter > 0) {
                                    $pagination_args['add_args'] = array();
                                    if (!empty($search_query)) {
                                        $pagination_args['add_args']['s'] = $search_query;
                                    }
                                    if ($category_filter > 0) {
                                        $pagination_args['add_args']['cat'] = $category_filter;
                                    }
                                }

                                $pagination_links = paginate_links($pagination_args);

                                if ($pagination_links) {
                                    foreach ($pagination_links as $link) {
                                        $active_class = (strpos($link, 'current') !== false) ? ' class="active"' : '';
                                        echo '<li' . $active_class . '>' . $link . '</li>';
                                    }
                                }
                                ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Sidebar -->
            <?php if ($show_sidebar && $sidebar_position === 'right'): ?>
                <div class="<?php echo esc_attr($sidebar_class); ?>">
                    <?php render_blog_sidebar(); ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>

<?php
wp_reset_postdata();
get_footer();
?>