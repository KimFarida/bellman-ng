<?php
/**
 * Homepage template.
 * Layout: Hero → Secondary features + Sidebar → Leaderboard ad → Latest grid → Section strips
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

// Hero query — sticky post or most recent
$hero_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 1,
	'post_status'    => 'publish',
	'ignore_sticky_posts' => false,
	'no_found_rows'  => true,
] );

$hero_id = 0;
if ( $hero_query->have_posts() ) {
	$hero_query->the_post();
	$hero_id = get_the_ID();
}
wp_reset_postdata();

// Secondary features — next 4 posts after hero
$secondary_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 4,
	'post_status'    => 'publish',
	'post__not_in'   => $hero_id ? [ $hero_id ] : [],
	'no_found_rows'  => true,
] );

// Latest grid — next 6 posts
$exclude_ids = $hero_id ? [ $hero_id ] : [];
if ( $secondary_query->have_posts() ) {
	while ( $secondary_query->have_posts() ) {
		$secondary_query->the_post();
		$exclude_ids[] = get_the_ID();
	}
	wp_reset_postdata();
}

$latest_query = new WP_Query( [
	'post_type'      => 'post',
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'post__not_in'   => $exclude_ids,
	'no_found_rows'  => true,
] );
?>

<main id="main-content" class="container">

	<!-- Hero -->
	<?php if ( $hero_id ) : ?>
	<section class="hero-section" aria-label="<?php esc_attr_e( 'Lead story', 'bellman-ng' ); ?>">
		<?php
		$hero_query->rewind_posts();
		$hero_query->the_post();
		get_template_part( 'template-parts/content', 'featured' );
		wp_reset_postdata();
		?>
	</section>
	<?php endif; ?>

	<!-- Secondary features + Sidebar -->
	<div class="homepage-main">
		<div class="main-col">

			<?php if ( $secondary_query->have_posts() ) : ?>
				<span class="section-label"><?php esc_html_e( 'Latest', 'bellman-ng' ); ?></span>
				<div class="secondary-features">
					<?php
					$secondary_query->rewind_posts();
					while ( $secondary_query->have_posts() ) :
						$secondary_query->the_post();
						get_template_part( 'template-parts/content', 'card', [ 'size' => 'bellman-featured' ] );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php endif; ?>

		</div>

		<?php get_sidebar(); ?>
	</div><!-- .homepage-main -->

	<!-- Leaderboard ad -->
	<?php
	set_query_var( 'bellman_slot_id', 'leaderboard' );
	get_template_part( 'template-parts/ad', 'slot' );
	?>

	<!-- Latest stories grid -->
	<?php if ( $latest_query->have_posts() ) : ?>
	<section class="section-strip" aria-label="<?php esc_attr_e( 'More stories', 'bellman-ng' ); ?>">
		<span class="section-label"><?php esc_html_e( 'More Stories', 'bellman-ng' ); ?></span>
		<div class="article-grid article-grid--3col">
			<?php
			while ( $latest_query->have_posts() ) :
				$latest_query->the_post();
				get_template_part( 'template-parts/content', 'card' );
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</section>
	<?php endif; ?>

	<!-- Newsletter signup section -->
	<?php get_template_part( 'template-parts/newsletter', 'signup' ); ?>

	<!-- Section strips: show top 2 categories with their own strip -->
	<?php
	$section_cats = get_categories( [
		'number'     => 2,
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
	] );

	foreach ( $section_cats as $section_cat ) :
		$strip_query = new WP_Query( [
			'post_type'      => 'post',
			'posts_per_page' => 4,
			'cat'            => $section_cat->term_id,
			'post__not_in'   => $exclude_ids,
			'no_found_rows'  => true,
		] );

		if ( ! $strip_query->have_posts() ) {
			continue;
		}
	?>
	<section class="section-strip" aria-label="<?php echo esc_attr( $section_cat->name ); ?>">
		<a href="<?php echo esc_url( get_category_link( $section_cat->term_id ) ); ?>" class="section-label">
			<?php echo esc_html( $section_cat->name ); ?>
		</a>
		<div class="section-strip__inner">
			<div class="section-strip__lead">
				<?php
				$strip_query->the_post();
				get_template_part( 'template-parts/content', 'card', [ 'size' => 'bellman-featured' ] );
				?>
			</div>
			<div class="section-strip__grid">
				<?php
				while ( $strip_query->have_posts() ) :
					$strip_query->the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
	<?php endforeach; ?>

</main>

<?php get_footer(); ?>
