<?php
/**
 * Theme setup: supports, nav menus, image sizes, content width.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bellman_setup() {
	load_theme_textdomain( 'bellman-ng', BELLMAN_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// Image sizes
	add_image_size( 'bellman-hero',      1440, 810,  true );  // 16:9 hero
	add_image_size( 'bellman-featured',  800,  533,  true );  // 3:2 featured card
	add_image_size( 'bellman-card',      600,  400,  true );  // 3:2 grid card
	add_image_size( 'bellman-thumbnail', 300,  200,  true );  // small card
	add_image_size( 'bellman-author',    120,  120,  true );  // author avatar

	// Nav menus
	register_nav_menus( [
		'primary'  => __( 'Primary Navigation', 'bellman-ng' ),
		'footer'   => __( 'Footer Navigation', 'bellman-ng' ),
		'social'   => __( 'Social Links', 'bellman-ng' ),
		'sections' => __( 'Section Strips', 'bellman-ng' ),
	] );
}
add_action( 'after_setup_theme', 'bellman_setup' );

// Global content width
if ( ! isset( $content_width ) ) {
	$content_width = 1200;
}

// Custom author profile fields for social links
function bellman_author_fields( $fields ) {
	$fields['twitter']  = __( 'Twitter / X URL', 'bellman-ng' );
	$fields['linkedin'] = __( 'LinkedIn URL', 'bellman-ng' );
	$fields['role']     = __( 'Editorial Role / Beat', 'bellman-ng' );
	return $fields;
}
add_filter( 'user_contactmethods', 'bellman_author_fields' );