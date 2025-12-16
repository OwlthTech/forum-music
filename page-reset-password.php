<?php
get_header();
?>

<!-- BreadCrumb Starts -->
<section class="breadcrumb-main pb-3" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/home-bg.png);">
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center pt-12 pb-1">
                <h1 class="mb-1 white">Reset Password</h1>
            </div>
        </div>
    </div>
    <div class="bread-overlay"></div>
</section>
<!-- BreadCrumb Ends -->

<!-- Main Content Area -->
<div class="my-account-wrapper">
    <?php
    // Check if we have page content (like shortcode)
    if (have_posts()) :
        while (have_posts()) : the_post();
            // This will render the shortcode [mus_reset_password_form] automatically
            the_content();
        endwhile;
    else :
        // Fallback: render shortcode directly
        echo do_shortcode('[mus_reset_password_form]');
    endif;
    ?>
</div>

<?php get_footer(); ?>