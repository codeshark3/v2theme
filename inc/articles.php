<?php
/**
 * Article card helpers.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Category pill label and modifier class for article cards.
 *
 * @param int $post_id Post ID. Defaults to current post in loop.
 * @return array{term_name: string, badge_class: string, category_slug: string}
 */
function v2theme_get_article_card_badge( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	$badge = array(
		'term_name'      => __( 'Article', 'v2theme' ),
		'badge_class'    => 'article-card__badge--article',
		'category_slug'  => 'uncategorized',
	);

	$terms = get_the_category( $post_id );
	if ( empty( $terms ) ) {
		return $badge;
	}

	$primary_term = null;
	foreach ( $terms as $term_item ) {
		if ( 'uncategorized' !== $term_item->slug ) {
			$primary_term = $term_item;
			break;
		}
	}

	if ( ! $primary_term ) {
		$primary_term = $terms[0];
	}

	$badge['term_name']     = $primary_term->name;
	$badge['category_slug'] = $primary_term->slug;

	switch ( $primary_term->slug ) {
		case 'guides':
			$badge['badge_class'] = 'article-card__badge--guide';
			break;
		case 'explainers':
			$badge['badge_class'] = 'article-card__badge--explainer';
			break;
		case 'use-cases':
			$badge['badge_class'] = 'article-card__badge--use-case';
			break;
		case 'articles':
			$badge['badge_class'] = 'article-card__badge--article';
			break;
		case 'uncategorized':
			$badge['term_name']   = __( 'Article', 'v2theme' );
			$badge['badge_class'] = 'article-card__badge--article';
			break;
		default:
			$badge['badge_class'] = 'article-card__badge--tutorial';
			break;
	}

	return $badge;
}
