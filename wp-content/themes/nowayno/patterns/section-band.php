<?php
/**
 * Title: Band: line-up
 * Slug: nowayno/section-band
 * Categories: nowayno-sections
 * Keywords: band, members, line-up, about
 * Description: Outlined heading, band statement and staggered member portraits.
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( _x( 'band', 'section anchor', 'nowayno' ) ); ?>","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|60"},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( _x( 'band', 'section anchor', 'nowayno' ) ); ?>" class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical","justifyContent":"right"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"nwn-index"} -->
		<p class="nwn-index"><?php echo esc_html( '02 / ' . __( 'The band', 'nowayno' ) ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"textAlign":"right","className":"is-style-nwn-outline nwn-reveal-text","fontSize":"mega"} -->
		<h2 class="wp-block-heading has-text-align-right is-style-nwn-outline nwn-reveal-text has-mega-font-size"><?php esc_html_e( 'No Way No', 'nowayno' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"41.66%"} -->
		<div class="wp-block-column" style="flex-basis:41.66%"></div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"58.33%"} -->
		<div class="wp-block-column" style="flex-basis:58.33%">
			<!-- wp:paragraph {"className":"nwn-reveal","style":{"typography":{"lineHeight":"1.1","fontWeight":"500"}},"fontFamily":"display","fontSize":"x-large"} -->
			<p class="nwn-reveal has-display-font-family has-x-large-font-size" style="font-weight:500;line-height:1.1"><?php esc_html_e( 'Alternative rock made with distortion, nerve and no permission asked. Write the band\'s story here: where it comes from, what it fights for, how it sounds live.', 'nowayno' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:query {"queryId":102,"query":{"perPage":8,"pages":0,"offset":0,"postType":"nwn_member","order":"asc","orderBy":"title","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"nwn-stagger"} -->
	<div class="wp-block-query alignwide nwn-stagger">
		<!-- wp:post-template {"className":"is-style-nwn-lineup"} -->
			<!-- wp:post-featured-image {"aspectRatio":"3/4","scale":"cover","sizeSlug":"large"} /-->

			<!-- wp:post-title {"level":3} /-->

			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"nwn_member_role"}}}},"className":"is-style-nwn-label"} -->
			<p class="is-style-nwn-label"></p>
			<!-- /wp:paragraph -->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</section>
<!-- /wp:group -->
