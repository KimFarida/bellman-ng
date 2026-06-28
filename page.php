<?php
/**
 * Static page template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="container container--narrow">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header style="margin-bottom: var(--space-8); padding-top: var(--space-10);">
				<h1 class="article-header__title"><?php the_title(); ?></h1>
			</header>
			<div class="article-body content-area">
				<?php the_content(); ?>
			</div>
		</article>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
