<?php
/**
 * Title: Releases archive
 * Slug: nowayno/template-release-archive
 * Inserter: no
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:paragraph {"className":"nwn-index"} -->
	<p class="nwn-index"><?php esc_html_e( 'Discography', 'nowayno' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:query-title {"type":"archive","showPrefix":false,"className":"nwn-reveal-text","fontSize":"display"} /-->

	<!-- wp:query {"queryId":201,"query":{"inherit":true},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"className":"is-style-nwn-discography"} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"cover","sizeSlug":"large"} /-->

			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"nowayno/release","args":{"key":"meta-line"}}}},"className":"is-style-nwn-label nwn-no-rule"} -->
			<p class="is-style-nwn-label nwn-no-rule"></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-title {"level":3,"isLink":true} /-->
		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:query-pagination-previous /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next /-->
		<!-- /wp:query-pagination -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
