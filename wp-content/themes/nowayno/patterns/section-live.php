<?php
/**
 * Title: Live: upcoming concerts
 * Slug: nowayno/section-live
 * Categories: nowayno-sections
 * Keywords: tour, concerts, live, shows, dates
 * Description: Sticky title column beside a tour-poster list of upcoming concerts.
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( _x( 'live', 'section anchor', 'nowayno' ) ); ?>","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|60"},"margin":{"top":"0"}}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( _x( 'live', 'section anchor', 'nowayno' ) ); ?>" class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"33.33%"} -->
		<div class="wp-block-column" style="flex-basis:33.33%">
			<!-- wp:group {"className":"nwn-sticky","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group nwn-sticky">
				<!-- wp:paragraph {"className":"nwn-index"} -->
				<p class="nwn-index"><?php echo esc_html( '03 / ' . __( 'Live', 'nowayno' ) ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"className":"nwn-reveal-text","fontSize":"display"} -->
				<h2 class="wp-block-heading nwn-reveal-text has-display-font-size"><?php echo wp_kses( __( 'On<br>stage', 'nowayno' ), array( 'br' => array() ) ); ?></h2>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"textColor":"text-secondary"} -->
				<p class="has-text-secondary-color has-text-color"><?php esc_html_e( 'Where the songs really happen. Get your ticket before it\'s gone.', 'nowayno' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-nwn-ghost"} -->
					<div class="wp-block-button is-style-nwn-ghost"><a class="wp-block-button__link wp-element-button" href="#<?php echo esc_attr( _x( 'booking', 'section anchor', 'nowayno' ) ); ?>"><?php esc_html_e( 'Book the band', 'nowayno' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"66.66%"} -->
		<div class="wp-block-column" style="flex-basis:66.66%">
			<!-- wp:nowayno/events {"count":8,"className":"nwn-stagger"} /-->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
