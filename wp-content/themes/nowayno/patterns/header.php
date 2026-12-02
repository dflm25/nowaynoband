<?php
/**
 * Title: Header
 * Slug: nowayno/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: Compact header: circular symbol and minimal navigation.
 * Inserter: no
 *
 * @package NoWayNo
 */

$nwn_home = home_url( '/' );
?>
<!-- wp:group {"align":"full","className":"nwn-header","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignfull nwn-header" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:nowayno/brand-logo {"variant":"symbol","width":48} /-->

	<!-- wp:navigation {"overlayMenu":"mobile","icon":"menu","overlayBackgroundColor":"black","overlayTextColor":"white","layout":{"type":"flex","justifyContent":"right"},"style":{"spacing":{"blockGap":"var:preset|spacing|50"}}} -->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Music', 'nowayno' ); ?>","url":"<?php echo esc_url( $nwn_home . '#' . _x( 'music', 'section anchor', 'nowayno' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Band', 'nowayno' ); ?>","url":"<?php echo esc_url( $nwn_home . '#' . _x( 'band', 'section anchor', 'nowayno' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Live', 'nowayno' ); ?>","url":"<?php echo esc_url( $nwn_home . '#' . _x( 'live', 'section anchor', 'nowayno' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Videos', 'nowayno' ); ?>","url":"<?php echo esc_url( $nwn_home . '#' . _x( 'videos', 'section anchor', 'nowayno' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Booking', 'nowayno' ); ?>","url":"<?php echo esc_url( $nwn_home . '#' . _x( 'booking', 'section anchor', 'nowayno' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
	<!-- /wp:navigation -->
</div>
<!-- /wp:group -->
