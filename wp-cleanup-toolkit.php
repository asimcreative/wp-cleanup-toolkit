<?php
/**
 * Plugin Name:       WP Cleanup Toolkit
 * Plugin URI:        https://github.com/asimcreative/wp-cleanup-toolkit
 * Description:       Toggleable performance and bloat cleanups: emojis, oEmbed discovery, jQuery Migrate, dashicons for visitors, unused block CSS, head links, heartbeat, post revisions, self-pingbacks and more. Includes a status screen.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Muhammad Asim Saleem
 * Author URI:        https://www.asimsaleem.dev
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wp-cleanup-toolkit
 * Domain Path:       /languages
 *
 * @package AsimSaleem\CleanupToolkit
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'WPCT_VERSION' ) ) {
	return;
}

define( 'WPCT_VERSION', '1.0.0' );
define( 'WPCT_FILE', __FILE__ );
define( 'WPCT_DIR', __DIR__ . '/' );

/*
 * Small PSR-4 autoloader for the plugin's own classes. Composer is only used
 * for development tooling, so the plugin runs without a vendor directory.
 */
spl_autoload_register(
	static function ( $class_name ) {
		$prefix = 'AsimSaleem\\CleanupToolkit\\';
		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}
		$relative = substr( $class_name, strlen( $prefix ) );
		$file     = WPCT_DIR . 'src/' . str_replace( '\\', '/', $relative ) . '.php';
		if ( is_readable( $file ) ) {
			require_once $file;
		}
	}
);

add_action( 'plugins_loaded', array( \AsimSaleem\CleanupToolkit\Plugin::class, 'boot' ) );
