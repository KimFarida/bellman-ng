<?php
/**
 * 404 — Not Found page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="main-content" class="container">
	<div class="page-404">
		<p class="page-404__code" aria-hidden="true">404</p>
		<h1 class="page-404__heading"><?php esc_html_e( 'Story Not Found', 'bellman-ng' ); ?></h1>
		<p class="page-404__text">
			<?php esc_html_e( "The page you're looking for may have been moved, deleted, or never existed.", 'bellman-ng' ); ?>
		</p>
		<?php get_search_form(); ?>
	</div>
</main>
<?php get_footer(); ?>
