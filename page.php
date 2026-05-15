<?php
/**
 * Default page template — outputs editor content (shortcodes, blocks, etc.)
 */

get_header();
?>

<div class="container" style="padding-top: 8rem; padding-bottom: 5rem; min-height: 50vh;">
	<main id="primary" class="site-main">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-default' ); ?>>
				<header class="page-default__header">
					<?php the_title( '<h1 class="page-default__title">', '</h1>' ); ?>
				</header>
				<div class="page-default__content prose">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<nav class="page-default__pages" aria-label="' . esc_attr__( 'Page', 'v2theme' ) . '">',
							'after'  => '</nav>',
						)
					);

					if ( function_exists( 'v2theme_is_legal_page' ) && v2theme_is_legal_page() ) {
						v2theme_render_legal_enquiries_block();
					}
					?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</main>
</div>

<?php
get_footer();
