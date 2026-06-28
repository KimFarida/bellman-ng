<?php
/**
 * Security
 * Removes information-leaking defaults.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Remove WordPress version string from <head> and feeds
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Strip version query strings from enqueued assets
function bellman_remove_asset_versions( $src ) {
	if ( strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src',  'bellman_remove_asset_versions' );
add_filter( 'script_loader_src', 'bellman_remove_asset_versions' );

// Disable XML-RPC
add_filter( 'xmlrpc_enabled', '__return_false' );

// Remove X-Pingback header
function bellman_remove_pingback_header( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'bellman_remove_pingback_header' );

// Remove Really Simple Discovery (RSD) link
remove_action( 'wp_head', 'rsd_link' );

// Remove Windows Live Writer manifest link
remove_action( 'wp_head', 'wlwmanifest_link' );

// Remove shortlink
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Remove REST API link from head (still available, just not advertised)
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );

// Limit login error messages 
add_filter( 'login_errors', function() {
	return __( 'Incorrect username or password.', 'bellman-ng' );
} );

// Disable file editing from the admin panel
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

// Security headers
function bellman_security_headers( $headers ) {
	$headers['X-Content-Type-Options'] = 'nosniff';
	$headers['X-Frame-Options']        = 'SAMEORIGIN';
	$headers['Referrer-Policy']        = 'strict-origin-when-cross-origin';
	$headers['Permissions-Policy']     = 'geolocation=(), microphone=(), camera=()';
	return $headers;
}
add_filter( 'wp_headers', 'bellman_security_headers' );