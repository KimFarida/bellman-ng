<?php
/**
 * Search results page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$query_string = get_search_query();
?>
<main id="main-content" class="container">

	<div class="search-header">
		<h1 class="search-header__query">
			<?php if ( $query_string ) : ?>
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Results for "%s"', 'bellman-ng' ),
					'<em>' . esc_html( $query_string ) . '</em>'
				);
				?>
			<?php else : ?>
				<?php esc_html_e( 'Search Results', 'bellman-ng' ); ?>
			<?php endif; ?>
		</h1>
		<?php if ( have_posts() ) : ?>
			<p class="search-header__count">
				<?php
				printf(
					/* translators: %d: result count */
					esc_html( _n( '%d result', '%d results', $wp_query->found_posts, 'bellman-ng' ) ),
					esc_html( $wp_query->found_posts )
				);
				?>
			</p>
		<?php endif; ?>
	</div>

	<div class="layout-with-sidebar">
		<div class="main-col">

			<?php if ( have_posts() ) : ?>
				<div class="article-grid article-grid--2col">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php get_template_part( 'template-parts/content', 'card' ); ?>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<p class="no-results">
					<?php esc_html_e( 'No results found. Try a different search term.', 'bellman-ng' ); ?>
				</p>
				<?php get_search_form(); ?>
			<?php endif; ?>

		</div>
		<?php get_sidebar(); ?>
	</div>

</main>
<?php get_footer(); ?>
