<?php
/**
 * Author archive page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$author      = get_queried_object();
$author_id   = $author->ID;
$author_name = $author->display_name;
$author_bio  = $author->description;
$author_role = get_user_meta( $author_id, 'role', true );
$post_count  = count_user_posts( $author_id, 'post' );
$social      = bellman_author_social( $author_id );
?>

<main id="main-content">

	<!-- Author hero banner -->
	<div class="author-banner">
		<div class="container">
			<div class="author-banner__inner">

				<div class="author-banner__avatar">
					<?php echo get_avatar( $author_id, 120, '', esc_attr( $author_name ) ); ?>
				</div>

				<div class="author-banner__info">

					<?php if ( $author_role ) : ?>
						<p class="author-banner__role"><?php echo esc_html( $author_role ); ?></p>
					<?php endif; ?>

					<h1 class="author-banner__name"><?php echo esc_html( $author_name ); ?></h1>

					<?php if ( $author_bio ) : ?>
						<p class="author-banner__bio"><?php echo esc_html( $author_bio ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $social ) ) : ?>
						<div class="author-social">
							<?php foreach ( $social as $link ) : ?>
								<?php echo $link; // phpcs:ignore WordPress.Security.EscapeOutput — escaped in template-tags.php ?>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

				</div>
			</div>
		</div>
	</div>

	<div class="container">

		<span class="section-label">
			<?php
			printf(
				/* translators: 1: author name, 2: post count */
				esc_html__( 'Stories by %1$s (%2$d)', 'bellman-ng' ),
				esc_html( $author_name ),
				absint( $post_count )
			);
			?>
		</span>

		<?php if ( have_posts() ) : ?>

			<div class="article-grid article-grid--3col">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>

			<nav aria-label="<?php esc_attr_e( 'Author archive navigation', 'bellman-ng' ); ?>">
				<?php
				the_posts_pagination( [
					'mid_size'  => 2,
					'prev_text' => '&larr; ' . __( 'Previous', 'bellman-ng' ),
					'next_text' => __( 'Next', 'bellman-ng' ) . ' &rarr;',
				] );
				?>
			</nav>

		<?php else : ?>
			<p class="no-results">
				<?php
				printf(
					/* translators: %s: author name */
					esc_html__( 'No published stories by %s yet.', 'bellman-ng' ),
					'<strong>' . esc_html( $author_name ) . '</strong>'
				);
				?>
			</p>
		<?php endif; ?>

	</div>

</main>

<?php get_footer(); ?>
