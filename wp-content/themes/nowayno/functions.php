<?php
/**
 * No Way No theme bootstrap.
 *
 * Presentation only: content types and data-driven blocks live in the
 * "No Way No Core" plugin (wp-content/plugins/nowayno-core).
 *
 * @package NoWayNo
 */

defined( 'ABSPATH' ) || exit;

define( 'NOWAYNO_THEME_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );

require_once get_theme_file_path( 'inc/setup.php' );
require_once get_theme_file_path( 'inc/assets.php' );
require_once get_theme_file_path( 'inc/block-styles.php' );
require_once get_theme_file_path( 'inc/patterns.php' );
require_once get_theme_file_path( 'inc/compat.php' );
