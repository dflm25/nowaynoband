<?php
/**
 * Link previews for social networks and chats (WhatsApp, Facebook,
 * Instagram DMs, Telegram, X, Slack…): Open Graph and Twitter Card tags.
 *
 * Image, first match wins:
 *   1. The featured image of the page or post being shared: a release's
 *      cover art, or, for the homepage, the featured image of the "Inicio"
 *      page (a band photo).
 *   2. The official full logo (Brand logo block), then core's site logo.
 *   3. On the homepage, the cover of the featured release.
 *   4. The site icon.
 *
 * Steps aside when an SEO plugin that prints the same tags is active.
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Whether another plugin already prints Open Graph tags.
 *
 * @return bool
 */
function social_tags_handled_elsewhere() {
	return defined( 'WPSEO_VERSION' )          // Yoast SEO.
		|| defined( 'RANK_MATH_VERSION' )      // Rank Math.
		|| defined( 'AIOSEO_VERSION' )         // All in One SEO.
		|| defined( 'SEOPRESS_VERSION' )       // SEOPress.
		|| class_exists( 'Jetpack' ) && \Jetpack::is_module_active( 'publicize' );
}

/**
 * Attachment ID of the image to share for the current request.
 *
 * @return int
 */
function social_image_id() {
	$candidates = array();

	if ( is_singular() && has_post_thumbnail() ) {
		$candidates[] = (int) get_post_thumbnail_id();
	}

	$candidates[] = (int) get_option( 'nowayno_logo_full' );
	$candidates[] = (int) get_theme_mod( 'custom_logo', get_option( 'site_logo' ) );

	if ( is_front_page() ) {
		$release = get_featured_release();
		if ( $release && has_post_thumbnail( $release ) ) {
			$candidates[] = (int) get_post_thumbnail_id( $release );
		}
	}

	$candidates[] = (int) get_option( 'site_icon' );

	foreach ( $candidates as $id ) {
		if ( $id && wp_attachment_is_image( $id ) ) {
			return $id;
		}
	}

	return 0;
}

/**
 * Title, description, URL and type for the current request.
 *
 * @return array{title:string,description:string,url:string,type:string}
 */
function social_context() {
	$site    = get_bloginfo( 'name' );
	$tagline = get_bloginfo( 'description' );

	if ( is_front_page() ) {
		// Settings → General → Tagline; else the excerpt of the "Inicio" page.
		$front = is_page() ? get_queried_object() : null;
		return array(
			'title'       => $site,
			'description' => $tagline ? $tagline : ( $front && has_excerpt( $front ) ? get_the_excerpt( $front ) : '' ),
			'url'         => home_url( '/' ),
			'type'        => 'website',
		);
	}

	if ( is_singular() ) {
		$post        = get_queried_object();
		$description = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );

		if ( RELEASE === $post->post_type ) {
			$release = get_release_data( $post );
			$line    = $release ? implode( ' · ', array_filter( array( $release['type_label'], $release['year'] ) ) ) : '';
			$type    = $release && $release['type_label'] ? 'music.album' : 'website';
			return array(
				'title'       => get_the_title( $post ) . ' — ' . $site,
				'description' => trim( $line . ( $line && $description ? '. ' : '' ) . $description ),
				'url'         => get_permalink( $post ),
				'type'        => $type,
			);
		}

		return array(
			'title'       => get_the_title( $post ) . ' — ' . $site,
			'description' => $description ? $description : $tagline,
			'url'         => get_permalink( $post ),
			'type'        => 'article',
		);
	}

	return array(
		'title'       => wp_get_document_title(),
		'description' => $tagline,
		'url'         => is_post_type_archive() ? get_post_type_archive_link( get_query_var( 'post_type' ) ) : home_url( add_query_arg( array() ) ),
		'type'        => 'website',
	);
}

/**
 * Prints the tags in <head>.
 */
function print_social_tags() {
	if ( social_tags_handled_elsewhere() || is_404() || is_search() ) {
		return;
	}

	$context = social_context();
	$tags    = array(
		'og:site_name'   => get_bloginfo( 'name' ),
		'og:locale'      => get_locale(),
		'og:type'        => $context['type'],
		'og:title'       => $context['title'],
		'og:description' => $context['description'],
		'og:url'         => $context['url'],
	);

	$image_id = social_image_id();
	// "large" (≤1024 px) keeps the file light enough for WhatsApp's preview;
	// small originals (a logo) are used as they are.
	$image = $image_id ? wp_get_attachment_image_src( $image_id, 'large' ) : false;
	if ( $image ) {
		$alt                     = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
		$tags['og:image']        = $image[0];
		$tags['og:image:width']  = $image[1];
		$tags['og:image:height'] = $image[2];
		$tags['og:image:alt']    = $alt ? $alt : get_bloginfo( 'name' );
		$mime                    = get_post_mime_type( $image_id );
		if ( $mime ) {
			$tags['og:image:type'] = $mime;
		}
	}

	echo "\n<!-- No Way No: link previews -->\n";
	if ( $context['description'] ) {
		printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $context['description'] ) );
	}
	foreach ( $tags as $property => $content ) {
		if ( '' !== (string) $content ) {
			printf( '<meta property="%s" content="%s" />' . "\n", esc_attr( $property ), esc_attr( $content ) );
		}
	}
	printf( '<meta name="twitter:card" content="%s" />' . "\n", $image ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', __NAMESPACE__ . '\\print_social_tags', 5 );
