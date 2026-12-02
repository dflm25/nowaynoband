<?php
/**
 * Read models: turn posts + meta into plain arrays for block templates.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Release view model.
 *
 * @param \WP_Post|int $post Release.
 * @return array|null
 */
function get_release_data( $post ) {
	$post = get_post( $post );
	if ( ! $post || RELEASE !== $post->post_type ) {
		return null;
	}

	$type  = get_post_meta( $post->ID, 'nwn_release_type', true );
	$types = release_types();
	$date  = get_post_meta( $post->ID, 'nwn_release_date', true );
	$ts    = $date ? strtotime( $date . ' 00:00:00' ) : false;

	$platforms = array();
	$known     = array(
		'nwn_spotify_url'       => 'Spotify',
		'nwn_apple_music_url'   => 'Apple Music',
		'nwn_youtube_music_url' => 'YouTube Music',
		'nwn_deezer_url'        => 'Deezer',
	);
	foreach ( $known as $key => $label ) {
		$url = get_post_meta( $post->ID, $key, true );
		if ( $url ) {
			$platforms[] = array(
				'label' => $label,
				'url'   => $url,
			);
		}
	}

	$listen_url = get_post_meta( $post->ID, 'nwn_listen_url', true );
	if ( ! $listen_url && $platforms ) {
		$listen_url = $platforms[0]['url'];
	}

	$today = current_time( 'Y-m-d' );

	return array(
		'id'         => $post->ID,
		'title'      => get_the_title( $post ),
		'permalink'  => get_permalink( $post ),
		'excerpt'    => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'type'       => $type,
		'type_label' => isset( $types[ $type ] ) ? $types[ $type ] : '',
		'date'       => $date,
		'year'       => $ts ? wp_date( 'Y', $ts ) : '',
		'is_future'  => $date && $date > $today,
		'is_recent'  => $ts && ( time() - $ts ) < 120 * DAY_IN_SECONDS,
		'cover_id'   => get_post_thumbnail_id( $post ),
		'listen_url' => $listen_url,
		'platforms'  => $platforms,
		'audio_url'  => wp_get_attachment_url( (int) get_post_meta( $post->ID, 'nwn_preview_audio_id', true ) ),
	);
}

/**
 * Concert view model.
 *
 * @param \WP_Post|int $post Concert.
 * @return array|null
 */
function get_event_data( $post ) {
	$post = get_post( $post );
	if ( ! $post || EVENT !== $post->post_type ) {
		return null;
	}

	$raw      = get_post_meta( $post->ID, 'nwn_event_date', true );
	$date     = $raw ? date_create_immutable( $raw, wp_timezone() ) : false;
	$status   = get_post_meta( $post->ID, 'nwn_event_status', true );
	$statuses = event_statuses();
	$status   = isset( $statuses[ $status ] ) ? $status : 'available';

	return array(
		'id'           => $post->ID,
		'title'        => get_the_title( $post ),
		'datetime'     => $date ? $date->format( 'c' ) : '',
		'day'          => $date ? wp_date( 'd', $date->getTimestamp() ) : '',
		'month'        => $date ? wp_date( 'M', $date->getTimestamp() ) : '',
		'year'         => $date ? wp_date( 'Y', $date->getTimestamp() ) : '',
		'weekday'      => $date ? wp_date( 'D', $date->getTimestamp() ) : '',
		'time'         => ( $date && '00:00' !== $date->format( 'H:i' ) ) ? wp_date( get_option( 'time_format' ), $date->getTimestamp() ) : '',
		'venue'        => get_post_meta( $post->ID, 'nwn_event_venue', true ),
		'city'         => get_post_meta( $post->ID, 'nwn_event_city', true ),
		'ticket_url'   => get_post_meta( $post->ID, 'nwn_event_ticket_url', true ),
		'status'       => $status,
		'status_label' => $statuses[ $status ],
	);
}

/**
 * Video view model.
 *
 * @param \WP_Post|int $post Video.
 * @return array|null
 */
function get_video_data( $post ) {
	$post = get_post( $post );
	if ( ! $post || VIDEO !== $post->post_type ) {
		return null;
	}

	$url = get_post_meta( $post->ID, 'nwn_video_url', true );

	return array(
		'id'         => $post->ID,
		'title'      => get_the_title( $post ),
		'excerpt'    => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'url'        => $url,
		'youtube_id' => parse_youtube_id( $url ),
		'thumb_id'   => get_post_thumbnail_id( $post ),
		'year'       => get_the_date( 'Y', $post ),
	);
}

/**
 * Extracts a YouTube video ID from the usual URL shapes.
 *
 * @param string $url Video URL.
 * @return string Empty when the URL is not a YouTube video.
 */
function parse_youtube_id( $url ) {
	if ( ! $url ) {
		return '';
	}
	$pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~';
	return preg_match( $pattern, $url, $m ) ? $m[1] : '';
}
