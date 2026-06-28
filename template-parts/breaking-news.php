<?php
/**
 * Breaking news ticker bar.
 * Queries posts with bellman_breaking meta set to "1".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$breaking_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 8,
	'post_status'    => 'publish',
	'meta_query'     => [
		[
			'key'   => 'bellman_breaking',
			'value' => '1',
		],
	],
	'no_found_rows'  => true,
] );

// Fall back to latest posts if no breaking news is flagged
if ( ! $breaking_query->have_posts() ) {
	$breaking_query = new WP_Query( [
		'post_type'      => 'post',
		'posts_per_page' => 8,
		'post_status'    => 'publish',
		'no_found_rows'  => true,
	] );
}

if ( ! $breaking_query->have_posts() ) {
	return;
}
?>
<div class="breaking-ticker" role="region" aria-label="<?php esc_attr_e( 'Breaking News', 'bellman-ng' ); ?>">
	<span class="breaking-ticker__label">
		<svg width="12" height="12" viewBox="0 0 12 12" fill="currentColor" aria-hidden="true">
			<circle cx="6" cy="6" r="5" fill="none" stroke="currentColor" stroke-width="1.5"/>
			<circle cx="6" cy="6" r="2"/>
		</svg>
		&nbsp;<?php esc_html_e( 'Breaking', 'bellman-ng' ); ?>
	</span>
	<div class="breaking-ticker__track">
		<ul class="breaking-ticker__list" aria-live="polite">
			<?php while ( $breaking_query->have_posts() ) : $breaking_query->the_post(); ?>
				<li class="breaking-ticker__item">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</li>
			<?php endwhile; wp_reset_postdata(); ?>
		</ul>
	</div>
</div>
