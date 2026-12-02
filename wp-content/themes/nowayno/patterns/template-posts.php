<?php
/**
 * Title: Posts list
 * Slug: nowayno/template-posts
 * Inserter: no
 *
 * @package NoWayNo
 */

?>
<!-- wp:heading {"level":1,"align":"wide","className":"nwn-reveal-text","fontSize":"display"} -->
<h1 class="wp-block-heading alignwide nwn-reveal-text has-display-font-size"><?php esc_html_e( 'News', 'nowayno' ); ?></h1>
<!-- /wp:heading -->

	<!-- wp:query {"queryId":200,"query":{"inherit":true},"align":"wide"} -->
	<div class="wp-block-query alignwide">
		<!-- wp:post-template {"className":"nwn-news"} -->
			<!-- wp:group {"className":"nwn-news__item","layout":{"type":"default"}} -->
			<div class="wp-block-group nwn-news__item">
				<!-- wp:post-date /-->
				<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"x-large"} /-->
				<!-- wp:post-excerpt {"excerptLength":28,"moreText":""} /-->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
			<!-- wp:query-pagination-previous /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next /-->
		<!-- /wp:query-pagination -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"textColor":"text-secondary"} -->
			<p class="has-text-secondary-color has-text-color"><?php esc_html_e( 'Nothing here yet.', 'nowayno' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->
