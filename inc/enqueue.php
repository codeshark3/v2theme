<?php
/**
 * Front-end and editor asset enqueue.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$version = wp_get_theme()->get( 'Version' );
		$script  = '/assets/js/header-nav.min.js';
		if ( ! file_exists( get_template_directory() . $script ) ) {
			$script = '/assets/js/header-nav.js';
		}
		wp_enqueue_style( 'v2theme-style', get_stylesheet_uri(), array(), $version );
		wp_enqueue_script(
			'v2theme-header-nav',
			get_template_directory_uri() . $script,
			array(),
			$version,
			true
		);
		wp_enqueue_script(
			'v2theme-blog-filters',
			get_template_directory_uri() . '/assets/js/blog-filters.js',
			array(),
			$version,
			true
		);

		if ( is_singular( 'post' ) ) {
			wp_enqueue_script(
				'v2theme-article-share',
				get_template_directory_uri() . '/assets/js/article-share.js',
				array(),
				$version,
				true
			);
		}
	}
);

/**
 * Reduce third-party frontend asset load on pages that do not need forms.
 *
 * @return void
 */
function v2theme_optimize_third_party_assets() {
	if ( is_admin() ) {
		return;
	}

	if ( is_page_template( 'page-contact.php' ) || is_page( 'contact' ) ) {
		return;
	}

	$post = get_post();
	$has_contact_form = false;
	if ( $post instanceof WP_Post ) {
		$content          = (string) $post->post_content;
		$has_contact_form = has_shortcode( $content, 'contact-form-7' ) || has_shortcode( $content, 'convertkit' );
	}
	if ( $has_contact_form ) {
		return;
	}

	wp_dequeue_style( 'contact-form-7' );
	wp_dequeue_script( 'contact-form-7' );
	wp_dequeue_style( 'convertkit-frontend' );
	wp_dequeue_style( 'convertkit-admin-quicktags' );
}
add_action( 'wp_enqueue_scripts', 'v2theme_optimize_third_party_assets', 100 );
