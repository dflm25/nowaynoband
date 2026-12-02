<?php
/**
 * Title: Videos
 * Slug: nowayno/section-videos
 * Categories: nowayno-sections
 * Keywords: video, youtube, clips
 * Description: Sound-wave divider, heading and a screening layout of the latest music videos.
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( _x( 'videos', 'section anchor', 'nowayno' ) ); ?>","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|80"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( _x( 'videos', 'section anchor', 'nowayno' ) ); ?>" class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:separator {"align":"wide","className":"is-style-nwn-wave nwn-reveal"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-nwn-wave nwn-reveal"/>
	<!-- /wp:separator -->

	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:heading {"className":"nwn-reveal-text","fontSize":"display"} -->
		<h2 class="wp-block-heading nwn-reveal-text has-display-font-size"><?php esc_html_e( 'Videos', 'nowayno' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"nwn-index"} -->
		<p class="nwn-index"><?php echo esc_html( '04 / ' . __( 'On screen', 'nowayno' ) ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:nowayno/videos {"count":3,"align":"wide","className":"nwn-reveal"} /-->
</section>
<!-- /wp:group -->
