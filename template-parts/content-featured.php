<?php
/**
 * Hero / featured article block.
 * Large image with overlaid text — used at the top of the homepage.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$deck = get_post_meta( get_the_ID(), 'bellman_deck', true );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'featured-card' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="featured-card__image" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'bellman-hero', [
				'loading' => 'eager',
				'fetchpriority' => 'high',
				'alt'     => the_title_attribute( [ 'echo' => false ] ),
			] ); ?>
		</a>
	<?php else : ?>
		<div class="featured-card__image featured-card__image--no-thumb"></div>
	<?php endif; ?>

	<div class="featured-card__body">
		<div class="featured-card__category">
			<?php bellman_category_pill(); ?>
		</div>

		<h1 class="featured-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h1>

		<?php if ( $deck ) : ?>
			<p class="featured-card__deck"><?php echo esc_html( $deck ); ?></p>
		<?php elseif ( has_excerpt() ) : ?>
			<p class="featured-card__deck"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
		<?php endif; ?>

		<div class="featured-card__meta meta">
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
