<?php
/**
 * Plugin Name:       No Way No Core
 * Description:       Content model for the No Way No website: releases, concerts, band members and videos, with their editor fields and blocks.
 * Version:           1.0.0
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            No Way No
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nowayno-core
 * Domain Path:       /languages
 *
 * @package NoWayNo\Core
 */

namespace NoWayNo\Core;

defined( 'ABSPATH' ) || exit;

define( 'NOWAYNO_CORE_VERSION', '1.0.0' );
define( 'NOWAYNO_CORE_FILE', __FILE__ );
define( 'NOWAYNO_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'NOWAYNO_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once NOWAYNO_CORE_DIR . 'includes/post-types.php';
require_once NOWAYNO_CORE_DIR . 'includes/meta.php';
require_once NOWAYNO_CORE_DIR . 'includes/data.php';
require_once NOWAYNO_CORE_DIR . 'includes/queries.php';
require_once NOWAYNO_CORE_DIR . 'includes/settings.php';
require_once NOWAYNO_CORE_DIR . 'includes/blocks.php';
require_once NOWAYNO_CORE_DIR . 'includes/editor.php';
require_once NOWAYNO_CORE_DIR . 'includes/admin.php';
require_once NOWAYNO_CORE_DIR . 'includes/social.php';
require_once NOWAYNO_CORE_DIR . 'includes/sections.php';

/**
 * Loads PHP translations bundled with the plugin.
 */
function load_textdomain() {
	load_plugin_textdomain( 'nowayno-core', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', __NAMESPACE__ . '\\load_textdomain', 0 );

/**
 * Registers the post types, then flushes rewrite rules so their URLs work at once.
 */
function activate() {
	register_post_types();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
