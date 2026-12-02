<?php
/**
 * Title: Page not found
 * Slug: nowayno/template-404
 * Inserter: no
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:paragraph {"className":"nwn-index"} -->
	<p class="nwn-index"><?php esc_html_e( 'Error 404', 'nowayno' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"className":"is-style-nwn-outline nwn-reveal-text","fontSize":"mega"} -->
	<h1 class="wp-block-heading is-style-nwn-outline nwn-reveal-text has-mega-font-size"><?php esc_html_e( 'No way', 'nowayno' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"text-secondary","fontSize":"large"} -->
	<p class="has-text-secondary-color has-text-color has-large-font-size"><?php esc_html_e( 'This page went off the setlist. Try a search or head back home.', 'nowayno' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr__( 'Search', 'nowayno' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Search', 'nowayno' ); ?>","style":{"dimensions":{"maxWidth":"560px"}}} /-->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'nowayno' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
