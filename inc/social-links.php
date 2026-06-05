<?php
/**
 * Central social profile links (Customizer + shared render).
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registered social networks (slug => label).
 *
 * @return array<string, string>
 */
function v2theme_get_social_networks() {
	return array(
		'facebook'  => __( 'Facebook', 'v2theme' ),
		'twitter'   => __( 'Twitter', 'v2theme' ),
		'instagram' => __( 'Instagram', 'v2theme' ),
		'linkedin'  => __( 'LinkedIn', 'v2theme' ),
		'youtube'   => __( 'YouTube', 'v2theme' ),
		'tiktok'    => __( 'TikTok', 'v2theme' ),
	);
}

/**
 * Social profiles with URLs set in the Customizer.
 *
 * @return array<int, array{slug: string, label: string, url: string}>
 */
function v2theme_get_social_links() {
	$links = array();

	foreach ( v2theme_get_social_networks() as $slug => $label ) {
		$url = trim( (string) get_theme_mod( 'social_' . $slug . '_url', '' ) );
		if ( '' === $url || '#' === $url ) {
			continue;
		}
		$links[] = array(
			'slug'  => $slug,
			'label' => $label,
			'url'   => $url,
		);
	}

	return apply_filters( 'v2theme_social_links', $links );
}

/**
 * Whether any social URL is configured.
 *
 * @return bool
 */
function v2theme_has_social_links() {
	return ! empty( v2theme_get_social_links() );
}

/**
 * Render a social icon SVG by network slug.
 *
 * @param string $slug Network slug.
 * @return void
 */
function v2theme_render_social_icon_svg( $slug ) {
	switch ( $slug ) {
		case 'facebook':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
			<?php
			break;
		case 'twitter':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"/></svg>
			<?php
			break;
		case 'instagram':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
			<?php
			break;
		case 'linkedin':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
			<?php
			break;
		case 'youtube':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6z"/></svg>
			<?php
			break;
		case 'tiktok':
			?>
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
			<?php
			break;
	}
}

/**
 * Render social link icons.
 *
 * @param array<string, string> $args {
 *     @type string $wrapper_class Optional wrapper element class.
 *     @type string $wrapper_tag   Wrapper tag. Default 'div'.
 *     @type string $link_class    Class on each anchor.
 * }
 * @return void
 */
function v2theme_render_social_links( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'wrapper_class' => '',
			'wrapper_tag'   => 'div',
			'link_class'    => '',
		)
	);

	$links = v2theme_get_social_links();
	if ( empty( $links ) ) {
		return;
	}

	$wrapper_tag = tag_escape( $args['wrapper_tag'] );
	$open        = '' !== $args['wrapper_class']
		? '<' . $wrapper_tag . ' class="' . esc_attr( $args['wrapper_class'] ) . '">'
		: '';
	$close       = '' !== $args['wrapper_class'] ? '</' . $wrapper_tag . '>' : '';

	if ( $open ) {
		echo $open; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built with esc_attr above.
	}

	foreach ( $links as $social ) {
		$link_class = $args['link_class'] ? ' class="' . esc_attr( $args['link_class'] ) . '"' : '';
		printf(
			'<a href="%1$s"%2$s aria-label="%3$s" target="_blank" rel="noopener noreferrer">',
			esc_url( $social['url'] ),
			$link_class, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			esc_attr( $social['label'] )
		);
		v2theme_render_social_icon_svg( $social['slug'] );
		echo '</a>';
	}

	if ( $close ) {
		echo $close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
