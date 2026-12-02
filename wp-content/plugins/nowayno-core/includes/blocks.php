<?php
/**
 * Block registration and block bindings.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Registers every block found in build/ (see build/blocks-manifest.php).
 */
function register_blocks() {
	$build = NOWAYNO_CORE_DIR . 'build';

	if ( ! file_exists( $build . '/blocks-manifest.php' ) ) {
		return;
	}

	wp_register_block_types_from_metadata_collection( $build, $build . '/blocks-manifest.php' );

	// Editor scripts read translations from this plugin's languages folder.
	foreach ( array( 'featured-release', 'events', 'videos', 'brand-logo' ) as $block ) {
		wp_set_script_translations( 'nowayno-' . $block . '-editor-script', 'nowayno-core', NOWAYNO_CORE_DIR . 'languages' );
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_blocks' );

/**
 * Adds a "No Way No" category to the block inserter.
 *
 * @param array $categories Block categories.
 * @return array
 */
function block_category( $categories ) {
	array_unshift(
		$categories,
		array(
			'slug'  => 'nowayno',
			'title' => __( 'No Way No', 'nowayno-core' ),
			'icon'  => null,
		)
	);
	return $categories;
}
add_filter( 'block_categories_all', __NAMESPACE__ . '\\block_category' );

/**
 * "Release details" binding source: lets core blocks inside a Query Loop show
 * formatted release data, e.g. a Paragraph bound to {"key":"meta-line"}
 * renders "EP · 2026".
 */
function register_bindings() {
	register_block_bindings_source(
		'nowayno/release',
		array(
			'label'              => __( 'Release details', 'nowayno-core' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => __NAMESPACE__ . '\\release_binding_value',
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_bindings' );

/**
 * @param array     $source_args Binding arguments ({"key": ...}).
 * @param \WP_Block $block       Bound block.
 * @return string|null
 */
function release_binding_value( $source_args, $block ) {
	$post_id = isset( $block->context['postId'] ) ? $block->context['postId'] : get_the_ID();
	$release = get_release_data( $post_id );
	if ( ! $release ) {
		return null;
	}

	switch ( isset( $source_args['key'] ) ? $source_args['key'] : '' ) {
		case 'type':
			return esc_html( $release['type_label'] );
		case 'year':
			return esc_html( $release['year'] );
		case 'meta-line':
			return esc_html( implode( ' · ', array_filter( array( $release['type_label'], $release['year'] ) ) ) );
	}
	return null;
}

/**
 * Whether the current request is the editor's server-side block preview.
 *
 * @return bool
 */
function is_editor_preview() {
	return wp_is_serving_rest_request() && current_user_can( 'edit_posts' );
}

/**
 * Placeholder shown only in the editor when a block has nothing to render.
 *
 * @param string $message Message.
 * @return string
 */
function editor_notice( $message ) {
	if ( ! is_editor_preview() ) {
		return '';
	}
	return '<div class="nwn-editor-notice">' . esc_html( $message ) . '</div>';
}
