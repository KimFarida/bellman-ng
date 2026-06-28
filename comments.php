<?php
/**
 * Comments template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>
<div id="comments">

	<?php if ( have_comments() ) : ?>

		<h2 class="comments-title">
			<?php
			$count = get_comments_number();
			printf(
				/* translators: %d: comment count */
				esc_html( _n( '%d Comment', '%d Comments', $count, 'bellman-ng' ) ),
				esc_html( $count )
			);
			?>
		</h2>

		<ol class="comment-list">
			<?php
			wp_list_comments( [
				'style'       => 'ol',
				'short_ping'  => true,
				'avatar_size' => 48,
			] );
			?>
		</ol>

		<?php the_comments_pagination(); ?>

	<?php endif; ?>

	<?php
	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
	?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'bellman-ng' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>

</div><!-- #comments -->
