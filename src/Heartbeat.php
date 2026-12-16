<?php
/**
 * Heartbeat rules.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Framework-free decisions about where the Heartbeat API runs and how often.
 */
final class Heartbeat {

	/**
	 * Admin screens (by $pagenow) that count as "the editor".
	 *
	 * @return string[]
	 */
	public static function editor_pages() {
		return array( 'post.php', 'post-new.php' );
	}

	/**
	 * Whether the heartbeat script should be removed for this request.
	 *
	 * @param string $location One of Settings::heartbeat_locations().
	 * @param bool   $is_admin Whether this is a dashboard request.
	 * @param string $pagenow  Current admin file name, e.g. "post.php".
	 * @param array  $editor_pages Admin files that count as the editor.
	 * @return bool
	 */
	public static function should_disable( $location, $is_admin, $pagenow, array $editor_pages = array() ) {
		if ( ! $editor_pages ) {
			$editor_pages = self::editor_pages();
		}

		switch ( $location ) {
			case 'disable':
				return true;
			case 'admin_only':
				return ! $is_admin;
			case 'editor_only':
				return ! $is_admin || ! in_array( (string) $pagenow, $editor_pages, true );
			default:
				return false;
		}
	}

	/**
	 * Apply the interval to the heartbeat_settings array.
	 *
	 * @param array $settings Heartbeat settings.
	 * @param int   $interval Seconds, 0 for the WordPress default.
	 * @return array
	 */
	public static function apply_interval( array $settings, $interval ) {
		$interval = (int) $interval;
		if ( $interval > 0 ) {
			$settings['interval'] = $interval;
		}
		return $settings;
	}
}
