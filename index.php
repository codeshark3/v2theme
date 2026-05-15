<?php
/**
 * The main template file
 */

get_header(); ?>

<div class="container" style="padding-top: 8rem; padding-bottom: 5rem; min-height: 50vh;">
    <main id="primary" class="site-main">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                get_template_part( 'template-parts/content', get_post_type() );
            endwhile;

            the_posts_navigation();
        else :
            echo '<p>No content found.</p>';
        endif;
        ?>
    </main>
</div>

<?php
get_footer();
