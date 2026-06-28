<?php
/**
 * Redirect to front-page or home.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="container">
	<?php if ( have_posts() ) : ?>
		<div class="article-grid article-grid--3col">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content', 'card' ); ?>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="no-results"><?php esc_html_e( 'No stories found.', 'bellman-ng' ); ?></p>
	<?php endif; ?>
</main>
<?php
get_footer();