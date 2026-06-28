<?php
/**
 * Reusable template helper functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Estimated reading time in minutes.
 */
function bellman_reading_time( $post_id = null ) {
	$post    = get_post( $post_id );
	$content = wp_strip_all_tags( $post->post_content );
	$words   = str_word_count( $content );
	$minutes = (int) ceil( $words / 200 ); // 200 wpm is the standard average adult reading speed
	return max( 1, $minutes );
}

/**
 * Output a formatted reading time string.
 */
function bellman_the_reading_time( $post_id = null ) {
	$minutes = bellman_reading_time( $post_id );
	printf(
		'<span class="reading-time">%s</span>',
		esc_html(
			sprintf(
				/* translators: %d: number of minutes */
				_n( '%d min read', '%d min read', $minutes, 'bellman-ng' ),
				$minutes
			)
		)
	);
}

/**
 * Primary category for a post (first assigned category).
 */
function bellman_get_primary_category( $post_id = null ) {
	$cats = get_the_category( $post_id );
	return ! empty( $cats ) ? $cats[0] : null;
}

/**
 * Linked category pill badge.
 */
function bellman_category_pill( $post_id = null ) {
	$cat = bellman_get_primary_category( $post_id );
	if ( ! $cat ) {
		return;
	}
	printf(
		'<a href="%s" class="category-pill">%s</a>',
		esc_url( get_category_link( $cat->term_id ) ),
		esc_html( $cat->name )
	);
}

/**
 * Author social links from user meta.
 */
function bellman_author_social( $user_id = null ) {
	if ( ! $user_id ) {
		$user_id = get_the_author_meta( 'ID' );
	}
	$links = [];
	$twitter  = get_user_meta( $user_id, 'twitter', true );
	$linkedin = get_user_meta( $user_id, 'linkedin', true );

	if ( $twitter ) {
		$links[] = sprintf(
			'<a href="%s" class="author-social__link author-social__link--twitter" rel="noopener noreferrer" target="_blank" aria-label="Twitter">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.742l7.727-8.843L1.254 2.25H8.08l4.261 5.636 5.902-5.636zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
			</a>',
			esc_url( $twitter )
		);
	}
	if ( $linkedin ) {
		$links[] = sprintf(
			'<a href="%s" class="author-social__link author-social__link--linkedin" rel="noopener noreferrer" target="_blank" aria-label="LinkedIn">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
			</a>',
			esc_url( $linkedin )
		);
	}
	return $links;
}

/**
 * Breadcrumb trail for single posts and archives.
 */
function bellman_breadcrumb() {
	echo '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'bellman-ng' ) . '">';
	echo '<ol class="breadcrumb__list">';
	echo '<li class="breadcrumb__item"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'bellman-ng' ) . '</a></li>';

	if ( is_single() ) {
		$cat = bellman_get_primary_category();
		if ( $cat ) {
			echo '<li class="breadcrumb__item"><a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a></li>';
		}
		echo '<li class="breadcrumb__item breadcrumb__item--current" aria-current="page">' . esc_html( get_the_title() ) . '</li>';
	} elseif ( is_category() ) {
		echo '<li class="breadcrumb__item breadcrumb__item--current" aria-current="page">' . esc_html( single_cat_title( '', false ) ) . '</li>';
	} elseif ( is_author() ) {
		echo '<li class="breadcrumb__item breadcrumb__item--current" aria-current="page">' . esc_html( get_the_author() ) . '</li>';
	}

	echo '</ol>';
	echo '</nav>';
}

/**
 * Find the byte offset immediately after the Nth closing </p> tag.
 * Returns false when content has fewer than N paragraphs.
 */
function bellman_find_nth_paragraph_offset( $content, $n ) {
	$offset = 0;
	for ( $i = 0; $i < $n; $i++ ) {
		$pos = strpos( $content, '</p>', $offset );
		if ( false === $pos ) {
			return false;
		}
		$offset = $pos + 4;
	}
	return $offset;
}

/**
 * Inject an ad block after the 3rd paragraph in post content.
 */
function bellman_inject_ad_after_paragraph( $content ) {
	if ( ! is_single() || is_admin() ) {
		return $content;
	}
	$ad = bellman_get_ad_slot( 'in-article' );
	if ( ! $ad ) {
		return $content;
	}
	$offset = bellman_find_nth_paragraph_offset( $content, 3 );
	if ( false === $offset ) {
		return $content;
	}
	return substr( $content, 0, $offset ) . $ad . substr( $content, $offset );
}
add_filter( 'the_content', 'bellman_inject_ad_after_paragraph' );

/**
 * Inject newsletter signup after the 7th paragraph.
 */
function bellman_inject_newsletter_after_paragraph( $content ) {
	if ( ! is_single() || is_admin() ) {
		return $content;
	}
	$offset = bellman_find_nth_paragraph_offset( $content, 7 );
	if ( false === $offset ) {
		return $content;
	}
	ob_start();
	get_template_part( 'template-parts/newsletter', 'signup', [ 'variant' => 'inline' ] );
	$block = ob_get_clean();
	return substr( $content, 0, $offset ) . $block . substr( $content, $offset );
}
add_filter( 'the_content', 'bellman_inject_newsletter_after_paragraph' );

/**
 * Return ad slot HTML by slot ID.
 */
function bellman_get_ad_slot( $slot_id ) {
	ob_start();
	set_query_var( 'bellman_slot_id', $slot_id );
	get_template_part( 'template-parts/ad', 'slot' );
	return ob_get_clean();
}

/**
 * Fallback navigation — renders category links when no menu is assigned.
 */
function bellman_nav_fallback() {
	echo '<ul class="site-nav__menu">';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'bellman-ng' ) . '</a></li>';
	$cats = get_categories( [ 'number' => 7, 'hide_empty' => true ] );
	foreach ( $cats as $cat ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( get_category_link( $cat->term_id ) ),
			esc_html( $cat->name )
		);
	}
	echo '</ul>';
}