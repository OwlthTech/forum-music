<?php

/**
 * Template for rendering Testimonials Page - With Load More Functionality
 * Template Name: Testimonials
 */

get_header();

// Get page settings from current page (testimonials page)
$page_id = get_the_ID();
$breadcrumb_data = get_post_meta($page_id, '_testimonials_breadcrumb_section', true);
$hero_data = get_post_meta($page_id, '_testimonials_testimonials_hero_section', true);

// Process data only if it exists - FIXED VERSION
function process_page_data($data)
{
    if (!is_array($data) || empty($data)) return array();

    $processed = array();
    foreach ($data as $key => $value) {
        if (empty($value) && $value !== '0') continue;

        if ($key === 'background_image') {
            if (is_numeric($value)) {
                $image_url = wp_get_attachment_image_url($value, 'full');
                if ($image_url) $processed[$key] = esc_url($image_url);
            } elseif (filter_var($value, FILTER_VALIDATE_URL)) {
                $processed[$key] = esc_url($value);
            }
        } else {
            $processed[$key] = esc_html($value);
        }
    }
    return $processed;
}

$breadcrumb_processed = process_page_data($breadcrumb_data);
$hero_processed = process_page_data($hero_data);

// Get all reviews from Reviews CPT using correct class name
$all_reviews = ReviewsPostType::get_all_reviews();

// Set initial display count
$initial_display = 6; // Show 6 testimonials initially
$load_more_count = 3; // Load 3 more each time

?>

<!-- BREADCRUMB SECTION - FIXED -->
<?php if (!empty($breadcrumb_processed)): ?>
    <section class="breadcrumb-main" <?php if (!empty($breadcrumb_processed['background_image'])): ?>style="background-image:url(<?php echo $breadcrumb_processed['background_image']; ?>);" <?php endif; ?>>
        <div class="breadcrumb-outer">
            <div class="container">
                <div class="breadcrumb-content text-center pt-14 pb-2">
                    <?php if (!empty($breadcrumb_processed['page_title'])): ?>
                        <h1 class="mb-0 white"><?php echo $breadcrumb_processed['page_title']; ?></h1>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="bread-overlay"></div>
    </section>
<?php endif; ?>

<!-- TESTIMONIALS HERO SECTION -->
<section class="event-testimonial pb-8">
    <div class="container">

        <!-- Section Headers - FIXED -->
        <?php if (!empty($hero_processed)): ?>
            <div class="section-title text-center mb-5 w-75 mx-auto">
                <?php if (!empty($hero_processed['main_title'])): ?>
                    <h3 class="h-title"><?php echo $hero_processed['main_title']; ?></h3>
                <?php endif; ?>
                <?php if (!empty($hero_processed['theme_title'])): ?>
                    <h4 class="theme"><?php echo $hero_processed['theme_title']; ?></h4>
                <?php endif; ?>
                <?php if (!empty($hero_processed['animated_text_prefix']) || !empty($hero_processed['animated_word'])): ?>
                    <div class="selector4" style="display: flex; justify-content: center;">
                        <h2 class="ah-headline mb-0">
                            <?php if (!empty($hero_processed['animated_text_prefix'])): ?>
                                <span><?php echo $hero_processed['animated_text_prefix']; ?> </span>
                            <?php endif; ?>
                            <?php if (!empty($hero_processed['animated_word'])): ?>
                                <span class="ah-words-wrapper white theme">
                                    <b class="is-visible textcap"><?php echo $hero_processed['animated_word']; ?></b>
                                    <b><?php echo $hero_processed['animated_word']; ?></b>
                                </span>
                            <?php endif; ?>
                        </h2>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Testimonials Display with Equal Heights -->
        <?php if (!empty($all_reviews)): ?>
            <div class="testimonial-item">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="testimonials-container">
                    <?php
                    $displayed_count = 0;
                    foreach ($all_reviews as $index => $review):
                        if (!empty($review['name']) || !empty($review['review_text'])):
                            $displayed_count++;
                            $is_hidden = $displayed_count > $initial_display ? 'style="display: none;"' : '';
                    ?>
                            <div class="col testimonial-item-wrapper" <?php echo $is_hidden; ?>>
                                <div class="testi-list text-center p-4 py-5 border-all d-flex flex-column h-100">
                                    <i class="fa fa-quote-right display-2 grey mb-3"></i>

                                    <?php if (!empty($review['review_text'])): ?>
                                        <p class="flex-grow-1 mb-4"><?php echo esc_html($review['review_text']); ?></p>
                                    <?php endif; ?>

                                    <div class="author-info mt-auto">
                                        <div class="author-title">
                                            <?php if (!empty($review['name'])): ?>
                                                <h6 class="m-0 theme mb-1"><?php echo esc_html($review['name']); ?></h6>
                                            <?php endif; ?>
                                            <?php if (!empty($review['position'])): ?>
                                                <span class="text-muted small"><?php echo esc_html($review['position']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </div>
            </div>

            <!-- Load More Button - Enhanced with Logic -->
            <?php if (!empty($hero_processed['button_text']) && count($all_reviews) > $initial_display): ?>
                <div class="testimonial-load-more text-center mt-5">
                    <button id="load-more-btn" class="btn-load-more nir-btn"
                        data-loaded="<?php echo $initial_display; ?>"
                        data-total="<?php echo count($all_reviews); ?>"
                        data-load-count="<?php echo $load_more_count; ?>">
                        <?php echo $hero_processed['button_text']; ?>
                    </button>
                </div>
            <?php endif; ?>

        <?php endif; ?>
    </div>
</section>


<!-- JavaScript for Load More Functionality -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loadMoreBtn = document.getElementById('load-more-btn');

        if (!loadMoreBtn) return;

        const container = document.getElementById('testimonials-container');
        const hiddenItems = container.querySelectorAll('.testimonial-item-wrapper[style*="display: none"]');

        let currentLoaded = parseInt(loadMoreBtn.getAttribute('data-loaded'));
        const totalItems = parseInt(loadMoreBtn.getAttribute('data-total'));
        const loadCount = parseInt(loadMoreBtn.getAttribute('data-load-count'));

        // Initialize visible items with animation
        const initialItems = container.querySelectorAll('.testimonial-item-wrapper:not([style*="display: none"])');
        initialItems.forEach((item, index) => {
            setTimeout(() => {
                item.classList.add('loaded');
            }, index * 100);
        });

        loadMoreBtn.addEventListener('click', function() {
            // Add loading state
            loadMoreBtn.classList.add('loading');
            loadMoreBtn.disabled = true;
            loadMoreBtn.innerHTML = '<span class="spinner"></span>Loading...';

            // Simulate loading delay for better UX
            setTimeout(() => {
                const hiddenItems = container.querySelectorAll('.testimonial-item-wrapper[style*="display: none"]');
                const itemsToShow = Array.from(hiddenItems).slice(0, loadCount);

                itemsToShow.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.display = 'block';
                        // Trigger animation
                        setTimeout(() => {
                            item.classList.add('loaded');
                        }, 50);
                    }, index * 150);
                });

                currentLoaded += itemsToShow.length;
                const remaining = totalItems - currentLoaded;

                // Remove loading state
                loadMoreBtn.classList.remove('loading');
                loadMoreBtn.disabled = false;

                if (remaining > 0) {
                    loadMoreBtn.innerHTML = `<?php echo $hero_processed['button_text'] ?? 'Load More'; ?> `;
                } else {
                    loadMoreBtn.style.display = 'none';
                }

            }, 800); // 800ms loading delay
        });

        // Update button text on load
        const remaining = totalItems - currentLoaded;
        if (remaining <= 0) {
            loadMoreBtn.style.display = 'none';
        }
    });
</script>

<?php get_footer(); ?>