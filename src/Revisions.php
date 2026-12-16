<?php
/**
 * Revisions limit rule.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Framework-free: the number returned to the wp_revisions_to_keep filter.
 */
final class Revisions {

	/**
	 * Revisions to keep.
	 *
	 * @param int  $limit    Setting: -1 leaves WordPress alone, 0 disables, N keeps N.
	 * @param int  $current  Value WordPress computed (from WP_POST_REVISIONS).
	 * @param bool $supports Whether the post type supports revisions.
	 * @return int
	 */
	public static function to_keep( $limit, $current, $supports = true ) {
		$limit = (int) $limit;
		if ( ! $supports || $limit < 0 ) {
			return (int) $current;
		}
		return $limit;
	}
}
