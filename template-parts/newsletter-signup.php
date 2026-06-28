<?php
/**
 * Newsletter signup block.
 *
 * Usage:
 *   get_template_part( 'template-parts/newsletter', 'signup' )
 *   get_template_part( 'template-parts/newsletter', 'signup', [ 'variant' => 'inline' ] )
 *
 * Variants:
 *   default  — full-width dark block (homepage sections)
 *   inline   — narrower, used mid-article
 *
 * To wire up a real service: replace the <form> action and add your
 * Mailchimp / ConvertKit hidden inputs inside the form.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$variant      = isset( $args['variant'] ) ? $args['variant'] : 'default';
$block_class  = 'newsletter-block';
if ( 'inline' === $variant ) {
	$block_class .= ' newsletter-block--inline';
}
?>
<div class="<?php echo esc_attr( $block_class ); ?>">
	<span class="newsletter-block__eyebrow"><?php esc_html_e( 'Free Newsletter', 'bellman-ng' ); ?></span>

	<h2 class="newsletter-block__heading">
		<?php esc_html_e( 'The Bellman NG Morning Brief', 'bellman-ng' ); ?>
	</h2>

	<p class="newsletter-block__subtext">
		<?php esc_html_e( 'The five stories shaping Nigeria — delivered to your inbox every weekday at 7am.', 'bellman-ng' ); ?>
	</p>

	<!-- Replace action="#" with your newsletter service endpoint -->
	<form
		class="newsletter-block__form"
		action="#"
		method="post"
		aria-label="<?php esc_attr_e( 'Subscribe to newsletter', 'bellman-ng' ); ?>"
		novalidate
	>
		<?php wp_nonce_field( 'bellman_newsletter_signup', 'bellman_nl_nonce' ); ?>

		<input
			type="email"
			name="email"
			class="newsletter-block__input"
			placeholder="<?php esc_attr_e( 'Your email address', 'bellman-ng' ); ?>"
			required
			autocomplete="email"
			aria-label="<?php esc_attr_e( 'Email address', 'bellman-ng' ); ?>"
		/>

		<button type="submit" class="newsletter-block__submit">
			<?php esc_html_e( 'Subscribe', 'bellman-ng' ); ?>
		</button>
	</form>

	<p class="newsletter-block__disclaimer">
		<?php esc_html_e( 'No spam. Unsubscribe at any time. By subscribing you agree to our Privacy Policy.', 'bellman-ng' ); ?>
	</p>
</div>
