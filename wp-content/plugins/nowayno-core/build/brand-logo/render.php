<?php
/**
 * Brand logo block. Falls back symbol → full logo → site title, so a page
 * is never left without the band's name.
 *
 * @var array $attributes Block attributes.
 *
 * @package NoWayNo\Core
 */

defined( 'ABSPATH' ) || exit;

$nwn_variant = 'symbol' === $attributes['variant'] ? 'symbol' : 'full';
$nwn_logo_id = (int) get_option( 'nowayno_logo_' . $nwn_variant );
if ( ! $nwn_logo_id && 'symbol' === $nwn_variant ) {
	$nwn_logo_id = (int) get_option( 'nowayno_logo_full' );
}

$nwn_width = max( 24, min( 800, (int) $attributes['width'] ) );
$nwn_name  = get_bloginfo( 'name' );

if ( $nwn_logo_id && wp_attachment_is_image( $nwn_logo_id ) ) {
	$nwn_mark = wp_get_attachment_image(
		$nwn_logo_id,
		'full',
		false,
		array(
			'alt'      => $nwn_name,
			'loading'  => 'eager',
			'decoding' => 'async',
			'style'    => sprintf( 'width:%dpx;height:auto;', $nwn_width ),
		)
	);
} else {
	$nwn_mark = '<span class="nwn-brand-logo__text">' . esc_html( $nwn_name ) . '</span>';
}

$nwn_wrapper = get_block_wrapper_attributes(
	array( 'class' => 'nwn-brand-logo is-' . $nwn_variant )
);
?>
<div <?php echo $nwn_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $attributes['isLink'] ) : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
			<?php echo $nwn_mark; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</a>
	<?php else : ?>
		<?php echo $nwn_mark; // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php endif; ?>
</div>
