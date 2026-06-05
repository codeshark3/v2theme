<?php
/**
 * Share-current-article helpers (distinct from site profile social links).
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post URL and title for sharing.
 *
 * @param int $post_id Post ID. Defaults to current post.
 * @return array{url: string, title: string}
 */
function v2theme_get_article_share_data( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	return array(
		'url'   => (string) get_permalink( $post_id ),
		'title' => (string) get_the_title( $post_id ),
	);
}

/**
 * Platform share URLs for a post.
 *
 * @param int $post_id Post ID.
 * @return array<int, array{slug: string, label: string, url: string}>
 */
function v2theme_get_article_share_links( $post_id = 0 ) {
	$data       = v2theme_get_article_share_data( $post_id );
	$permalink  = $data['url'];
	$encoded    = rawurlencode( $permalink );
	$encoded_tx = rawurlencode( $data['title'] );

	$links = array(
		array(
			'slug'  => 'facebook',
			'label' => __( 'Facebook', 'v2theme' ),
			'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $encoded,
		),
		array(
			'slug'  => 'twitter',
			'label' => __( 'Twitter', 'v2theme' ),
			'url'   => 'https://twitter.com/intent/tweet?url=' . $encoded . '&text=' . $encoded_tx,
		),
		array(
			'slug'  => 'linkedin',
			'label' => __( 'LinkedIn', 'v2theme' ),
			'url'   => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $encoded,
		),
	);

	return apply_filters( 'v2theme_article_share_links', $links, $post_id );
}

/**
 * Render article share buttons.
 *
 * @param array<string, mixed> $args {
 *     @type int    $post_id       Post ID.
 *     @type string $wrapper_class Wrapper class.
 *     @type string $link_class    Link/button class.
 * }
 * @return void
 */
function v2theme_render_article_share_buttons( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'post_id'       => 0,
			'wrapper_class' => 'article-detail__share-buttons',
			'link_class'    => 'btn btn--outline article-detail__share-btn',
		)
	);

	$links = v2theme_get_article_share_links( (int) $args['post_id'] );
	if ( empty( $links ) ) {
		return;
	}

	printf( '<div class="%s">', esc_attr( $args['wrapper_class'] ) );

	foreach ( $links as $link ) {
		printf(
			'<a href="%1$s" class="%2$s" target="_blank" rel="noopener noreferrer">',
			esc_url( $link['url'] ),
			esc_attr( $args['link_class'] )
		);
		if ( function_exists( 'v2theme_render_social_icon_svg' ) ) {
			v2theme_render_social_icon_svg( $link['slug'] );
		}
		echo esc_html( $link['label'] );
		echo '</a>';
	}

	echo '</div>';
}
