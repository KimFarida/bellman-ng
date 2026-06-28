<?php
/**
 * Custom search form — styled to match Bellman NG design system.
 */
$unique_id = esc_attr( uniqid( 'search-form-' ) );
?>
<form role="search" method="get" class="bellman-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo $unique_id; ?>" class="screen-reader-text">
		<?php esc_html_e( 'Search for:', 'bellman-ng' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo $unique_id; ?>"
		class="bellman-search-form__input"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search The Bellman NG…', 'bellman-ng' ); ?>"
		autocomplete="off"
	>
	<button type="submit" class="bellman-search-form__submit" aria-label="<?php esc_attr_e( 'Submit search', 'bellman-ng' ); ?>">
		<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
			<circle cx="11" cy="11" r="8"/>
			<line x1="21" y1="21" x2="16.65" y2="16.65"/>
		</svg>
		<span><?php esc_html_e( 'Search', 'bellman-ng' ); ?></span>
	</button>
</form>
