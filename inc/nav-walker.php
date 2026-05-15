<?php
/**
 * Primary navigation walker and menu filters.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class V2Theme_Primary_Nav_Walker extends Walker_Nav_Menu {
	/**
	 * Parent menu item ID — used for submenu `id` / `aria-controls`.
	 *
	 * @var int
	 */
	protected $current_dropdown_parent_id = 0;

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== (int) $depth ) {
			parent::start_lvl( $output, $depth, $args );
			return;
		}
		$n      = isset( $args->item_spacing ) && 'discard' === $args->item_spacing ? '' : "\n";
		$indent = str_repeat( "\t", $depth );
		$mid    = (int) $this->current_dropdown_parent_id;
		$uid    = $mid ? ' id="nav-dropdown-menu-' . $mid . '"' : '';
		$output .= "{$n}{$indent}<ul{$uid} class=\"sub-menu nav-dropdown__menu\" role=\"menu\">{$n}";
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== (int) $depth ) {
			parent::end_lvl( $output, $depth, $args );
			return;
		}
		$n      = isset( $args->item_spacing ) && 'discard' === $args->item_spacing ? '' : "\n";
		$indent = str_repeat( "\t", $depth );
		$output .= "{$indent}</ul>{$n}";
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

		$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		$args        = apply_filters( 'nav_menu_item_args', $args, $item, $depth );
		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';

		$id_attr = apply_filters( 'nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth );
		$id_attr = $id_attr ? ' id="' . esc_attr( $id_attr ) . '"' : '';

		$output .= $indent . '<li' . $id_attr . $class_names . '>';

		$atts                 = array();
		$atts['title']        = ! empty( $item->attr_title ) ? $item->attr_title : '';
		$atts['target']       = ! empty( $item->target ) ? $item->target : '';
		$atts['rel']          = ! empty( $item->xfn ) ? $item->xfn : '';
		$atts['href']         = ! empty( $item->url ) ? $item->url : '';
		$atts['aria-current'] = $item->current ? 'page' : '';

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
				$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$is_primary   = isset( $args->theme_location ) && 'primary' === $args->theme_location;

		if ( $depth > 0 ) {
			$desc = ! empty( $item->description )
				? '<span class="nav-dropdown__item-desc">' . esc_html( $item->description ) . '</span>'
				: '';

			$icon_html = apply_filters( 'v2theme_nav_dropdown_item_icon', '', $item, $args, $depth );
			$icon_wrap = $icon_html ? '<span class="nav-dropdown__icon" aria-hidden="true">' . $icon_html . '</span>' : '';

			$item_output  = $args->before;
			$item_output .= '<a' . $attributes . ' class="nav-dropdown__item" role="menuitem">';
			$item_output .= '<span class="nav-dropdown__item-inner">';
			$item_output .= $icon_wrap;
			$item_output .= '<span class="nav-dropdown__item-body">';
			$item_output .= '<span class="nav-dropdown__item-label">' . $args->link_before . $title . $args->link_after . '</span>';
			$item_output .= $desc;
			$item_output .= '</span>';
			$item_output .= '</span>';
			$item_output .= '</a>';
			$item_output .= $args->after;
		} elseif ( $has_children && $is_primary ) {
			$this->current_dropdown_parent_id = (int) $item->ID;
			$controls_id                      = 'nav-dropdown-menu-' . (int) $item->ID;

			$link_atts = $atts;
			$lc        = 'nav-dropdown__link site-header__nav-link';
			if ( ! empty( $link_atts['class'] ) ) {
				$link_atts['class'] = $link_atts['class'] . ' ' . $lc;
			} else {
				$link_atts['class'] = $lc;
			}

			$attributes_link = '';
			foreach ( $link_atts as $attr => $value ) {
				if ( is_scalar( $value ) && '' !== $value && false !== $value ) {
					$value            = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes_link .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$sub_label = sprintf(
				/* translators: %s: parent menu item title */
				__( 'Open submenu: %s', 'v2theme' ),
				wp_strip_all_tags( $title )
			);

			$item_output  = $args->before;
			$item_output .= '<span class="nav-dropdown__bar">';
			$item_output .= '<a' . $attributes_link . '>';
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</a>';
			$item_output .= '<button type="button" class="nav-dropdown__chevron-btn" data-nav-dropdown-toggle aria-expanded="false" aria-haspopup="true" aria-controls="' . esc_attr( $controls_id ) . '" aria-label="' . esc_attr( $sub_label ) . '">';
			$item_output .= '<svg class="nav-dropdown__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
			$item_output .= '</button>';
			$item_output .= '</span>';
			$item_output .= $args->after;
		} else {
			$item_output  = $args->before;
			$item_output .= '<a' . $attributes . ' class="site-header__nav-link">';
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</a>';
			$item_output .= $args->after;
		}

		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
	}
}

add_filter(
	'nav_menu_css_class',
	static function ( $classes, $item, $args, $depth ) {
		if ( isset( $args->theme_location ) && 'primary' === $args->theme_location && 0 === (int) $depth && in_array( 'menu-item-has-children', $classes, true ) ) {
			$classes[] = 'nav-dropdown';
		}
		return $classes;
	},
	10,
	4
);
