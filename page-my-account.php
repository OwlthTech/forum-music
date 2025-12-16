<?php

/**
 * Template Name: My Account
 * 
 * Custom page template for My Account functionality
 */

get_header();

// Get current user data for breadcrumb display
$current_user = wp_get_current_user();
$user_display_name = '';
$user_email = '';
$is_logged_in = is_user_logged_in();

if ($is_logged_in) {
    $user_display_name = $current_user->display_name ?: $current_user->user_login;
    $user_email = $current_user->user_email;
}
?>

<!-- BreadCrumb Starts -->
<section class="breadcrumb-main pb-3" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/home-bg.png);">
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center pt-5 pb-1">
                <h5 class="theme mb-0">Forum Music Festival</h5>
                <h1 class="mb-3 white">My Account</h1>

                <!-- ✅ ADDED: User Information in Breadcrumb -->
                <?php if ($is_logged_in): ?>
                    <div class="user-breadcrumb-info">
                        <h6 class="white mb-1">
                            <i class="fas fa-user me-2"></i>
                            <?php echo esc_html($user_display_name); ?>
                        </h6>
                        <p class="white opacity-75 mb-0">
                            <i class="fas fa-envelope me-2"></i>
                            <?php echo esc_html($user_email); ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="user-breadcrumb-info">
                        <p class="white opacity-75 mb-0">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Please log in to access your account
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="bread-overlay"></div>
</section>
<!-- BreadCrumb Ends -->

<!-- Main Content Area -->
<div class="my-account-wrapper">
    <?php
    // Check if user is logged in
    if ($is_logged_in) {
        // Check if we have page content (like shortcode)
        if (have_posts()) :
            while (have_posts()) : the_post();
                // This will render the shortcode [mus_my_account] automatically
                the_content();
            endwhile;
        else :
            // Fallback: render shortcode directly
            echo do_shortcode('[mus_my_account]');
        endif;
    } else {
        // If user is not logged in, show login form
        echo '<div class="container"><div class="alert alert-info text-center">You must be logged in to view your account.</div></div>';
        echo do_shortcode('[mus_login_form]');
    }
    ?>
</div>

<?php get_footer(); ?>