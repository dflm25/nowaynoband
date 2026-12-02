<?php
/**
 * Block style variations. Their CSS lives in assets/css/blocks/.
 *
 * @package NoWayNo
 */

namespace NoWayNo\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the block styles offered in the editor's Styles panel.
 */
function register_block_styles() {
	$styles = array(
		'core/paragraph'     => array(
			'nwn-label'   => _x( 'Label', 'block style', 'nowayno' ),
			'nwn-marquee' => _x( 'Marquee', 'block style', 'nowayno' ),
		),
		'core/heading'       => array(
			'nwn-outline' => _x( 'Outline', 'block style', 'nowayno' ),
		),
		'core/separator'     => array(
			'nwn-red-line' => _x( 'Red line', 'block style', 'nowayno' ),
			'nwn-wave'     => _x( 'Sound wave', 'block style', 'nowayno' ),
		),
		'core/image'         => array(
			'nwn-mono' => _x( 'Monochrome', 'block style', 'nowayno' ),
		),
		'core/gallery'       => array(
			'nwn-mosaic' => _x( 'Editorial mosaic', 'block style', 'nowayno' ),
		),
		'core/button'        => array(
			'nwn-ghost' => _x( 'Ghost', 'block style', 'nowayno' ),
		),
		'core/group'         => array(
			'nwn-poster' => _x( 'Poster frame', 'block style', 'nowayno' ),
		),
		'core/post-template' => array(
			'nwn-discography' => _x( 'Discography', 'block style', 'nowayno' ),
			'nwn-lineup'      => _x( 'Line-up', 'block style', 'nowayno' ),
		),
	);

	foreach ( $styles as $block => $variations ) {
		foreach ( $variations as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_block_styles' );
