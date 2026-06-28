<?php
/**
 * Bellman NG — Theme bootstrap
 * Loads all modular inc/ files. Keep this file thin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BELLMAN_VERSION', '1.2.0' );
define( 'BELLMAN_DIR', get_template_directory() );
define( 'BELLMAN_URI', get_template_directory_uri() );

$bellman_includes = [
	'/inc/theme-setup.php',
	'/inc/enqueue.php',
	'/inc/widgets.php',
	'/inc/custom-meta.php',
	'/inc/template-tags.php',
	'/inc/seo.php',
	'/inc/security.php',
	'/inc/live-blog.php',
];

foreach ( $bellman_includes as $file ) {
	require_once BELLMAN_DIR . $file;
}