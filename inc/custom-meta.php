<?php
/**
 * Custom post meta: article deck, breaking news flag, sponsored flag.
 * Uses native WordPress meta boxes — no plugin dependency.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bellman_add_meta_boxes() {
	add_meta_box(
		'bellman_article_meta',
		__( 'Bellman Article Details', 'bellman-ng' ),
		'bellman_render_article_meta_box',
		'post',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'bellman_add_meta_boxes' );

function bellman_render_article_meta_box( $post ) {
	wp_nonce_field( 'bellman_save_article_meta', 'bellman_article_nonce' );

	$deck      = get_post_meta( $post->ID, 'bellman_deck', true );
	$breaking  = get_post_meta( $post->ID, 'bellman_breaking', true );
	$sponsored = get_post_meta( $post->ID, 'bellman_sponsored', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="bellman_deck"><?php esc_html_e( 'Article Deck / Subtitle', 'bellman-ng' ); ?></label></th>
			<td>
				<input
					type="text"
					id="bellman_deck"
					name="bellman_deck"
					value="<?php echo esc_attr( $deck ); ?>"
					class="widefat"
					placeholder="<?php esc_attr_e( 'A short sentence expanding on the headline…', 'bellman-ng' ); ?>"
				/>
				<p class="description"><?php esc_html_e( 'Displayed below the headline on article and homepage hero.', 'bellman-ng' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Breaking News', 'bellman-ng' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="bellman_breaking" value="1" <?php checked( $breaking, '1' ); ?> />
					<?php esc_html_e( 'Mark this story as breaking news (appears in the ticker)', 'bellman-ng' ); ?>
				</label>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Sponsored Content', 'bellman-ng' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="bellman_sponsored" value="1" <?php checked( $sponsored, '1' ); ?> />
					<?php esc_html_e( 'Display sponsored content disclosure label', 'bellman-ng' ); ?>
				</label>
			</td>
		</tr>
	</table>
	<?php
}

function bellman_save_article_meta( $post_id ) {
	if ( ! isset( $_POST['bellman_article_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( wp_unslash( $_POST['bellman_article_nonce'] ), 'bellman_save_article_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = [ 'bellman_deck', 'bellman_breaking', 'bellman_sponsored' ];

	foreach ( $fields as $field ) {
		if ( 'bellman_deck' === $field ) {
			$value = isset( $_POST[ $field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) : '';
		} else {
			$value = isset( $_POST[ $field ] ) ? '1' : '';
		}
		update_post_meta( $post_id, $field, $value );
	}
}
add_action( 'save_post', 'bellman_save_article_meta' );