<?php
/**
 * Ad slot placeholder.
 *
 * Usage:
 *   get_template_part( 'template-parts/ad', 'slot' ) after set_query_var( 'bellman_slot_id', 'leaderboard' )
 *   OR direct include with $args = [ 'slot_id' => 'leaderboard' ]
 *
 * Slot IDs: leaderboard | mpu | in-article
 *
 * To use real ad tags: replace the inner div content with your
 * ad network script (Google AdSense, etc.).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$slot_id = get_query_var( 'bellman_slot_id', '' );

if ( empty( $slot_id ) && isset( $args['slot_id'] ) ) {
	$slot_id = $args['slot_id'];
}

$slot_classes = [
	'ad-slot',
	'ad-slot--' . sanitize_html_class( $slot_id ),
];

$slot_labels = [
	'leaderboard' => '728 × 90',
	'mpu'         => '300 × 250',
	'in-article'  => '300 × 250 (In-Article)',
];

$label = isset( $slot_labels[ $slot_id ] ) ? $slot_labels[ $slot_id ] : 'Ad';
?>
<div class="<?php echo esc_attr( implode( ' ', $slot_classes ) ); ?>" aria-hidden="true" role="presentation">
	<span><?php echo esc_html( $label ); ?></span>
</div>
