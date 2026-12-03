<?php
/**
 * Post meta. Every field is exposed to the REST API so the block editor
 * (sidebar panels, block bindings, Query Loop) can read and edit it.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions, keyed by post type.
 *
 * @return array<string, array<string, array>>
 */
function meta_fields() {
	$url = array(
		'type'     => 'string',
		'format'   => 'uri',
		'sanitize' => 'esc_url_raw',
	);
	$text = array(
		'type'     => 'string',
		'sanitize' => 'sanitize_text_field',
	);

	return array(
		RELEASE => array(
			'nwn_release_type'      => array(
				'type'     => 'string',
				'enum'     => array_keys( release_types() ),
				'default'  => 'single',
				'sanitize' => __NAMESPACE__ . '\\sanitize_release_type',
			),
			'nwn_release_date'      => array(
				'type'     => 'string',
				'sanitize' => __NAMESPACE__ . '\\sanitize_date',
			),
			'nwn_featured'          => array(
				'type'    => 'boolean',
				'default' => false,
			),
			'nwn_listen_url'        => $url,
			'nwn_spotify_url'       => $url,
			'nwn_apple_music_url'   => $url,
			'nwn_youtube_music_url' => $url,
			'nwn_deezer_url'        => $url,
			'nwn_preview_audio_id'  => array(
				'type'     => 'integer',
				'default'  => 0,
				'sanitize' => 'absint',
			),
		),
		EVENT   => array(
			'nwn_event_date'       => array(
				'type'     => 'string',
				'sanitize' => __NAMESPACE__ . '\\sanitize_datetime',
			),
			'nwn_event_venue'      => $text,
			'nwn_event_city'       => $text,
			'nwn_event_ticket_url' => $url,
			'nwn_event_status'     => array(
				'type'     => 'string',
				'enum'     => array_keys( event_statuses() ),
				'default'  => 'available',
				'sanitize' => __NAMESPACE__ . '\\sanitize_event_status',
			),
		),
		MEMBER  => array(
			'nwn_member_role' => $text,
		),
		VIDEO   => array(
			'nwn_video_url' => $url,
		),
	);
}

/**
 * Registers the meta fields.
 */
function register_meta_fields() {
	foreach ( meta_fields() as $post_type => $fields ) {
		foreach ( $fields as $key => $field ) {
			$schema = array( 'type' => $field['type'] );
			if ( isset( $field['enum'] ) ) {
				$schema['enum'] = $field['enum'];
			}

			$args = array(
				'type'          => $field['type'],
				'single'        => true,
				'show_in_rest'  => array( 'schema' => $schema ),
				'auth_callback' => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			);
			if ( array_key_exists( 'default', $field ) ) {
				$args['default'] = $field['default'];
			}
			if ( isset( $field['sanitize'] ) ) {
				$args['sanitize_callback'] = $field['sanitize'];
			}

			register_post_meta( $post_type, $key, $args );
		}
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_meta_fields' );

/**
 * Keeps the plugin's fields out of the generic "Custom fields" box.
 *
 * They are edited in the "Details" panel, which knows each field's type and
 * format. Typing them by hand there saved wrong keys and free-text dates that
 * the site can't read. Saving through REST is unaffected: every field has its
 * own auth_callback.
 *
 * @param bool   $protected Whether the key is protected.
 * @param string $meta_key  Meta key.
 * @return bool
 */
function protect_meta_keys( $protected, $meta_key ) {
	return 0 === strpos( $meta_key, 'nwn_' ) ? true : $protected;
}
add_filter( 'is_protected_meta', __NAMESPACE__ . '\\protect_meta_keys', 10, 2 );

/**
 * Release types and their display labels.
 *
 * @return array<string, string>
 */
function release_types() {
	return array(
		'album'  => __( 'Album', 'nowayno-core' ),
		'ep'     => __( 'EP', 'nowayno-core' ),
		'single' => __( 'Single', 'nowayno-core' ),
	);
}

/**
 * Concert ticket statuses and their display labels.
 *
 * @return array<string, string>
 */
function event_statuses() {
	return array(
		'available' => __( 'Tickets', 'nowayno-core' ),
		'free'      => __( 'Free entry', 'nowayno-core' ),
		'soldout'   => __( 'Sold out', 'nowayno-core' ),
		'cancelled' => __( 'Cancelled', 'nowayno-core' ),
	);
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function sanitize_release_type( $value ) {
	return array_key_exists( $value, release_types() ) ? $value : 'single';
}

/**
 * @param mixed $value Raw value.
 * @return string
 */
function sanitize_event_status( $value ) {
	return array_key_exists( $value, event_statuses() ) ? $value : 'available';
}

/**
 * Keeps Y-m-d dates only.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function sanitize_date( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
}

/**
 * Keeps local Y-m-d\TH:i date-times (site timezone). Stored as text so
 * chronological order equals string order.
 *
 * @param mixed $value Raw value.
 * @return string
 */
function sanitize_datetime( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';
	if ( preg_match( '/^(\d{4}-\d{2}-\d{2})[T ](\d{2}:\d{2})/', $value, $m ) ) {
		return $m[1] . 'T' . $m[2];
	}
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value . 'T00:00' : '';
}
