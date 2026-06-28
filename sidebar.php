<?php
/**
 * Sidebar template — main sidebar (homepage/archives).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<aside class="sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Sidebar', 'bellman-ng' ); ?>">

	<?php if ( is_active_sidebar( 'sidebar-main' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-main' ); ?>
	<?php else : ?>

		<!-- Default sidebar content when no widgets are set -->
		<div class="widget">
			<h3 class="widget__title"><?php esc_html_e( 'Trending Stories', 'bellman-ng' ); ?></h3>

			<?php
			$trending = new WP_Query( [
				'post_type'      => 'post',
				'posts_per_page' => 5,
				'post_status'    => 'publish',
				'orderby'        => 'comment_count',
				'no_found_rows'  => true,
			] );

			if ( $trending->have_posts() ) :
				$i = 1;
			?>
			<ol class="trending-list">
				<?php while ( $trending->have_posts() ) : $trending->the_post(); ?>
					<li class="trending-list__item">
						<span class="trending-list__number"><?php echo esc_html( $i ); ?></span>
						<a href="<?php the_permalink(); ?>" class="trending-list__title"><?php the_title(); ?></a>
					</li>
					<?php $i++; ?>
				<?php endwhile; wp_reset_postdata(); ?>
			</ol>
			<?php endif; ?>
		</div>

		<!-- Sidebar ad slot -->
		<?php
		set_query_var( 'bellman_slot_id', 'mpu' );
		get_template_part( 'template-parts/ad', 'slot' );
		?>

	<?php endif; ?>

</aside>
