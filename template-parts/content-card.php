<?php
/**
 * Reusable article card.
 * Used in homepage grids, category archives, author archives.
 *
 * Optional $args:
 *   'size'  (string) — image size key, default 'bellman-card'
 *   'class' (string) — extra CSS class(es)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$image_size  = isset( $args['size'] )  ? $args['size']  : 'bellman-card';
$extra_class = isset( $args['class'] ) ? ' ' . sanitize_html_class( $args['class'] ) : '';
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' . $extra_class ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="card__image-link" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( $image_size, [
				'loading' => 'lazy',
				'alt'     => the_title_attribute( [ 'echo' => false ] ),
			] ); ?>
		</a>
	<?php endif; ?>

	<div class="card__body">
		<div class="card__category">
			<?php bellman_category_pill(); ?>

			<?php if ( get_post_meta( get_the_ID(), 'bellman_live_blog_active', true ) ) : ?>
				<span class="badge-live" style="margin-left:var(--space-2)">
					<span class="badge-live__dot" aria-hidden="true"></span>
					<?php esc_html_e( 'LIVE', 'bellman-ng' ); ?>
				</span>
			<?php elseif ( get_post_meta( get_the_ID(), 'bellman_sponsored', true ) ) : ?>
				<span class="sponsored-label"><?php esc_html_e( 'Sponsored', 'bellman-ng' ); ?></span>
			<?php endif; ?>
		</div>

		<h2 class="card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<?php if ( has_excerpt() ) : ?>
			<p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<div class="card__meta meta">
			<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>">
				<?php echo esc_html( get_the_author() ); ?>
			</a>
			<span class="meta__sep" aria-hidden="true">&middot;</span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<span class="meta__sep" aria-hidden="true">&middot;</span>
			<?php bellman_the_reading_time(); ?>
		</div>
	</div>

</article>
