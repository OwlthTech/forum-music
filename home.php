<?php

/**
 * The template for displaying blog archive (home.php)
 * This is used when you have a static front page set
 */
get_header();
?>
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
<?php get_footer(); ?>