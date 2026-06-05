<?php
/**
 * All-in-One WP Migration export exclusions.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Exclude dev-only theme paths from AI1WM exports.
 *
 * @param array<int, string> $excluded Paths to skip.
 * @return array<int, string>
 */
function v2theme_ai1wm_exclude_theme_paths( $excluded ) {
	$theme = get_template_directory();
	$dirs  = array( 'node_modules', '.git', 'dist', '.tmp' );

	foreach ( $dirs as $dir ) {
		$path = $theme . DIRECTORY_SEPARATOR . $dir;
		if ( is_dir( $path ) ) {
			$excluded[] = $path;
		}
	}

	return $excluded;
}
add_filter( 'ai1wm_exclude_themes_from_export', 'v2theme_ai1wm_exclude_theme_paths' );
