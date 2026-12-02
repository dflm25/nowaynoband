<?php
/**
 * Brand settings: the official logo and the circular symbol.
 *
 * Stored as attachment IDs and edited from the "Brand logo" block, the same
 * way core's Site Logo works. The favicon uses core's Site Icon.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the brand settings (also exposed on /wp/v2/settings).
 */
function register_settings() {
	$settings = array(
		'nowayno_logo_full'   => __( 'Official No Way No logo (full)', 'nowayno-core' ),
		'nowayno_logo_symbol' => __( 'Official No Way No symbol (circular)', 'nowayno-core' ),
	);

	foreach ( $settings as $name => $description ) {
		register_setting(
			'general',
			$name,
			array(
				'type'              => 'integer',
				'description'       => $description,
				'default'           => 0,
				'sanitize_callback' => 'absint',
				'show_in_rest'      => true,
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_settings' );
