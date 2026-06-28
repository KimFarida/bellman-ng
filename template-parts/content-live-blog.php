<?php
/**
 * Live blog article template.
 * Replaces content-single.php when bellman_live_blog meta is set.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$deck       = get_post_meta( get_the_ID(), 'bellman_deck', true );
$is_active  = get_post_meta( get_the_ID(), 'bellman_live_blog_active', true );
$entries    = bellman_get_live_entries( get_the_ID() );
$author_id  = get_the_author_meta( 'ID' );
$permalink  = get_permalink();
$title      = get_the_title();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'live-blog-article' ); ?>>

	<!-- Live blog header -->
	<header class="live-blog-header">
		<div class="live-blog-header__status">
			<?php if ( $is_active ) : ?>
				<span class="badge-live">
					<span class="badge-live__dot" aria-hidden="true"></span>
					<?php esc_html_e( 'LIVE', 'bellman-ng' ); ?>
				</span>
			<?php endif; ?>
			<span class="live-blog-header__update-time">
				<?php
				printf(
					/* translators: %s: relative time */
					esc_html__( 'Last updated %s', 'bellman-ng' ),
					esc_html( human_time_diff( get_the_modified_time( 'U' ), current_time( 'timestamp' ) ) . ' ' . __( 'ago', 'bellman-ng' ) )
				);
				?>
			</span>
		</div>

		<div class="article-header__category">
			<?php bellman_category_pill(); ?>
		</div>

		<h1 class="article-header__title"><?php the_title(); ?></h1>

		<?php if ( $deck ) : ?>
			<p class="article-header__deck"><?php echo esc_html( $deck ); ?></p>
		<?php endif; ?>

		<div class="article-header__meta">
			<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="article-header__author-link">
				<div class="article-header__author-avatar">
					<?php echo get_avatar( $author_id, 36 ); ?>
				</div>
				<span class="article-header__author-name"><?php echo esc_html( get_the_author() ); ?></span>
			</a>
			<span class="meta__sep" aria-hidden="true">&middot;</span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
		</div>

	</header>

	<!-- Featured image -->
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="article-featured-image">
			<?php the_post_thumbnail( 'bellman-hero', [
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'alt'           => the_title_attribute( [ 'echo' => false ] ),
			] ); ?>
		</figure>
	<?php endif; ?>

	<!-- Intro (post content used as scene-setting paragraph) -->
	<?php if ( has_excerpt() || $deck ) : ?>
	<div class="article-body container--narrow" style="padding-top: var(--space-6);">
		<p class="lead"><?php the_excerpt(); ?></p>
	</div>
	<?php endif; ?>

	<!-- New entries notification bar (shown by JS when new entries arrive) -->
	<div class="live-blog-stream__new-entries container--narrow" id="live-blog-new-entries" role="alert" aria-live="polite">
		<?php esc_html_e( '↑ New updates — click to refresh', 'bellman-ng' ); ?>
	</div>

	<!-- Entry stream -->
	<div class="live-blog-stream" id="live-blog-stream" data-post-id="<?php echo esc_attr( get_the_ID() ); ?>">

		<?php if ( empty( $entries ) ) : ?>
			<p style="text-align:center; padding: var(--space-12) 0; color: var(--color-meta); font-family: var(--font-sans);">
				<?php esc_html_e( 'Updates will appear here shortly.', 'bellman-ng' ); ?>
			</p>
		<?php else : ?>
			<?php foreach ( $entries as $entry ) : ?>
			<div class="live-blog-entry <?php echo ! empty( $entry['key_moment'] ) ? 'live-blog-entry--key-moment' : ''; ?>"
				 data-entry-id="<?php echo esc_attr( $entry['id'] ?? '' ); ?>">

				<div class="live-blog-entry__time">
					<?php echo esc_html( $entry['time'] ?? '' ); ?>
				</div>

				<span class="live-blog-entry__dot" aria-hidden="true"></span>

				<div class="live-blog-entry__content">
					<?php if ( ! empty( $entry['key_moment'] ) ) : ?>
						<span class="live-blog-entry__key-label"><?php esc_html_e( 'Key moment', 'bellman-ng' ); ?></span>
					<?php endif; ?>

					<?php if ( ! empty( $entry['title'] ) ) : ?>
						<h2 class="live-blog-entry__title"><?php echo esc_html( $entry['title'] ); ?></h2>
					<?php endif; ?>

					<div class="live-blog-entry__body">
						<?php echo wp_kses_post( wpautop( $entry['content'] ?? '' ) ); ?>
					</div>

					<?php if ( ! empty( $entry['author'] ) ) : ?>
					<p class="live-blog-entry__meta">
						<?php
						printf(
							/* translators: %s: author name */
							esc_html__( 'Reported by %s', 'bellman-ng' ),
							'<strong>' . esc_html( $entry['author'] ) . '</strong>'
						);
						?>
					</p>
					<?php endif; ?>
				</div>

			</div>
			<?php endforeach; ?>
		<?php endif; ?>

	</div>

</article>
