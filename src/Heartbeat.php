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

	/**
	 * Queued handles that must be dequeued so the heartbeat script is not
	 * printed: the target itself plus every queued handle that depends on it,
	 * directly or through other handles.
	 *
	 * Dequeuing (instead of deregistering) avoids leaving enqueued scripts with
	 * a missing dependency, which WordPress 6.9.1+ reports as a notice.
	 *
	 * @param array<string, string[]> $deps   Map of registered handle => dependency handles.
	 * @param string[]                $queue  Queued handles.
	 * @param string                  $target Handle to remove.
	 * @return string[]
	 */
	public static function handles_to_dequeue( array $deps, array $queue, $target = 'heartbeat' ) {
		$memo   = array();
		$result = array();
		foreach ( $queue as $handle ) {
			if ( $handle === $target || self::depends_on( $deps, (string) $handle, $target, $memo, array() ) ) {
				$result[] = (string) $handle;
			}
		}
		if ( ! in_array( $target, $result, true ) ) {
			$result[] = $target;
		}
		return $result;
	}

	/**
	 * Whether $handle depends on $target anywhere in its dependency tree.
	 *
	 * @param array<string, string[]> $deps   Dependency map.
	 * @param string                  $handle Handle to check.
	 * @param string                  $target Target handle.
	 * @param array<string, bool>     $memo   Results computed so far.
	 * @param array<string, bool>     $stack  Handles on the current path (cycle guard).
	 * @return bool
	 */
	private static function depends_on( array $deps, $handle, $target, array &$memo, array $stack ) {
		if ( isset( $memo[ $handle ] ) ) {
			return $memo[ $handle ];
		}
		if ( isset( $stack[ $handle ] ) || empty( $deps[ $handle ] ) ) {
			return false;
		}
		$stack[ $handle ] = true;

		$found = false;
		foreach ( (array) $deps[ $handle ] as $dep ) {
			$dep = (string) $dep;
			if ( $dep === $target || self::depends_on( $deps, $dep, $target, $memo, $stack ) ) {
				$found = true;
				break;
			}
		}

		$memo[ $handle ] = $found;
		return $found;
	}
}
