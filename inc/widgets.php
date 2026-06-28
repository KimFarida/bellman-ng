<?php
/**
 * Register widget areas (sidebars).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bellman_register_sidebars() {
	$shared = [
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="widget__title">',
		'after_title'   => '</h3>',
	];

	register_sidebar( array_merge( $shared, [
		'name'        => __( 'Main Sidebar', 'bellman-ng' ),
		'id'          => 'sidebar-main',
		'description' => __( 'Appears on homepage and archive pages.', 'bellman-ng' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name'        => __( 'Article Sidebar', 'bellman-ng' ),
		'id'          => 'sidebar-article',
		'description' => __( 'Appears alongside single articles.', 'bellman-ng' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name'        => __( 'Footer — Column 1', 'bellman-ng' ),
		'id'          => 'footer-1',
		'description' => __( 'First footer widget column.', 'bellman-ng' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name'        => __( 'Footer — Column 2', 'bellman-ng' ),
		'id'          => 'footer-2',
		'description' => __( 'Second footer widget column.', 'bellman-ng' ),
	] ) );

	register_sidebar( array_merge( $shared, [
		'name'        => __( 'Footer — Column 3', 'bellman-ng' ),
		'id'          => 'footer-3',
		'description' => __( 'Third footer widget column.', 'bellman-ng' ),
	] ) );
}
add_action( 'widgets_init', 'bellman_register_sidebars' );