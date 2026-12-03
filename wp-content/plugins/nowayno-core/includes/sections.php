<?php
/**
 * Hides homepage sections that would be empty.
 *
 * A <section> group that contains the Music videos block is removed from the
 * page when there are no videos, together with the header menu link that
 * points to its anchor. Works on content already built from the patterns,
 * with no class or setting to add. The editor is unaffected: it always shows
 * the section so it can be edited.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Blocks whose section disappears when they have nothing to show.
 *
 * @return array<string, callable> Block name => "has content" check.
 */
function hideable_section_blocks() {
	return array(
		'nowayno/videos' => __NAMESPACE__ . '\\has_videos',
	);
}

/**
 * Whether a block tree contains a given block.
 *
 * @param array  $blocks Parsed blocks.
 * @param string $name   Block name.
 * @return bool
 */
function blocks_contain( array $blocks, $name ) {
	foreach ( $blocks as $block ) {
		if ( $name === $block['blockName'] || ( ! empty( $block['innerBlocks'] ) && blocks_contain( $block['innerBlocks'], $name ) ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Whether a parsed group block is a section that should be hidden.
 *
 * Only groups rendered as <section> count, so a wrapper around a whole page
 * is never removed.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function is_empty_section( array $block ) {
	if ( 'core/group' !== $block['blockName'] || 'section' !== ( $block['attrs']['tagName'] ?? '' ) || empty( $block['innerBlocks'] ) ) {
		return false;
	}
	foreach ( hideable_section_blocks() as $name => $has_content ) {
		if ( blocks_contain( $block['innerBlocks'], $name ) && ! $has_content() ) {
			return true;
		}
	}
	return false;
}

/**
 * Removes empty sections on the front end.
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function hide_empty_section( $content, $block ) {
	if ( is_admin() || is_editor_preview() ) {
		return $content;
	}
	return is_empty_section( $block ) ? '' : $content;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\\hide_empty_section', 10, 2 );

/**
 * Anchors of the hidden sections on the homepage.
 *
 * Read from the front page's content because the header (and its menu)
 * renders before the page body.
 *
 * @return string[]
 */
function hidden_section_anchors() {
	static $anchors = null;
	if ( null !== $anchors ) {
		return $anchors;
	}
	$anchors = array();

	$front = 'page' === get_option( 'show_on_front' ) ? get_post( (int) get_option( 'page_on_front' ) ) : null;
	if ( ! $front ) {
		return $anchors;
	}

	$walk = static function ( array $blocks ) use ( &$walk, &$anchors ) {
		foreach ( $blocks as $block ) {
			if ( is_empty_section( $block ) && ! empty( $block['attrs']['anchor'] ) ) {
				$anchors[] = $block['attrs']['anchor'];
			} elseif ( ! empty( $block['innerBlocks'] ) ) {
				$walk( $block['innerBlocks'] );
			}
		}
	};
	$walk( parse_blocks( $front->post_content ) );

	return $anchors;
}

/**
 * Removes menu links that point to a hidden section (e.g. "#videos").
 *
 * @param string $content Rendered block.
 * @param array  $block   Parsed block.
 * @return string
 */
function hide_link_to_empty_section( $content, $block ) {
	if ( is_admin() || is_editor_preview() ) {
		return $content;
	}
	$fragment = wp_parse_url( $block['attrs']['url'] ?? '', PHP_URL_FRAGMENT );
	return $fragment && in_array( $fragment, hidden_section_anchors(), true ) ? '' : $content;
}
add_filter( 'render_block_core/navigation-link', __NAMESPACE__ . '\\hide_link_to_empty_section', 10, 2 );
