<?php

get_header();
?>

<!-- BreadCrumb Starts -->
<section class="breadcrumb-main pb-3" style="background-image:url(<?php echo get_template_directory_uri(); ?>/assets/images/home-bg.png);">
    <div class="breadcrumb-outer">
        <div class="container">
            <div class="breadcrumb-content text-center pt-5 pb-1">
                <h1 class="mb-1 white">Create An Account</h1>
            </div>
        </div>
    </div>
    <div class="bread-overlay"></div>
</section>
<!-- BreadCrumb Ends -->

<!-- Main Content Area -->
<div class="registration-wrapper">
    <?php
    // Store redirect URL in session if passed in URL
    if (isset($_GET['redirect_to']) && !empty($_GET['redirect_to'])) {
        $_SESSION['redirect_url'] = esc_url_raw($_GET['redirect_to']);
    }

    // Check if user is already logged in
    if (is_user_logged_in()) {
        echo '<div class="container"><div class="alert alert-info text-center">You are already logged in. <a href="' . wp_logout_url() . '">Logout</a></div></div>';
    } else {
        // Check if we have page content (like shortcode)
        if (have_posts()) :
            while (have_posts()) : the_post();
                // This will render the shortcode [mus_registration_form] automatically
                the_content();
            endwhile;
        else :
            // Fallback: render shortcode directly
            echo do_shortcode('[    ]');
        endif;
    }
    ?>
</div>

<?php get_footer(); ?>