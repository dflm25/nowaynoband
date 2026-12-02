<?php
/**
 * Title: Music: discography
 * Slug: nowayno/section-music
 * Categories: nowayno-sections
 * Keywords: music, discography, releases, albums
 * Description: Oversized heading and an asymmetric grid of releases (newest first).
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

$nwn_archive = function_exists( 'get_post_type_archive_link' ) ? get_post_type_archive_link( 'nwn_release' ) : '';
?>
<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( _x( 'music', 'section anchor', 'nowayno' ) ); ?>","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|70"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( _x( 'music', 'section anchor', 'nowayno' ) ); ?>" class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:columns {"verticalAlignment":"bottom","align":"wide","className":"nwn-section-head","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-bottom nwn-section-head">
		<!-- wp:column {"verticalAlignment":"bottom","width":"66.66%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:66.66%">
			<!-- wp:paragraph {"className":"nwn-index"} -->
			<p class="nwn-index"><?php echo esc_html( '01 / ' . __( 'Music', 'nowayno' ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"nwn-reveal-text","fontSize":"display"} -->
			<h2 class="wp-block-heading nwn-reveal-text has-display-font-size"><?php esc_html_e( 'Discography', 'nowayno' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"bottom","width":"33.33%"} -->
		<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:33.33%">
			<!-- wp:paragraph {"textColor":"text-secondary"} -->
			<p class="has-text-secondary-color has-text-color"><?php esc_html_e( 'Every release, loud and in order. Start with the newest and work your way back.', 'nowayno' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:query {"queryId":101,"query":{"perPage":5,"pages":0,"offset":0,"postType":"nwn_release","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"nwn-reveal"} -->
	<div class="wp-block-query alignwide nwn-reveal">
		<!-- wp:post-template {"className":"is-style-nwn-discography"} -->
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","scale":"cover","sizeSlug":"large"} /-->

			<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"nowayno/release","args":{"key":"meta-line"}}}},"className":"is-style-nwn-label nwn-no-rule"} -->
			<p class="is-style-nwn-label nwn-no-rule"></p>
			<!-- /wp:paragraph -->

			<!-- wp:post-title {"level":3,"isLink":true} /-->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"textColor":"text-secondary"} -->
			<p class="has-text-secondary-color has-text-color"><?php esc_html_e( 'New music is on the way.', 'nowayno' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

	<!-- wp:buttons {"align":"wide"} -->
	<div class="wp-block-buttons alignwide">
		<!-- wp:button {"className":"is-style-nwn-ghost"} -->
		<div class="wp-block-button is-style-nwn-ghost"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $nwn_archive ? $nwn_archive : home_url( '/' ) ); ?>"><?php esc_html_e( 'All music →', 'nowayno' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
