<?php
/**
 * Theme setup.
 *
 * @package NoWayNo
 */

namespace NoWayNo\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports and loads translations.
 */
function setup() {
	load_theme_textdomain( 'nowayno', get_template_directory() . '/languages' );

	// Same stylesheet in the editor and on the front end, so both look alike.
	add_editor_style( 'assets/css/theme.css' );

	// Core patterns don't fit this visual language; the theme ships its own.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );
