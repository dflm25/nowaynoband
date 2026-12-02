<?php
/**
 * WordPress configuration for the No Way No site.
 *
 * This file is versioned and holds NO secrets: every credential and
 * per-server value is read from a `.env` file (never committed). Copy
 * `.env.example` to `.env` and fill it in on each environment.
 *
 * Lookup order for `.env`: one level above the web root first (safest, not
 * reachable over HTTP), then the web root itself. Real environment variables
 * (e.g. set by the server or PHP-FPM pool) always win over the file.
 *
 * @package WordPress
 */

/**
 * Loads KEY=VALUE pairs from a .env file into the environment.
 *
 * Supports comments (#), blank lines, `export KEY=...` and single or double
 * quoted values. Does not override variables that are already set.
 *
 * @param string $file Absolute path to the .env file.
 */
function nowayno_load_env( $file ) {
	$lines = file( $file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES );
	if ( false === $lines ) {
		return;
	}

	foreach ( $lines as $line ) {
		$line = trim( $line );
		if ( '' === $line || '#' === $line[0] || false === strpos( $line, '=' ) ) {
			continue;
		}

		list( $key, $value ) = array_map( 'trim', explode( '=', $line, 2 ) );
		$key                 = preg_replace( '/^export\s+/', '', $key );

		$quote = $value[0] ?? '';
		if ( ( '"' === $quote || "'" === $quote ) && substr( $value, -1 ) === $quote && strlen( $value ) > 1 ) {
			$value = substr( $value, 1, -1 );
		} else {
			// Unquoted value: drop a trailing inline comment.
			$value = trim( preg_replace( '/\s+#.*$/', '', $value ) );
		}

		if ( false === getenv( $key ) ) {
			putenv( "$key=$value" );
			$_ENV[ $key ] = $value;
		}
	}
}

/**
 * Reads an environment value, with a default.
 *
 * "true"/"false" become booleans.
 *
 * @param string $key     Variable name.
 * @param mixed  $default Value when the variable is missing or empty.
 * @return mixed
 */
function nowayno_env( $key, $default = null ) {
	$value = getenv( $key );
	if ( false === $value || '' === $value ) {
		return $default;
	}
	$lower = strtolower( $value );
	if ( 'true' === $lower ) {
		return true;
	}
	if ( 'false' === $lower ) {
		return false;
	}
	return $value;
}

foreach ( array( dirname( __DIR__ ) . '/.env', __DIR__ . '/.env' ) as $nowayno_env_file ) {
	if ( is_readable( $nowayno_env_file ) ) {
		nowayno_load_env( $nowayno_env_file );
		break;
	}
}
unset( $nowayno_env_file );

if ( null === nowayno_env( 'DB_NAME' ) ) {
	header( 'HTTP/1.1 503 Service Unavailable' );
	exit( 'Site not configured: copy .env.example to .env and fill in the database settings.' );
}

// ** Database ** //
define( 'DB_NAME', nowayno_env( 'DB_NAME' ) );
define( 'DB_USER', nowayno_env( 'DB_USER', '' ) );
define( 'DB_PASSWORD', nowayno_env( 'DB_PASSWORD', '' ) );
define( 'DB_HOST', nowayno_env( 'DB_HOST', 'localhost' ) );
define( 'DB_CHARSET', nowayno_env( 'DB_CHARSET', 'utf8mb4' ) );
define( 'DB_COLLATE', nowayno_env( 'DB_COLLATE', '' ) );

$table_prefix = nowayno_env( 'DB_TABLE_PREFIX', 'wp_' );

// ** Authentication keys and salts ** //
foreach ( array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ) as $nowayno_salt ) {
	define( $nowayno_salt, nowayno_env( $nowayno_salt, '' ) );
}
unset( $nowayno_salt );

// ** Site URL (optional: overrides the values stored in the database) ** //
if ( nowayno_env( 'WP_HOME' ) ) {
	define( 'WP_HOME', rtrim( nowayno_env( 'WP_HOME' ), '/' ) );
	define( 'WP_SITEURL', rtrim( nowayno_env( 'WP_SITEURL', nowayno_env( 'WP_HOME' ) ), '/' ) );
}

// ** Environment ** //
// local | development | staging | production
define( 'WP_ENVIRONMENT_TYPE', nowayno_env( 'WP_ENVIRONMENT_TYPE', 'production' ) );

define( 'WP_DEBUG', (bool) nowayno_env( 'WP_DEBUG', false ) );
define( 'WP_DEBUG_LOG', (bool) nowayno_env( 'WP_DEBUG_LOG', false ) );
define( 'WP_DEBUG_DISPLAY', (bool) nowayno_env( 'WP_DEBUG_DISPLAY', false ) );

// The code is managed with git: no installs/updates or file editing from the dashboard.
define( 'DISALLOW_FILE_EDIT', true );
define( 'DISALLOW_FILE_MODS', (bool) nowayno_env( 'DISALLOW_FILE_MODS', true ) );
define( 'WP_AUTO_UPDATE_CORE', false );

// Behind a reverse proxy / load balancer that terminates HTTPS.
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO'] ) {
	$_SERVER['HTTPS'] = 'on';
}

/* That's all, stop editing! Happy publishing. */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
