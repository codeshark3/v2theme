<?php
/**
 * Template Name: Tools Page
 */

get_header();
?>

<section class="tools-section">
	<div class="tools-section__container container">
		<div class="section-header text-center">
			<h1 class="section-header__title"><?php the_title(); ?></h1>
			<p class="section-header__description">
				<?php esc_html_e( 'Use practical calculators and planners to make better money decisions.', 'v2theme' ); ?>
			</p>
		</div>

		<?php v2theme_render_tools_grid(); ?>
	</div>
</section>

<?php
get_footer();
