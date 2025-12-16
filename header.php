<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" />

    <!-- Start of  Zendesk Widget script -->
    <script id="ze-snippet" src="https://static.zdassets.com/ekr/snippet.js?key=4868a16c-4ce8-48d1-b1a8-b3a82bd58e24"> </script>
    <!-- End of  Zendesk Widget script -->

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="wrapper" class="hfeed">
        <!-- header starts -->
        <header class="main_header_area">
            <!-- Navigation Bar -->
            <div class="header_menu" id="header_menu">
                <nav class="navbar navbar-default">
                    <div class="container">
                        <div class="navbar-flex d-flex align-items-center justify-content-between w-100 pb-2 pt-2">
                            <!-- Brand and toggle get grouped for better mobile display -->
                            <div class="navbar-header">
                                <a class="navbar-brand" href="<?php echo esc_url(home_url()); ?>">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-white.png" alt="image">
                                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="image">
                                </a>
                            </div>
                            <!-- Collect the nav links, forms, and other content for toggling -->
                            <div class="navbar-collapse1 d-flex align-items-center" id="bs-example-navbar-collapse-1">
                                <?php
                                wp_nav_menu(array(
                                    'theme_location' => 'primary-menu',
                                    'container' => false,
                                    'menu_class' => 'nav navbar-nav',
                                    'menu_id' => 'responsive-menu',
                                    'fallback_cb' => 'wp_page_menu',
                                    'walker' => new Custom_Walker_Nav_Menu(), // Custom walker for dropdown
                                    'items_wrap' => '<ul id="%1$s" class="%2$s">%3$s</ul>', // Removed search bar
                                ));
                                ?>
                                <div class="register-login">
                                    <?php
                                    if (is_user_logged_in()) {
                                        $profile_url = esc_url(home_url('/my-account/'));
                                        $profile_label = 'My Account';
                                    } else {
                                        $profile_url = esc_url(home_url('/login/'));
                                        $profile_label = 'Login / Register';
                                    }
                                    ?>
                                    <a href="<?php echo $profile_url; ?>" class="nir-btn white" title="<?php echo $profile_label; ?>">
                                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/user.png" alt="User Icon" style="width:32px; height:32px;">
                                    </a>
                                </div>


                                <div id="slicknav-mobile"></div>
                            </div>
                        </div>
                        <!-- /.container-fluid -->
                </nav>
            </div>
            <!-- Navigation Bar Ends -->
        </header>
        <!-- header ends -->

        <!-- Container start -->
        <div id="container">
            <!-- Content start -->
            <main id="content" role="main">