<?php
/**
 * Queries: featured release, concerts, and default ordering for Query Loops.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Orders releases by release date, newest first, keeping undated ones (last).
 *
 * @param array $args WP_Query arguments.
 * @return array
 */
function with_release_date_order( array $args ) {
	$clause = array(
		'relation'     => 'OR',
		'release_date' => array(
			'key'     => 'nwn_release_date',
			'compare' => 'EXISTS',
		),
		array(
			'key'     => 'nwn_release_date',
			'compare' => 'NOT EXISTS',
		),
	);

	$args['meta_query'] = empty( $args['meta_query'] ) // phpcs:ignore WordPress.DB.SlowDBQuery
		? $clause
		: array( $args['meta_query'], $clause );
	$args['orderby']    = array(
		'release_date' => 'DESC',
		'date'         => 'DESC',
	);
	unset( $args['meta_key'], $args['order'] );

	return $args;
}

/**
 * The release marked as featured (newest first), else the newest release.
 *
 * @return \WP_Post|null
 */
function get_featured_release() {
	$base = array(
		'post_type'      => RELEASE,
		'posts_per_page' => 1,
		'no_found_rows'  => true,
	);

	$featured = get_posts(
		with_release_date_order(
			$base + array(
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'key'   => 'nwn_featured',
						'value' => '1',
					),
				),
			)
		)
	);
	if ( $featured ) {
		return $featured[0];
	}

	$latest = get_posts( with_release_date_order( $base ) );
	return $latest ? $latest[0] : null;
}

/**
 * Concerts, chronological for upcoming and reverse for past ones.
 *
 * A concert counts as upcoming for its whole day.
 *
 * @param string $show  upcoming|past|all.
 * @param int    $count Maximum number of items (-1 for all).
 * @return \WP_Post[]
 */
function get_events( $show = 'upcoming', $count = 6 ) {
	$today = current_time( 'Y-m-d' );
	$args  = array(
		'post_type'      => EVENT,
		'posts_per_page' => $count,
		'no_found_rows'  => true,
		'meta_key'       => 'nwn_event_date', // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'        => 'meta_value',
		'order'          => 'past' === $show ? 'DESC' : 'ASC',
	);

	if ( 'upcoming' === $show || 'past' === $show ) {
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'key'     => 'nwn_event_date',
				'value'   => $today,
				'compare' => 'upcoming' === $show ? '>=' : '<',
				'type'    => 'CHAR',
			),
		);
	}

	return get_posts( $args );
}

/**
 * Default order for Query Loops listing releases (newest release date first)
 * and members (the "Order" field), both on the front end and in the editor.
 *
 * @param array $vars WP_Query arguments.
 * @return array
 */
function default_query_order( $vars ) {
	$type = isset( $vars['post_type'] ) ? $vars['post_type'] : '';

	if ( RELEASE === $type ) {
		$vars = with_release_date_order( $vars );
	} elseif ( MEMBER === $type ) {
		$vars['orderby'] = array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		);
		unset( $vars['order'] );
	}

	return $vars;
}
add_filter( 'query_loop_block_query_vars', __NAMESPACE__ . '\\default_query_order' );

/**
 * Same ordering for the editor preview, which fetches through REST.
 *
 * @param array            $args    WP_Query arguments.
 * @param \WP_REST_Request $request Request.
 * @return array
 */
function rest_query_order( $args, $request ) {
	if ( 'edit' !== $request->get_param( 'context' ) || $request->get_param( 'orderby' ) && 'date' !== $request->get_param( 'orderby' ) ) {
		return $args;
	}
	return default_query_order( $args );
}
add_filter( 'rest_' . RELEASE . '_query', __NAMESPACE__ . '\\rest_query_order', 10, 2 );
add_filter( 'rest_' . MEMBER . '_query', __NAMESPACE__ . '\\rest_query_order', 10, 2 );

/**
 * The releases archive (main query) lists newest release date first too.
 *
 * @param \WP_Query $query Query.
 */
function release_archive_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( RELEASE ) ) {
		return;
	}
	foreach ( with_release_date_order( $query->query_vars ) as $key => $value ) {
		$query->set( $key, $value );
	}
	$query->set( 'order', '' );
}
add_action( 'pre_get_posts', __NAMESPACE__ . '\\release_archive_order' );

/**
 * Published music videos with a valid YouTube link, newest first.
 *
 * Videos are never hosted on this server: only the YouTube URL is stored.
 * Entries without a recognisable YouTube link are skipped so a typo never
 * shows a broken player.
 *
 * @param int $count Maximum number of videos.
 * @return array[] View models from get_video_data().
 */
function get_videos( $count = 3 ) {
	$posts = get_posts(
		array(
			'post_type'      => VIDEO,
			'posts_per_page' => 50,
			'no_found_rows'  => true,
		)
	);

	$videos = array_filter(
		array_map( __NAMESPACE__ . '\\get_video_data', $posts ),
		static fn( $video ) => $video && $video['youtube_id']
	);

	return array_slice( array_values( $videos ), 0, max( 1, (int) $count ) );
}

/**
 * Whether there is at least one video to show.
 *
 * @return bool
 */
function has_videos() {
	static $has = null;
	if ( null === $has ) {
		$has = (bool) get_videos( 1 );
	}
	return $has;
}
