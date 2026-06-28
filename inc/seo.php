<?php
/**
 * SEO: Open Graph, Twitter Card, canonical URLs, JSON-LD Article schema.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bellman_seo_meta() {
	global $post;

	if ( is_feed() || is_admin() ) {
		return;
	}

	$site_name  = get_bloginfo( 'name' );
	$site_url   = home_url( '/' );
	$logo_url   = BELLMAN_URI . '/assets/images/logo.svg';

	// Determine page-level values
	if ( is_singular() && isset( $post ) ) {
		$title       = get_the_title( $post );
		$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 25 );
		$url         = get_permalink( $post );
		$og_type     = 'article';
		$image       = get_the_post_thumbnail_url( $post, 'bellman-hero' );
		$author_name = get_the_author_meta( 'display_name', $post->post_author );
	} elseif ( is_category() ) {
		$cat         = get_queried_object();
		$title       = esc_html( $cat->name ) . ' — ' . $site_name;
		$description = ! empty( $cat->description ) ? $cat->description : sprintf( __( 'Latest %s stories from %s', 'bellman-ng' ), $cat->name, $site_name );
		$url         = get_category_link( $cat->term_id );
		$og_type     = 'website';
		$image       = '';
		$author_name = '';
	} elseif ( is_author() ) {
		$author      = get_queried_object();
		$title       = esc_html( $author->display_name ) . ' — ' . $site_name;
		$description = $author->description ?: sprintf( __( 'Stories by %s', 'bellman-ng' ), $author->display_name );
		$url         = get_author_posts_url( $author->ID );
		$og_type     = 'profile';
		$image       = get_avatar_url( $author->ID, [ 'size' => 400 ] );
		$author_name = $author->display_name;
	} else {
		$title       = get_bloginfo( 'name' ) . ' — ' . get_bloginfo( 'description' );
		$description = get_bloginfo( 'description' );
		$url         = $site_url;
		$og_type     = 'website';
		$image       = '';
		$author_name = '';
	}

	$description = esc_attr( wp_strip_all_tags( $description ) );
	?>

	<!-- Bellman NG SEO -->
	<meta name="description" content="<?php echo esc_attr( $description ); ?>" />
	<link rel="canonical" href="<?php echo esc_url( $url ); ?>" />

	<!-- Open Graph -->
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>" />
	<meta property="og:type"      content="<?php echo esc_attr( $og_type ); ?>" />
	<meta property="og:title"     content="<?php echo esc_attr( $title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( $description ); ?>" />
	<meta property="og:url"       content="<?php echo esc_url( $url ); ?>" />
	<?php if ( $image ) : ?>
	<meta property="og:image"     content="<?php echo esc_url( $image ); ?>" />
	<meta property="og:image:width"  content="1440" />
	<meta property="og:image:height" content="810" />
	<?php endif; ?>

	<!-- Twitter Card -->
	<meta name="twitter:card"        content="summary_large_image" />
	<meta name="twitter:title"       content="<?php echo esc_attr( $title ); ?>" />
	<meta name="twitter:description" content="<?php echo esc_attr( $description ); ?>" />
	<?php if ( $image ) : ?>
	<meta name="twitter:image"       content="<?php echo esc_url( $image ); ?>" />
	<?php endif; ?>

	<?php
	// JSON-LD Article schema — single posts only
	if ( is_singular( 'post' ) && isset( $post ) ) :
		$schema = [
			'@context'         => 'https://schema.org',
			'@type'            => 'NewsArticle',
			'headline'         => get_the_title( $post ),
			'description'      => $description,
			'url'              => get_permalink( $post ),
			'datePublished'    => get_the_date( 'c', $post ),
			'dateModified'     => get_the_modified_date( 'c', $post ),
			'author'           => [
				'@type' => 'Person',
				'name'  => $author_name,
				'url'   => get_author_posts_url( $post->post_author ),
			],
			'publisher'        => [
				'@type' => 'NewsMediaOrganization',
				'name'  => $site_name,
				'logo'  => [
					'@type' => 'ImageObject',
					'url'   => $logo_url,
				],
			],
			'image'            => $image ?: $logo_url,
			'mainEntityOfPage' => [
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post ),
			],
		];

		$deck = get_post_meta( $post->ID, 'bellman_deck', true );
		if ( $deck ) {
			$schema['alternativeHeadline'] = $deck;
		}

		// wp_json_encode escapes correctly for inline script
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	endif;
}
add_action( 'wp_head', 'bellman_seo_meta' );

// Custom title tag
function bellman_wp_title( $title, $sep ) {
	if ( is_feed() ) {
		return $title;
	}
	$title .= $sep . ' ' . get_bloginfo( 'name' );
	if ( is_home() || is_front_page() ) {
		$title .= $sep . ' ' . get_bloginfo( 'description' );
	}
	return $title;
}
add_filter( 'wp_title', 'bellman_wp_title', 10, 2 );