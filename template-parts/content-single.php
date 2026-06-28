<?php
/**
 * Single article body — used inside single.php.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$deck      = get_post_meta( get_the_ID(), 'bellman_deck', true );
$sponsored = get_post_meta( get_the_ID(), 'bellman_sponsored', true );
$author_id = get_the_author_meta( 'ID' );
$permalink = get_permalink();
$title     = get_the_title();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( '' ); ?>>

	<!-- Article Header -->
	<header class="article-header">

		<div class="article-header__category">
			<?php bellman_category_pill(); ?>
			<?php if ( $sponsored ) : ?>
				<span class="sponsored-label"><?php esc_html_e( 'Sponsored', 'bellman-ng' ); ?></span>
			<?php endif; ?>
		</div>

		<h1 class="article-header__title"><?php the_title(); ?></h1>

		<?php if ( $deck ) : ?>
			<p class="article-header__deck"><?php echo esc_html( $deck ); ?></p>
		<?php endif; ?>

		<div class="article-header__meta">
			<a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" class="article-header__author-link">
				<div class="article-header__author-avatar">
					<?php echo get_avatar( $author_id, 36, '', esc_attr( get_the_author() ), [ 'class' => '' ] ); ?>
				</div>
				<span class="article-header__author-name"><?php echo esc_html( get_the_author() ); ?></span>
			</a>

			<span class="meta__sep" aria-hidden="true">&middot;</span>

			<time class="meta" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>

			<span class="meta__sep" aria-hidden="true">&middot;</span>
			<?php bellman_the_reading_time(); ?>

			<!-- Audio read-aloud (Web Speech API) -->
			<button
				id="audio-reader-btn"
				class="audio-reader-btn"
				aria-label="<?php esc_attr_e( 'Listen to this article', 'bellman-ng' ); ?>"
				type="button"
			>
				<svg class="audio-reader-btn__icon--play" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
				<svg class="audio-reader-btn__icon--pause" width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" style="display:none"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
				<span class="audio-reader-btn__bars" aria-hidden="true">
					<span class="audio-reader-btn__bar"></span>
					<span class="audio-reader-btn__bar"></span>
					<span class="audio-reader-btn__bar"></span>
					<span class="audio-reader-btn__bar"></span>
				</span>
				<span class="audio-reader-btn__label"><?php esc_html_e( 'Listen', 'bellman-ng' ); ?></span>
			</button>
		</div><!-- /.article-header__meta -->

		<!-- Row 2: share buttons on their own line -->
		<div class="article-header__share">
			<span class="share-buttons__label"><?php esc_html_e( 'Share:', 'bellman-ng' ); ?></span>
			<div class="share-buttons">
				<a href="https://twitter.com/intent/tweet?url=<?php echo rawurlencode( $permalink ); ?>&text=<?php echo rawurlencode( $title ); ?>"
				   class="share-btn share-btn--twitter"
				   target="_blank"
				   rel="noopener noreferrer"
				   aria-label="<?php esc_attr_e( 'Share on Twitter', 'bellman-ng' ); ?>">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.742l7.727-8.843L1.254 2.25H8.08l4.261 5.636 5.902-5.636zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					X
				</a>
				<a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo rawurlencode( $permalink ); ?>"
				   class="share-btn share-btn--facebook"
				   target="_blank"
				   rel="noopener noreferrer"
				   aria-label="<?php esc_attr_e( 'Share on Facebook', 'bellman-ng' ); ?>">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
					Facebook
				</a>
				<a href="https://wa.me/?text=<?php echo rawurlencode( $title . ' ' . $permalink ); ?>"
				   class="share-btn share-btn--whatsapp"
				   target="_blank"
				   rel="noopener noreferrer"
				   aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'bellman-ng' ); ?>">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.123.557 4.116 1.529 5.845L0 24l6.306-1.506A11.956 11.956 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 0 1-5.002-1.366l-.359-.214-3.724.889.921-3.617-.234-.372A9.818 9.818 0 1 1 12 21.818z"/></svg>
					WhatsApp
				</a>
			</div><!-- /.share-buttons -->
		</div><!-- /.article-header__share -->

	</header>

	<!-- Featured image -->
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="article-featured-image">
			<?php the_post_thumbnail( 'bellman-hero', [
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'alt'           => the_title_attribute( [ 'echo' => false ] ),
			] ); ?>
			<?php $caption = get_the_post_thumbnail_caption(); ?>
			<?php if ( $caption ) : ?>
				<figcaption><?php echo wp_kses_post( $caption ); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<!-- Article body (in-article ad injected via bellman_inject_ad_after_paragraph filter) -->
	<div class="article-body content-area">
		<?php the_content(); ?>
	</div>

	<!-- Tags -->
	<?php
	$tags = get_the_tags();
	if ( $tags ) :
	?>
	<footer class="article-footer">
		<ul class="tag-list" aria-label="<?php esc_attr_e( 'Article tags', 'bellman-ng' ); ?>">
			<?php foreach ( $tags as $tag ) : ?>
				<li class="tag-list__item">
					<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
						<?php echo esc_html( $tag->name ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</footer>
	<?php endif; ?>

</article>
