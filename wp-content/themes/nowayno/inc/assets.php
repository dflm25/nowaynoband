<?php
/**
 * Front-end and editor assets.
 *
 * @package NoWayNo
 */

namespace NoWayNo\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Global stylesheet and the motion module.
 */
function enqueue_assets() {
	wp_enqueue_style(
		'nowayno',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		NOWAYNO_THEME_VERSION
	);

	// Script modules load deferred, so they never block rendering.
	wp_enqueue_script_module(
		'nowayno-motion',
		get_theme_file_uri( 'assets/js/motion.js' ),
		array(),
		NOWAYNO_THEME_VERSION
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets' );

/**
 * Per-block stylesheets: each one loads only on pages where its block is used.
 *
 * File name convention: assets/css/blocks/{namespace}-{block}.css
 * (e.g. core-gallery.css → core/gallery).
 */
function enqueue_block_styles() {
	$files = glob( get_theme_file_path( 'assets/css/blocks/*.css' ) );

	foreach ( (array) $files as $path ) {
		$slug       = basename( $path, '.css' );
		$parts      = explode( '-', $slug, 2 );
		$block_name = $parts[0] . '/' . $parts[1];

		wp_enqueue_block_style(
			$block_name,
			array(
				'handle' => 'nowayno-' . $slug,
				'src'    => get_theme_file_uri( 'assets/css/blocks/' . $slug . '.css' ),
				'path'   => $path,
				'ver'    => NOWAYNO_THEME_VERSION,
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\enqueue_block_styles' );

/**
 * Flags JS before first paint so reveal animations never flash content.
 * Content stays visible when JS is off or reduced motion is requested.
 */
function print_motion_flag() {
	wp_print_inline_script_tag(
		"(function(d){if(!window.matchMedia||!matchMedia('(prefers-reduced-motion: reduce)').matches){d.documentElement.classList.add('nwn-motion');}})(document);"
	);
}
add_action( 'wp_head', __NAMESPACE__ . '\\print_motion_flag', 1 );

/**
 * Preloads the display face used by the hero headline (the LCP text).
 */
function preload_fonts() {
	printf(
		'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
		esc_url( get_theme_file_uri( 'assets/fonts/barlow-condensed/barlow-condensed-latin-800-normal.woff2' ) )
	);
}
add_action( 'wp_head', __NAMESPACE__ . '\\preload_fonts', 2 );
