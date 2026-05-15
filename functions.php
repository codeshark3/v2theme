<?php
/**
 * v2theme bootstrap.
 *
 * @package v2theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$v2theme_inc = get_template_directory() . '/inc/';

require_once $v2theme_inc . 'nav-walker.php';
require_once $v2theme_inc . 'theme-setup.php';
require_once $v2theme_inc . 'enqueue.php';
require_once $v2theme_inc . 'legal.php';
require_once $v2theme_inc . 'tools.php';
require_once $v2theme_inc . 'sources.php';
require_once $v2theme_inc . 'source-csv.php';
