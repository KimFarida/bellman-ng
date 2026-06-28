<?php
/**
 * Live Blog system.
 *
 * - Meta box for managing timestamped entries in WP Admin
 * - Entries stored as JSON in post meta: bellman_live_entries
 * - REST endpoint: GET /wp-json/bellman/v1/live-entries/{post_id}
 * - Two meta flags:
 *     bellman_live_blog        — this post is a live blog
 *     bellman_live_blog_active — the blog is currently live (shows LIVE badge)
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// ── Register REST endpoint ─────────────────────────────
function bellman_register_live_blog_routes() {
	register_rest_route( 'bellman/v1', '/live-entries/(?P<id>\d+)', [
		'methods'             => 'GET',
		'callback'            => 'bellman_rest_get_live_entries',
		'permission_callback' => '__return_true',
		'args'                => [
			'id' => [
				'validate_callback' => function( $param ) {
					return is_numeric( $param );
				},
			],
		],
	] );
}
add_action( 'rest_api_init', 'bellman_register_live_blog_routes' );

function bellman_rest_get_live_entries( $request ) {
	$post_id = absint( $request['id'] );
	$post    = get_post( $post_id );

	if ( ! $post || 'publish' !== $post->post_status ) {
		return new WP_Error( 'not_found', 'Post not found', [ 'status' => 404 ] );
	}

	$entries = bellman_get_live_entries( $post_id );
	$active  = (bool) get_post_meta( $post_id, 'bellman_live_blog_active', true );

	return rest_ensure_response( [
		'post_id'       => $post_id,
		'is_active'     => $active,
		'entry_count'   => count( $entries ),
		'entries'       => $entries,
		'last_modified' => get_the_modified_date( 'c', $post_id ),
	] );
}

// ── Helper: get decoded entries ───────────────────────
function bellman_get_live_entries( $post_id ) {
	$raw = get_post_meta( $post_id, 'bellman_live_entries', true );
	if ( empty( $raw ) ) {
		return [];
	}
	$entries = json_decode( $raw, true );
	return is_array( $entries ) ? $entries : [];
}

// ── Meta box ──────────────────────────────────────────
function bellman_add_live_blog_meta_box() {
	add_meta_box(
		'bellman_live_blog',
		__( 'Live Blog', 'bellman-ng' ),
		'bellman_render_live_blog_meta_box',
		'post',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'bellman_add_live_blog_meta_box' );

function bellman_render_live_blog_meta_box( $post ) {
	wp_nonce_field( 'bellman_save_live_blog', 'bellman_live_blog_nonce' );

	$is_live_blog = get_post_meta( $post->ID, 'bellman_live_blog', true );
	$is_active    = get_post_meta( $post->ID, 'bellman_live_blog_active', true );
	$entries      = bellman_get_live_entries( $post->ID );
	?>
	<table class="form-table">
		<tr>
			<th><?php esc_html_e( 'Enable Live Blog', 'bellman-ng' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="bellman_live_blog" value="1" <?php checked( $is_live_blog, '1' ); ?> id="bellman-lb-toggle" />
					<?php esc_html_e( 'Format this post as a live blog', 'bellman-ng' ); ?>
				</label>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Currently Live', 'bellman-ng' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="bellman_live_blog_active" value="1" <?php checked( $is_active, '1' ); ?> />
					<?php esc_html_e( 'Show LIVE badge and enable auto-refresh', 'bellman-ng' ); ?>
				</label>
			</td>
		</tr>
	</table>

	<hr style="margin:16px 0;" />

	<h4 style="margin-bottom:10px;"><?php esc_html_e( 'Add New Entry', 'bellman-ng' ); ?></h4>

	<table class="form-table">
		<tr>
			<th><label for="bellman_new_entry_time"><?php esc_html_e( 'Time', 'bellman-ng' ); ?></label></th>
			<td>
				<input type="text" id="bellman_new_entry_time" name="bellman_new_entry_time"
					class="regular-text"
					placeholder="<?php esc_attr_e( 'e.g. 14:32', 'bellman-ng' ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="bellman_new_entry_title"><?php esc_html_e( 'Entry headline', 'bellman-ng' ); ?></label></th>
			<td>
				<input type="text" id="bellman_new_entry_title" name="bellman_new_entry_title"
					class="widefat"
					placeholder="<?php esc_attr_e( 'Short headline for this update…', 'bellman-ng' ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="bellman_new_entry_content"><?php esc_html_e( 'Content', 'bellman-ng' ); ?></label></th>
			<td>
				<textarea id="bellman_new_entry_content" name="bellman_new_entry_content"
					class="widefat" rows="4"
					placeholder="<?php esc_attr_e( 'Update content…', 'bellman-ng' ); ?>"></textarea>
			</td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Key moment?', 'bellman-ng' ); ?></th>
			<td>
				<label>
					<input type="checkbox" name="bellman_new_entry_key" value="1" />
					<?php esc_html_e( 'Mark as key moment (highlighted entry)', 'bellman-ng' ); ?>
				</label>
			</td>
		</tr>
	</table>

	<p>
		<button type="button" id="bellman-add-entry" class="button button-primary">
			<?php esc_html_e( '+ Add Entry (saves on post update)', 'bellman-ng' ); ?>
		</button>
	</p>

	<hr style="margin:16px 0;" />

	<h4><?php esc_html_e( 'Entries', 'bellman-ng' ); ?> <span style="font-weight:normal;color:#888;">(newest first)</span></h4>

	<div id="bellman-entries-list">
		<?php if ( empty( $entries ) ) : ?>
			<p style="color:#888;font-size:13px;"><?php esc_html_e( 'No entries yet. Add one above.', 'bellman-ng' ); ?></p>
		<?php else : ?>
			<?php foreach ( array_reverse( $entries ) as $i => $entry ) : ?>
				<div class="bellman-lb-entry">
					<strong><?php echo esc_html( $entry['time'] ?? '' ); ?></strong>
					— <?php echo esc_html( $entry['title'] ?? '' ); ?>
					<?php if ( ! empty( $entry['key_moment'] ) ) : ?>
						<span class="bellman-lb-key">Key moment</span>
					<?php endif; ?>
					<div class="bellman-lb-entry-meta"><?php echo esc_html( wp_trim_words( $entry['content'] ?? '', 12 ) ); ?></div>
				</div>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>

	<!-- Hidden field carries the full entries JSON -->
	<input type="hidden" id="bellman_live_entries" name="bellman_live_entries"
		value="<?php echo esc_attr( wp_json_encode( $entries ) ); ?>" />

	<script>
	(function() {
		function escHtml(s) {
			return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
		}

		var entries = <?php echo wp_json_encode( $entries ); ?>;
		var addBtn  = document.getElementById('bellman-add-entry');
		var hidden  = document.getElementById('bellman_live_entries');
		var list    = document.getElementById('bellman-entries-list');

		if (!addBtn) return;

		addBtn.addEventListener('click', function() {
			var time    = document.getElementById('bellman_new_entry_time').value.trim();
			var title   = document.getElementById('bellman_new_entry_title').value.trim();
			var content = document.getElementById('bellman_new_entry_content').value.trim();
			var isKey   = document.querySelector('input[name="bellman_new_entry_key"]').checked;

			if (!time || !title || !content) {
				alert('Please fill in time, headline, and content.');
				return;
			}

			var entry = {
				id:         Date.now(),
				time:       time,
				title:      title,
				content:    content,
				key_moment: isKey,
				author:     '<?php echo esc_js( wp_get_current_user()->display_name ); ?>'
			};

			entries.unshift(entry);
			hidden.value = JSON.stringify(entries);

			// Refresh preview list
			var div = document.createElement('div');
			div.className = 'bellman-lb-entry';
			div.innerHTML = '<strong>' + escHtml(entry.time) + '</strong> — ' + escHtml(entry.title) +
				(isKey ? ' <span class="bellman-lb-key">Key moment</span>' : '') +
				'<div class="bellman-lb-entry-meta">' + escHtml(entry.content.substring(0, 80)) + '…</div>';
			list.insertBefore(div, list.firstChild);

			// Clear inputs
			document.getElementById('bellman_new_entry_time').value    = '';
			document.getElementById('bellman_new_entry_title').value   = '';
			document.getElementById('bellman_new_entry_content').value = '';
			document.querySelector('input[name="bellman_new_entry_key"]').checked = false;
		});
	})();
	</script>
	<?php
}

// ── Save meta ─────────────────────────────────────────
function bellman_save_live_blog_meta( $post_id ) {
	if ( ! isset( $_POST['bellman_live_blog_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( wp_unslash( $_POST['bellman_live_blog_nonce'] ), 'bellman_save_live_blog' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, 'bellman_live_blog',        isset( $_POST['bellman_live_blog'] ) ? '1' : '' );
	update_post_meta( $post_id, 'bellman_live_blog_active', isset( $_POST['bellman_live_blog_active'] ) ? '1' : '' );

	if ( isset( $_POST['bellman_live_entries'] ) ) {
		$raw     = wp_unslash( $_POST['bellman_live_entries'] );
		$decoded = json_decode( $raw, true );
		if ( is_array( $decoded ) ) {
			// Sanitise each entry
			$clean = array_map( function( $entry ) {
				return [
					'id'        => absint( $entry['id'] ?? 0 ),
					'time'      => sanitize_text_field( $entry['time'] ?? '' ),
					'title'     => sanitize_text_field( $entry['title'] ?? '' ),
					'content'   => wp_kses_post( $entry['content'] ?? '' ),
					'key_moment'=> ! empty( $entry['key_moment'] ),
					'author'    => sanitize_text_field( $entry['author'] ?? '' ),
				];
			}, $decoded );
			update_post_meta( $post_id, 'bellman_live_entries', wp_json_encode( $clean ) );
		}
	}
}
add_action( 'save_post', 'bellman_save_live_blog_meta' );
