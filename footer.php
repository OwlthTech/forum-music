</main> <!-- Content end -->
<?php // get_sidebar(); 
?>
</div> <!-- Container end -->

<footer id="footer" role="contentinfo" class="pt-12 pb-7" style="background-image: url(<?php echo get_template_directory_uri(); ?>/assets/images/home-bg.png);">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-5 pe-lg-4">
                <div class="footer-about">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/FMF Logo_WHT.png" alt="">
                    <p class="mt-3 mb-3 white">
                        Discover educational adventures beyond the classroom with adjudicated music festivals across
                        California. Enjoy a customized, hassle-free itinerary to top destinations in and beyond the
                        state—for Band, Orchestra, Choir, Jazz, Dance, and more!
                    </p>

                    <div class="social-links">
                        <ul>
                            <li><a href="https://www.facebook.com/forummusicfestivals"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.instagram.com/forummusicfestivals"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="footer-links">
                    <h4 class="white mb-4">Quick link</h4>
                    <ul class="list">
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer',
                            'menu_class' => '',
                            'fallback_cb' => false
                        ));
                        ?>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="footer-links">
                    <h4 class="white mb-4">get In Touch</h4>
                    <p class="mb-3">Forum Music Festivals,</br> P.O. Box 3662, Fullerton, </br> CA. 92834-3662</p>
                    <div class="footer-contact d-flex align-items-center mb-3">
                        <i class="fa fa-phone white fs-4"></i>
                        <div class="footer-contact-content ps-3">
                            <h6 class="white mb-0" style="text-transform: lowercase;">1-888-76-FORUM (763-6786)</h6>
                            <small class="white">For Information</small>
                        </div>
                    </div>
                    <div class="footer-contact d-flex align-items-center">
                        <i class="fa fa-envelope white fs-4"></i>
                        <div class="footer-contact-content ps-3">
                            <h6 class="white mb-0" style="text-transform: lowercase;">office@forummusicfestivals.com</h6>
                            <small class="white">Email Address</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mb-5">
                <div class="footer-links">
                    <h4 class="white mb-4">Newsletter Sign-up</h4>
                    <div class="newsletter-form ">
                        <form action="#" method="get" accept-charset="utf-8" class="border-0">
                            <!-- <input type="text" placeholder="Email Address" class="w-100 mb-2">
                            <button class="nir-btn w-100">Subscribe</button> -->
                            <a href="http://eepurl.com/ivOB9A"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="nir-btn w-100 d-inline-block">
                                Subscribe Now
                            </a>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-5">
                <div class="footer-links">
                    <h4 class="white mb-4">Our Affiliates Include:</h4>
                    <ul class="list">
                        <li class="pb-2"><a href="about-us.html">SYTA (Student Youth Travel Association)</a></li>
                        <li class="pb-2"><a href="about-us.html">ASTA (American String Teachers Association)</a></li>
                        <li class="pb-2"><a href="about-us.html">NAfME (National Association for Music Education)</a></li>
                        <li class="pb-2"><a href="about-us.html">ACDA (American Choral Directors Association)</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-5">
                <div class="footer-links">
                    <h4 class="white mb-4"></h4>
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/validateperners.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <div class="theme-overlay opacity-80"></div>
</footer>

<div class="footer-copyright bg-theme1">
    <div class="container">
        <p class="m-0 white text-center py-3">Copyright ©2025 ForumMusicFestivals. All Rights Reserved Copyright</p>
    </div>
</div>
<!-- footer ends -->

<!-- Back to top start -->
<div id="back-to-top">
    <a href="#"></a>
</div>
<!-- Back to top ends -->

</div>
<?php wp_footer(); ?>
</body>

</html>