<?php
/**
 * Author bio box — displayed at the bottom of single articles
 * and at the top of the author archive page.
 *
 * Reads from: global $post (single) or get_queried_object() (author archive).
 * Optional $args['author_id'] to override.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( isset( $args['author_id'] ) ) {
	$author_id = absint( $args['author_id'] );
} elseif ( is_author() ) {
	$author_id = get_queried_object_id();
} else {
	$author_id = get_the_author_meta( 'ID' );
}

$name        = get_the_author_meta( 'display_name', $author_id );
$bio         = get_the_author_meta( 'description', $author_id );
$author_url  = get_author_posts_url( $author_id );
$role        = get_user_meta( $author_id, 'role', true );
$social      = bellman_author_social( $author_id );

if ( ! $name ) {
	return;
}
?>
<aside class="author-bio" aria-label="<?php esc_attr_e( 'About the author', 'bellman-ng' ); ?>">

	<div class="author-bio__avatar">
		<?php echo get_avatar( $author_id, 80, '', esc_attr( $name ) ); ?>
	</div>

	<div class="author-bio__content">
		<span class="author-bio__label"><?php esc_html_e( 'About the author', 'bellman-ng' ); ?></span>

		<p class="author-bio__name">
			<a href="<?php echo esc_url( $author_url ); ?>"><?php echo esc_html( $name ); ?></a>
		</p>

		<?php if ( $role ) : ?>
			<p class="meta"><?php echo esc_html( $role ); ?></p>
		<?php endif; ?>

		<?php if ( $bio ) : ?>
			<p class="author-bio__text"><?php echo esc_html( $bio ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $social ) ) : ?>
			<div class="author-social">
				<?php foreach ( $social as $link ) : ?>
					<?php echo $link; // phpcs:ignore WordPress.Security.EscapeOutput — escaped in template-tags.php ?>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

</aside>
