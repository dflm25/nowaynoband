<?php
/**
 * Title: Footer
 * Slug: nowayno/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: Full logo, booking contact, social links and credits.
 * Inserter: no
 *
 * @package NoWayNo
 */

?>
<!-- wp:group {"tagName":"div","align":"full","backgroundColor":"black","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|40"},"margin":{"top":"0"},"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"","wideSize":""}} -->
<div class="wp-block-group alignfull has-black-background-color has-background" style="margin-top:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--40)">
	<!-- wp:separator {"align":"wide","className":"is-style-nwn-red-line"} -->
	<hr class="wp-block-separator alignwide has-alpha-channel-opacity is-style-nwn-red-line"/>
	<!-- /wp:separator -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:nowayno/brand-logo {"variant":"full","width":360} /-->

		<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"is-style-nwn-label"} -->
			<p class="is-style-nwn-label"><?php esc_html_e( 'Booking & press', 'nowayno' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","textTransform":"uppercase","lineHeight":"1"}},"fontFamily":"display","fontSize":"x-large"} -->
			<p class="has-display-font-family has-x-large-font-size" style="font-weight:800;line-height:1;text-transform:uppercase"><a href="mailto:booking@example.com">booking@example.com</a></p>
			<!-- /wp:paragraph -->

			<!-- wp:social-links {"iconColor":"white","iconColorValue":"#FFFFFF","size":"has-normal-icon-size","className":"is-style-logos-only","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
			<ul class="wp-block-social-links has-normal-icon-size has-icon-color is-style-logos-only">
				<!-- wp:social-link {"url":"","service":"instagram"} /-->
				<!-- wp:social-link {"url":"","service":"spotify"} /-->
				<!-- wp:social-link {"url":"","service":"youtube"} /-->
				<!-- wp:social-link {"url":"","service":"tiktok"} /-->
			</ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30"}},"border":{"top":{"color":"var:preset|color|border","width":"1px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide" style="border-top-color:var(--wp--preset--color--border);border-top-width:1px;padding-top:var(--wp--preset--spacing--30)">
		<!-- wp:paragraph {"className":"is-style-nwn-label nwn-no-rule","textColor":"text-muted"} -->
		<p class="is-style-nwn-label nwn-no-rule has-text-muted-color has-text-color">© <?php echo esc_html( wp_date( 'Y' ) ); ?> No Way No</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"is-style-nwn-label nwn-no-rule","textColor":"text-muted"} -->
		<p class="is-style-nwn-label nwn-no-rule has-text-muted-color has-text-color"><a href="#"><?php esc_html_e( 'Back to top ↑', 'nowayno' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
