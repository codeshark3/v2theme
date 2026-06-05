<?php
/**
 * Theme supports, editor, meta description, robots.txt.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'editor-styles' );
		add_theme_support( 'align-wide' );
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 60,
				'width'       => 200,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);
		add_editor_style( 'style.css' );
		register_nav_menus(
			array(
				'primary'        => __( 'Primary Menu', 'v2theme' ),
				'footer_tools'   => __( 'Footer Tools Menu', 'v2theme' ),
				'footer_blog'    => __( 'Footer Blog Menu', 'v2theme' ),
				'footer_company' => __( 'Footer Company Menu', 'v2theme' ),
			)
		);
	}
);

add_action(
	'enqueue_block_editor_assets',
	static function () {
		$script = <<<'JS'
wp.domReady(function () {
	if (!wp.blocks || !wp.blocks.registerBlockStyle) {
		return;
	}

	wp.blocks.registerBlockStyle('core/image', {
		name: 'post-feature',
		label: 'Post Feature',
	});
});
JS;
		wp_add_inline_script( 'wp-blocks', $script );
	}
);

add_action(
	'wp_head',
	static function () {
		if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || class_exists( 'AIOSEO\Plugin\AIOSEO' ) ) {
			return;
		}

		if ( is_singular() ) {
			$post = get_post();
			if ( ! ( $post instanceof WP_Post ) ) {
				return;
			}
			if ( has_excerpt( $post ) ) {
				$desc = wp_strip_all_tags( get_the_excerpt( $post ) );
			} else {
				$desc = wp_trim_words( wp_strip_all_tags( $post->post_content ), 25, '' );
			}
		} elseif ( is_home() || is_front_page() ) {
			$desc = __( 'Financial tips, guides, and tools to help young Ghanaians take control of their money.', 'v2theme' );
		} elseif ( is_category() ) {
			$desc = wp_strip_all_tags( (string) category_description() ) ?: get_bloginfo( 'description' );
		} else {
			$desc = get_bloginfo( 'description' );
		}

		$desc = trim( (string) $desc );
		if ( '' !== $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
	},
	1
);

add_filter(
	'robots_txt',
	static function ( $output ) {
		return "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\n";
	}
);
