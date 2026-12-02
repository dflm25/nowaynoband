<?php
/**
 * Title: Booking
 * Slug: nowayno/section-booking
 * Categories: nowayno-sections, call-to-action
 * Keywords: booking, contact, press, EPK
 * Description: Poster-style call to action with booking email and press kit.
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"tagName":"section","anchor":"<?php echo esc_attr( _x( 'booking', 'section anchor', 'nowayno' ) ); ?>","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|80"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained"}} -->
<section id="<?php echo esc_attr( _x( 'booking', 'section anchor', 'nowayno' ) ); ?>" class="wp-block-group alignfull" style="margin-top:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80)">
	<!-- wp:group {"align":"wide","className":"is-style-nwn-poster nwn-reveal","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"}},"backgroundColor":"surface","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide is-style-nwn-poster nwn-reveal has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
		<!-- wp:paragraph {"className":"is-style-nwn-label","textColor":"white"} -->
		<p class="is-style-nwn-label has-white-color has-text-color"><?php echo esc_html( '06 / ' . __( 'Booking', 'nowayno' ) ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"className":"nwn-reveal-text","fontSize":"display"} -->
		<h2 class="wp-block-heading nwn-reveal-text has-display-font-size"><?php esc_html_e( 'Let\'s make noise', 'nowayno' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:columns {"verticalAlignment":"bottom","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|60"}}}} -->
		<div class="wp-block-columns are-vertically-aligned-bottom">
			<!-- wp:column {"verticalAlignment":"bottom","width":"50%"} -->
			<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:50%">
				<!-- wp:paragraph {"textColor":"text-secondary","fontSize":"large"} -->
				<p class="has-text-secondary-color has-text-color has-large-font-size"><?php esc_html_e( 'Concerts, festivals, press and collaborations. Tell us about your stage.', 'nowayno' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"verticalAlignment":"bottom","width":"50%"} -->
			<div class="wp-block-column is-vertically-aligned-bottom" style="flex-basis:50%">
				<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
				<div class="wp-block-buttons">
					<!-- wp:button -->
					<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="mailto:booking@example.com"><?php esc_html_e( 'Write to us', 'nowayno' ); ?></a></div>
					<!-- /wp:button -->

					<!-- wp:button {"className":"is-style-nwn-ghost"} -->
					<div class="wp-block-button is-style-nwn-ghost"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Press kit (EPK)', 'nowayno' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:column -->
		</div>
		<!-- /wp:columns -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
