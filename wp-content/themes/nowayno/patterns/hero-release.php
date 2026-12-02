<?php
/**
 * Title: Hero: featured release
 * Slug: nowayno/hero-release
 * Categories: nowayno-sections, featured
 * Keywords: hero, release, album, EP, listen
 * Description: Full-screen opening with the featured release (cover, title, Listen now) and a red marquee strip.
 * Viewport Width: 1440
 *
 * @package NoWayNo
 */

?>
<!-- wp:nowayno/featured-release {"isHero":true,"headingLevel":1,"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->

<!-- wp:group {"align":"full","backgroundColor":"red","textColor":"black","style":{"spacing":{"padding":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull has-black-color has-red-background-color has-text-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--20);padding-bottom:var(--wp--preset--spacing--20)">
	<!-- wp:paragraph {"className":"is-style-nwn-marquee","fontSize":"x-large"} -->
	<p class="is-style-nwn-marquee has-x-large-font-size"><?php echo esc_html( sprintf( /* translators: %s: release title. */ __( '%s — Out now on every platform ● No Way No ● Alternative rock ●', 'nowayno' ), 'MUTACIÓN' ) ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
