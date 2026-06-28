<?php
/**
 * Category archive page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cat         = get_queried_object();
$cat_count   = $cat->count;
$cat_desc    = category_description();
$cat_name    = single_cat_title( '', false );
?>

<main id="main-content">

	<!-- Category banner -->
	<div class="category-banner">
		<div class="container">
			<h1 class="category-banner__name"><?php echo esc_html( $cat_name ); ?></h1>

			<?php if ( $cat_desc ) : ?>
				<div class="category-banner__description">
					<?php echo wp_kses_post( $cat_desc ); ?>
				</div>
			<?php endif; ?>

			<p class="category-banner__meta">
				<?php
				printf(
					/* translators: %d: number of articles */
					esc_html( _n( '%d article', '%d articles', $cat_count, 'bellman-ng' ) ),
					esc_html( $cat_count )
				);
				?>
			</p>
		</div>
	</div>

	<div class="container">

		<?php if ( have_posts() ) : ?>

			<div class="layout-with-sidebar">
				<div class="main-col">

					<?php
					// First post gets featured treatment
					the_post();
					?>
					<div style="margin-bottom: var(--space-10);">
						<?php get_template_part( 'template-parts/content', 'card', [ 'size' => 'bellman-featured' ] ); ?>
					</div>

					<!-- Remaining posts in 2-column grid -->
					<?php if ( have_posts() ) : ?>
					<div class="article-grid article-grid--2col">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', 'card' );
						endwhile;
						?>
					</div>
					<?php endif; ?>

					<!-- Pagination -->
					<nav aria-label="<?php esc_attr_e( 'Archive navigation', 'bellman-ng' ); ?>">
						<?php
						the_posts_pagination( [
							'mid_size'  => 2,
							'prev_text' => '&larr; ' . __( 'Previous', 'bellman-ng' ),
							'next_text' => __( 'Next', 'bellman-ng' ) . ' &rarr;',
						] );
						?>
					</nav>

				</div><!-- .main-col -->

				<?php get_sidebar(); ?>

			</div><!-- .layout-with-sidebar -->

		<?php else : ?>
			<p class="no-results">
				<?php
				printf(
					/* translators: %s: category name */
					esc_html__( 'No articles found in %s yet.', 'bellman-ng' ),
					'<strong>' . esc_html( $cat_name ) . '</strong>'
				);
				?>
			</p>
		<?php endif; ?>

	</div><!-- .container -->

</main>

<?php get_footer(); ?>
