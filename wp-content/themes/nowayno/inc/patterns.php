<?php
/**
 * Pattern categories. Patterns themselves are auto-registered from /patterns.
 *
 * @package NoWayNo
 */

namespace NoWayNo\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers pattern categories.
 */
function register_pattern_categories() {
	register_block_pattern_category(
		'nowayno-sections',
		array(
			'label'       => __( 'No Way No: Sections', 'nowayno' ),
			'description' => __( 'Editorial homepage sections.', 'nowayno' ),
		)
	);
	register_block_pattern_category(
		'nowayno-pages',
		array(
			'label'       => __( 'No Way No: Pages', 'nowayno' ),
			'description' => __( 'Complete page layouts.', 'nowayno' ),
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_pattern_categories' );
