<?php
/**
 * Title: More releases
 * Slug: nowayno/template-release-more
 * Inserter: no
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"var:preset|spacing|50"},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"align":"wide","className":"nwn-reveal-text","fontSize":"xx-large"} -->
	<h2 class="wp-block-heading alignwide nwn-reveal-text has-xx-large-font-size"><?php esc_html_e( 'Discography', 'nowayno' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":202,"query":{"perPage":5,"pages":0,"offset":0,"postType":"nwn_release","order":"desc","orderBy":"date","inherit":false},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"className":"is-style-nwn-discography"} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"cover","sizeSlug":"large"} /-->

			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"nowayno/release","args":{"key":"meta-line"}}}},"className":"is-style-nwn-label nwn-no-rule"} -->
			<p class="is-style-nwn-label nwn-no-rule"></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-title {"level":3,"isLink":true} /-->
		<!-- /wp:post-template -->
	</div>
	<!-- /wp:query -->
</div>
<!-- /wp:group -->
