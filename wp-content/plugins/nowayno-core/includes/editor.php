<?php
/**
 * Block editor integration: sidebar panels for the custom fields and the
 * client side of the "Release details" binding source.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Enqueues the editor script.
 */
function enqueue_editor_assets() {
	$asset_file = NOWAYNO_CORE_DIR . 'build/editor/index.asset.php';
	if ( ! file_exists( $asset_file ) ) {
		return;
	}
	$asset = require $asset_file;

	wp_enqueue_script(
		'nowayno-core-editor',
		NOWAYNO_CORE_URL . 'build/editor/index.js',
		$asset['dependencies'],
		$asset['version'],
		true
	);
	wp_set_script_translations( 'nowayno-core-editor', 'nowayno-core', NOWAYNO_CORE_DIR . 'languages' );

	wp_enqueue_style(
		'nowayno-core-editor',
		NOWAYNO_CORE_URL . 'build/editor/style-index.css',
		array(),
		$asset['version']
	);

	wp_add_inline_script(
		'nowayno-core-editor',
		'window.nowaynoCore = ' . wp_json_encode(
			array(
				'releaseTypes'  => release_types(),
				'eventStatuses' => event_statuses(),
			)
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', __NAMESPACE__ . '\\enqueue_editor_assets' );
