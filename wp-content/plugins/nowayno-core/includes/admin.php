<?php
/**
 * Admin list screens: useful columns and ordering.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * @param array $columns Columns.
 * @return array
 */
function event_columns( $columns ) {
	$date = $columns['date'];
	unset( $columns['date'] );

	$columns['nwn_event_date'] = __( 'Concert date', 'nowayno-core' );
	$columns['nwn_event_city'] = __( 'City', 'nowayno-core' );
	$columns['nwn_status']     = __( 'Status', 'nowayno-core' );
	$columns['date']           = $date;
	return $columns;
}
add_filter( 'manage_' . EVENT . '_posts_columns', __NAMESPACE__ . '\\event_columns' );

/**
 * @param array $columns Columns.
 * @return array
 */
function release_columns( $columns ) {
	$date = $columns['date'];
	unset( $columns['date'] );

	$columns['nwn_release_type'] = __( 'Type', 'nowayno-core' );
	$columns['nwn_release_date'] = __( 'Release date', 'nowayno-core' );
	$columns['nwn_featured']     = __( 'Featured', 'nowayno-core' );
	$columns['date']             = $date;
	return $columns;
}
add_filter( 'manage_' . RELEASE . '_posts_columns', __NAMESPACE__ . '\\release_columns' );

/**
 * @param array $columns Columns.
 * @return array
 */
function member_columns( $columns ) {
	$columns['nwn_member_role'] = __( 'Role', 'nowayno-core' );
	return $columns;
}
add_filter( 'manage_' . MEMBER . '_posts_columns', __NAMESPACE__ . '\\member_columns' );

/**
 * Prints custom column values.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function render_column( $column, $post_id ) {
	switch ( $column ) {
		case 'nwn_event_date':
			$event = get_event_data( $post_id );
			if ( $event && $event['datetime'] ) {
				echo esc_html( wp_date( get_option( 'date_format' ) . ' H:i', strtotime( $event['datetime'] ) ) );
			} else {
				// Without a date the concert can't be placed as upcoming or past.
				echo '<strong>' . esc_html__( 'No date: not shown on the site', 'nowayno-core' ) . '</strong>';
			}
			break;
		case 'nwn_event_city':
		case 'nwn_member_role':
			echo esc_html( get_post_meta( $post_id, $column, true ) ?: '—' );
			break;
		case 'nwn_status':
			$event = get_event_data( $post_id );
			echo esc_html( $event ? $event['status_label'] : '—' );
			break;
		case 'nwn_release_type':
			$release = get_release_data( $post_id );
			echo esc_html( $release ? $release['type_label'] : '—' );
			break;
		case 'nwn_release_date':
			$value = get_post_meta( $post_id, 'nwn_release_date', true );
			echo esc_html( $value ? wp_date( get_option( 'date_format' ), strtotime( $value ) ) : '—' );
			break;
		case 'nwn_featured':
			echo get_post_meta( $post_id, 'nwn_featured', true ) ? '★' : '';
			break;
	}
}
add_action( 'manage_' . EVENT . '_posts_custom_column', __NAMESPACE__ . '\\render_column', 10, 2 );
add_action( 'manage_' . RELEASE . '_posts_custom_column', __NAMESPACE__ . '\\render_column', 10, 2 );
add_action( 'manage_' . MEMBER . '_posts_custom_column', __NAMESPACE__ . '\\render_column', 10, 2 );

/**
 * Sortable concert date column, and concerts listed by date by default.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function event_sortable_columns( $columns ) {
	$columns['nwn_event_date'] = 'nwn_event_date';
	return $columns;
}
add_filter( 'manage_edit-' . EVENT . '_sortable_columns', __NAMESPACE__ . '\\event_sortable_columns' );

/**
 * @param \WP_Query $query Admin list query.
 */
function admin_event_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || EVENT !== $query->get( 'post_type' ) ) {
		return;
	}
	$orderby = $query->get( 'orderby' );
	if ( $orderby && 'nwn_event_date' !== $orderby ) {
		return;
	}
	// EXISTS OR NOT EXISTS: a plain meta_key would hide concerts without a date,
	// and those are exactly the ones the editor needs to find and fix.
	$query->set(
		'meta_query', // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'relation'   => 'OR',
			'event_date' => array(
				'key'     => 'nwn_event_date',
				'compare' => 'EXISTS',
			),
			array(
				'key'     => 'nwn_event_date',
				'compare' => 'NOT EXISTS',
			),
		)
	);
	$query->set(
		'orderby',
		array(
			'event_date' => $query->get( 'order' ) ? $query->get( 'order' ) : 'DESC',
			'date'       => 'DESC',
		)
	);
}
add_action( 'pre_get_posts', __NAMESPACE__ . '\\admin_event_order' );
