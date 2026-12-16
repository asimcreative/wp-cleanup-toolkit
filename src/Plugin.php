<?php
/**
 * Plugin bootstrap.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Wires everything together.
 */
final class Plugin {

	/**
	 * Whether boot() already ran.
	 *
	 * @var bool
	 */
	private static $booted = false;

	/**
	 * Boot on plugins_loaded.
	 *
	 * @return void
	 */
	public static function boot() {
		if ( self::$booted ) {
			return;
		}
		self::$booted = true;

		add_action( 'init', array( __CLASS__, 'load_textdomain' ) );

		$settings = self::settings();

		( new Head( $settings ) )->register();
		( new Assets( $settings ) )->register();
		( new Behaviour( $settings ) )->register();
	}

	/**
	 * Effective settings: stored values merged over defaults, then the
	 * "wpct_settings" filter (handy for forcing values from code).
	 *
	 * @return array<string, mixed>
	 */
	public static function settings() {
		$settings = Settings::from_storage( get_option( Settings::OPTION, array() ) );

		/**
		 * Filter the effective settings. Values are sanitized again afterwards.
		 *
		 * @param array<string, mixed> $settings Settings.
		 */
		$filtered = apply_filters( 'wpct_settings', $settings );

		return Settings::from_storage( is_array( $filtered ) ? $filtered : $settings );
	}

	/**
	 * Load translations.
	 *
	 * @return void
	 */
	public static function load_textdomain() {
		load_plugin_textdomain( 'wp-cleanup-toolkit', false, dirname( plugin_basename( WPCT_FILE ) ) . '/languages' );
	}
}
