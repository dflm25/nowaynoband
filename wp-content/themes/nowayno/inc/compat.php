<?php
/**
 * Companion plugin check.
 *
 * @package NoWayNo
 */

namespace NoWayNo\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Warns administrators when the companion plugin is inactive: the homepage
 * sections render releases, concerts, members and videos through its blocks.
 */
function companion_plugin_notice() {
	if ( defined( 'NOWAYNO_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	wp_admin_notice(
		esc_html__( 'The No Way No theme needs the "No Way No Core" plugin for releases, concerts, members and videos. Please activate it.', 'nowayno' ),
		array( 'type' => 'warning' )
	);
}
add_action( 'admin_notices', __NAMESPACE__ . '\\companion_plugin_notice' );
