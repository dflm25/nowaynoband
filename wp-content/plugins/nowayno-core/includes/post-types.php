<?php
/**
 * Custom post types.
 *
 * Releases have public pages (/music/{release}). Concerts, members and videos
 * are shown only through blocks, so they get no front-end URLs of their own.
 * Members are "publicly queryable" anyway: the core Query Loop block only lists
 * viewable post types. Their single views redirect to the homepage.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

const RELEASE = 'nwn_release';
const EVENT   = 'nwn_event';
const MEMBER  = 'nwn_member';
const VIDEO   = 'nwn_video';

/**
 * Registers all post types.
 */
function register_post_types() {
	$shared = array(
		'show_in_rest' => true,
		'show_ui'      => true,
		'map_meta_cap' => true,
	);

	register_post_type(
		RELEASE,
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'               => __( 'Releases', 'nowayno-core' ),
					'singular_name'      => __( 'Release', 'nowayno-core' ),
					'add_new_item'       => __( 'Add release', 'nowayno-core' ),
					'edit_item'          => __( 'Edit release', 'nowayno-core' ),
					'all_items'          => __( 'All releases', 'nowayno-core' ),
					'search_items'       => __( 'Search releases', 'nowayno-core' ),
					'not_found'          => __( 'No releases found.', 'nowayno-core' ),
					'featured_image'     => __( 'Cover art', 'nowayno-core' ),
					'set_featured_image' => __( 'Set cover art', 'nowayno-core' ),
					'menu_name'          => __( 'Music', 'nowayno-core' ),
				),
				'public'        => true,
				'has_archive'   => true,
				'menu_icon'     => 'dashicons-album',
				'menu_position' => 5,
				'rewrite'       => array(
					'slug'       => _x( 'music', 'release URL slug', 'nowayno-core' ),
					'with_front' => false,
				),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields', 'revisions' ),
			)
		)
	);

	register_post_type(
		EVENT,
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'          => __( 'Concerts', 'nowayno-core' ),
					'singular_name' => __( 'Concert', 'nowayno-core' ),
					'add_new_item'  => __( 'Add concert', 'nowayno-core' ),
					'edit_item'     => __( 'Edit concert', 'nowayno-core' ),
					'all_items'     => __( 'All concerts', 'nowayno-core' ),
					'search_items'  => __( 'Search concerts', 'nowayno-core' ),
					'not_found'     => __( 'No concerts found.', 'nowayno-core' ),
					'menu_name'     => __( 'Concerts', 'nowayno-core' ),
				),
				'public'        => false,
				'menu_icon'     => 'dashicons-tickets-alt',
				'menu_position' => 6,
				'supports'      => array( 'title', 'custom-fields' ),
			)
		)
	);

	register_post_type(
		MEMBER,
		array_merge(
			$shared,
			array(
				'labels'              => array(
					'name'               => __( 'Band members', 'nowayno-core' ),
					'singular_name'      => __( 'Band member', 'nowayno-core' ),
					'add_new_item'       => __( 'Add band member', 'nowayno-core' ),
					'edit_item'          => __( 'Edit band member', 'nowayno-core' ),
					'all_items'          => __( 'All members', 'nowayno-core' ),
					'not_found'          => __( 'No band members found.', 'nowayno-core' ),
					'featured_image'     => __( 'Portrait', 'nowayno-core' ),
					'set_featured_image' => __( 'Set portrait', 'nowayno-core' ),
					'menu_name'          => __( 'Band', 'nowayno-core' ),
				),
				'public'              => false,
				'publicly_queryable'  => true,
				'exclude_from_search' => true,
				'rewrite'             => false,
				'query_var'           => false,
				'menu_icon'           => 'dashicons-groups',
				'menu_position'       => 7,
				// page-attributes exposes "Order", used to sort the line-up.
				'supports'            => array( 'title', 'excerpt', 'thumbnail', 'custom-fields', 'page-attributes' ),
			)
		)
	);

	register_post_type(
		VIDEO,
		array_merge(
			$shared,
			array(
				'labels'        => array(
					'name'               => __( 'Videos', 'nowayno-core' ),
					'singular_name'      => __( 'Video', 'nowayno-core' ),
					'add_new_item'       => __( 'Add video', 'nowayno-core' ),
					'edit_item'          => __( 'Edit video', 'nowayno-core' ),
					'all_items'          => __( 'All videos', 'nowayno-core' ),
					'not_found'          => __( 'No videos found.', 'nowayno-core' ),
					'featured_image'     => __( 'Thumbnail', 'nowayno-core' ),
					'set_featured_image' => __( 'Set thumbnail', 'nowayno-core' ),
					'menu_name'          => __( 'Videos', 'nowayno-core' ),
				),
				'public'        => false,
				'menu_icon'     => 'dashicons-video-alt3',
				'menu_position' => 8,
				'supports'      => array( 'title', 'excerpt', 'thumbnail', 'custom-fields' ),
			)
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register_post_types' );

/**
 * Members have no page of their own: send stray single views to the homepage.
 */
function redirect_member_singles() {
	if ( is_singular( MEMBER ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', __NAMESPACE__ . '\\redirect_member_singles' );
