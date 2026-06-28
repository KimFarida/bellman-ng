<?php
/**
 * Single article page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<!-- Reading progress bar -->
<div id="reading-progress" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="<?php esc_attr_e( 'Reading progress', 'bellman-ng' ); ?>"></div>

<!-- Sticky article subheader (shown by JS when headline scrolls out of view) -->
<?php if ( ! get_post_meta( get_the_ID(), 'bellman_live_blog', true ) ) : ?>
<div class="sticky-article-bar" id="sticky-article-bar" aria-hidden="true">
	<div class="sticky-article-bar__inner">
		<span class="sticky-article-bar__title"><?php the_title(); ?></span>
		<div class="sticky-article-bar__share share-buttons">
			<a href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode( get_permalink() ); ?>&text=<?php echo rawurlencode( get_the_title() ); ?>"
			   class="share-btn share-btn--twitter" target="_blank" rel="noopener noreferrer" aria-label="Share on X">X</a>
			<a href="https://wa.me/?text=<?php echo rawurlencode( get_the_title() . ' ' . get_permalink() ); ?>"
			   class="share-btn share-btn--whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Share on WhatsApp">WhatsApp</a>
		</div>
	</div>
</div>
<?php endif; ?>

<main id="main-content">

	<?php while ( have_posts() ) : the_post();
		$is_live_blog = get_post_meta( get_the_ID(), 'bellman_live_blog', true );
	?>

	<?php if ( $is_live_blog ) : ?>

		<!-- Live blog: full-width, no sidebar -->
		<?php get_template_part( 'template-parts/content', 'live-blog' ); ?>
		<?php get_template_part( 'template-parts/author-bio' ); ?>

	<?php else : ?>

		<!-- Standard article: two-column layout -->
		<div class="container">
			<div class="single-layout">

				<!-- Main content column -->
				<div class="single-layout__main">
					<?php bellman_breadcrumb(); ?>
					<?php get_template_part( 'template-parts/content', 'single' ); ?>
					<?php get_template_part( 'template-parts/author-bio' ); ?>

					<?php if ( comments_open() || get_comments_number() ) : ?>
					<div class="comments-section">
						<?php comments_template(); ?>
					</div>
					<?php endif; ?>
				</div><!-- .single-layout__main -->

				<!-- Ad sidebar — custom, always rendered (bypasses WP Admin widgets) -->
				<aside class="single-layout__sidebar" role="complementary" aria-label="<?php esc_attr_e( 'Article sidebar', 'bellman-ng' ); ?>">

					<!-- Top MPU ad -->
					<div class="sidebar-ad-block">
						<span class="sidebar-ad-block__label"><?php esc_html_e( 'Advertisement', 'bellman-ng' ); ?></span>
						<?php
						set_query_var( 'bellman_slot_id', 'mpu' );
						get_template_part( 'template-parts/ad', 'slot' );
						?>
					</div>

					<!-- Most Read -->
					<?php
					$most_read = new WP_Query( [
						'post_type'      => 'post',
						'posts_per_page' => 5,
						'post_status'    => 'publish',
						'orderby'        => 'comment_count',
						'no_found_rows'  => true,
					] );
					if ( $most_read->have_posts() ) :
						$rank = 1;
					?>
					<div class="sidebar-most-read">
						<h3 class="sidebar-most-read__heading"><?php esc_html_e( 'Most Read', 'bellman-ng' ); ?></h3>
						<ol class="sidebar-most-read__list">
							<?php while ( $most_read->have_posts() ) : $most_read->the_post(); ?>
							<li class="sidebar-most-read__item">
								<span class="sidebar-most-read__rank"><?php echo esc_html( str_pad( $rank, 2, '0', STR_PAD_LEFT ) ); ?></span>
								<div class="sidebar-most-read__content">
									<?php $cat = bellman_get_primary_category( get_the_ID() ); ?>
									<?php if ( $cat ) : ?>
										<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="sidebar-most-read__cat"><?php echo esc_html( $cat->name ); ?></a>
									<?php endif; ?>
									<a href="<?php the_permalink(); ?>" class="sidebar-most-read__title"><?php the_title(); ?></a>
								</div>
							</li>
							<?php $rank++; endwhile; wp_reset_postdata(); ?>
						</ol>
					</div>
					<?php endif; ?>

					<!-- Bottom MPU ad -->
					<div class="sidebar-ad-block">
						<span class="sidebar-ad-block__label"><?php esc_html_e( 'Advertisement', 'bellman-ng' ); ?></span>
						<?php
						set_query_var( 'bellman_slot_id', 'mpu' );
						get_template_part( 'template-parts/ad', 'slot' );
						?>
					</div>

				</aside><!-- .single-layout__sidebar -->

			</div><!-- .single-layout -->
		</div><!-- .container -->

		<!-- Related articles: full container width, below the sidebar grid -->
		<?php
		$primary_cat = bellman_get_primary_category();
		if ( $primary_cat ) :
			$related = new WP_Query( [
				'post_type'      => 'post',
				'posts_per_page' => 3,
				'cat'            => $primary_cat->term_id,
				'post__not_in'   => [ get_the_ID() ],
				'post_status'    => 'publish',
				'no_found_rows'  => true,
			] );

			if ( $related->have_posts() ) :
		?>
		<section class="related-articles container" aria-label="<?php esc_attr_e( 'Related articles', 'bellman-ng' ); ?>">
			<span class="section-label related-articles__heading"><?php esc_html_e( 'Related Stories', 'bellman-ng' ); ?></span>
			<div class="article-grid article-grid--3col">
				<?php
				while ( $related->have_posts() ) :
					$related->the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php
			endif;
		endif;
		?>

	<?php endif; // $is_live_blog ?>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>
