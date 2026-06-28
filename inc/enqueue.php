<?php
/**
 * Enqueue styles and scripts.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bellman_enqueue_assets() {
	$v = BELLMAN_VERSION;
	$u = BELLMAN_URI;

	// Google Fonts — Playfair Display, Lora, Inter
	wp_enqueue_style(
		'bellman-google-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Lora:ital,wght@0,400;0,600;1,400&family=Playfair+Display:ital,wght@0,700;0,800;1,700&display=swap',
		[],
		null
	);

	// CSS files — order matters
	$styles = [
		'bellman-variables'  => '/assets/css/variables.css',
		'bellman-reset'      => '/assets/css/reset.css',
		'bellman-typography' => '/assets/css/typography.css',
		'bellman-layout'     => '/assets/css/layout.css',
		'bellman-header'     => '/assets/css/header.css',
		'bellman-components' => '/assets/css/components.css',
		'bellman-article'    => '/assets/css/article.css',
		'bellman-responsive' => '/assets/css/responsive.css',
	];

	$prev = 'bellman-google-fonts';
	foreach ( $styles as $handle => $path ) {
		wp_enqueue_style( $handle, $u . $path, [ $prev ], $v );
		$prev = $handle;
	}

	// Main JS
	wp_enqueue_script(
		'bellman-main',
		$u . '/assets/js/main.js',
		[],
		$v,
		true
	);

	// Scripts only on single posts
	if ( is_single() ) {
		wp_enqueue_script(
			'bellman-reading-progress',
			$u . '/assets/js/reading-progress.js',
			[],
			$v,
			true
		);
		wp_enqueue_script(
			'bellman-audio-reader',
			$u . '/assets/js/audio-reader.js',
			[],
			$v,
			true
		);
	}

	// Live blog auto-refresh — only on live blog posts
	if ( is_single() && get_post_meta( get_the_ID(), 'bellman_live_blog_active', true ) ) {
		wp_enqueue_script(
			'bellman-live-blog',
			$u . '/assets/js/live-blog.js',
			[],
			$v,
			true
		);
		wp_localize_script( 'bellman-live-blog', 'bellmanLiveBlog', [
			'postId'      => get_the_ID(),
			'restUrl'     => esc_url_raw( rest_url( 'bellman/v1/live-entries/' ) ),
			'nonce'       => wp_create_nonce( 'wp_rest' ),
			'refreshRate' => 60000,
		] );
	}

	// Comments reply script
	if ( is_singular() && comments_open() ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'bellman_enqueue_assets' );

function bellman_enqueue_admin_assets( $hook ) {
	if ( ! in_array( $hook, [ 'post.php', 'post-new.php' ], true ) ) {
		return;
	}
	wp_enqueue_style( 'bellman-admin', BELLMAN_URI . '/assets/css/admin.css', [], BELLMAN_VERSION );
}
add_action( 'admin_enqueue_scripts', 'bellman_enqueue_admin_assets' );

// Remove emoji scripts — not needed for a news theme
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );