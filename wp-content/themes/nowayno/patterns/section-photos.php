<?php
/**
 * Title: Photos: editorial mosaic
 * Slug: nowayno/section-photos
 * Categories: nowayno-sections, gallery
 * Keywords: photos, gallery, photography, live
 * Description: Bleeding outlined title over an asymmetric black-and-white photo mosaic. Add your photos to the gallery.
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( _x( 'photos', 'section anchor', 'nowayno' ) ); ?>","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0"},"blockGap":"0"}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( _x( 'photos', 'section anchor', 'nowayno' ) ); ?>" class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"nwn-index"} -->
		<p class="nwn-index"><?php echo esc_html( '05 / ' . __( 'Photos', 'nowayno' ) ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"is-style-nwn-label nwn-no-rule"} -->
		<p class="is-style-nwn-label nwn-no-rule"><?php esc_html_e( 'Backstage · Studio · Live', 'nowayno' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"align":"wide","className":"is-style-nwn-outline nwn-bleed nwn-photos-title","style":{"spacing":{"margin":{"top":"var:preset|spacing|20","bottom":"0"}}},"fontSize":"mega"} -->
	<h2 class="wp-block-heading alignwide is-style-nwn-outline nwn-bleed nwn-photos-title has-mega-font-size" style="margin-top:var(--wp--preset--spacing--20);margin-bottom:0"><?php esc_html_e( 'Photos', 'nowayno' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:gallery {"linkTo":"none","sizeSlug":"large","align":"wide","className":"is-style-nwn-mosaic nwn-reveal"} -->
	<figure class="wp-block-gallery alignwide has-nested-images columns-default is-cropped is-style-nwn-mosaic nwn-reveal"></figure>
	<!-- /wp:gallery -->
</section>
<!-- /wp:group -->
