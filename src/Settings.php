<?php
/**
 * Settings schema, defaults and sanitizer.
 *
 * Framework-free: no WordPress functions are used here, so the sanitizer is
 * covered by plain PHPUnit tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * All settings live in one array option.
 */
final class Settings {

	const OPTION = 'wpct_settings';

	/**
	 * Largest revisions limit accepted from the form. Anything above this is
	 * effectively "keep everything" anyway.
	 */
	const REVISIONS_MAX = 100;

	/**
	 * Default values.
	 *
	 * Cleanups that only remove markup nobody looks at are on by default.
	 * Anything that can change how a page renders or behaves (jQuery Migrate,
	 * block CSS, query strings, heartbeat, revisions, feed links) is off until
	 * you turn it on.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		return array(
			'disable_emojis'          => true,
			'disable_oembed'          => true,
			'remove_shortlink'        => true,
			'remove_rest_link'        => true,
			'remove_pingback_header'  => true,
			'remove_rsd_link'         => true,
			'remove_feed_links'       => false,
			'disable_jquery_migrate'  => false,
			'dashicons_logged_out'    => true,
			'block_css_without_block' => false,
			'disable_self_pingbacks'  => true,
			'remove_query_strings'    => false,
			'heartbeat_location'      => 'default',
			'heartbeat_interval'      => 0,
			'revisions_limit'         => -1,
		);
	}

	/**
	 * Keys holding on/off values.
	 *
	 * @return string[]
	 */
	public static function boolean_keys() {
		$keys = array();
		foreach ( self::defaults() as $key => $value ) {
			if ( is_bool( $value ) ) {
				$keys[] = $key;
			}
		}
		return $keys;
	}

	/**
	 * Allowed heartbeat locations.
	 *
	 * - default:     leave WordPress alone.
	 * - admin_only:  stop the heartbeat on the front end.
	 * - editor_only: run it only on the post editor (post locking, autosave
	 *                notices); stop it everywhere else.
	 * - disable:     stop it everywhere.
	 *
	 * @return string[]
	 */
	public static function heartbeat_locations() {
		return array( 'default', 'admin_only', 'editor_only', 'disable' );
	}

	/**
	 * Allowed heartbeat intervals in seconds. 0 means "WordPress default".
	 *
	 * The upper bound stays at 120 seconds because post locks expire after
	 * 150 seconds and are refreshed by the heartbeat.
	 *
	 * @return int[]
	 */
	public static function heartbeat_intervals() {
		return array( 0, 30, 45, 60, 90, 120 );
	}

	/**
	 * Sanitize a full settings array (from the settings form or storage).
	 *
	 * Idempotent: sanitize( sanitize( $x ) ) === sanitize( $x ), which matters
	 * because WordPress may run the sanitize callback twice when the option is
	 * first created.
	 *
	 * Checkbox semantics: a boolean key missing from $input is false, because
	 * browsers do not submit unchecked checkboxes.
	 *
	 * @param mixed $input Raw input.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ) {
		$defaults = self::defaults();
		if ( ! is_array( $input ) ) {
			return $defaults;
		}

		$clean = array();

		foreach ( self::boolean_keys() as $key ) {
			$clean[ $key ] = isset( $input[ $key ] ) && self::to_bool( $input[ $key ] );
		}

		$location                    = isset( $input['heartbeat_location'] ) && is_string( $input['heartbeat_location'] ) ? trim( $input['heartbeat_location'] ) : '';
		$clean['heartbeat_location'] = in_array( $location, self::heartbeat_locations(), true ) ? $location : $defaults['heartbeat_location'];

		$interval                    = isset( $input['heartbeat_interval'] ) && is_numeric( $input['heartbeat_interval'] ) ? (int) $input['heartbeat_interval'] : 0;
		$clean['heartbeat_interval'] = in_array( $interval, self::heartbeat_intervals(), true ) ? $interval : 0;

		$clean['revisions_limit'] = self::sanitize_revisions_limit(
			array_key_exists( 'revisions_limit', $input ) ? $input['revisions_limit'] : $defaults['revisions_limit']
		);

		return array_merge( $defaults, $clean );
	}

	/**
	 * Stored value merged over the defaults, then sanitized. Keys added in a
	 * newer version get their default.
	 *
	 * @param mixed $stored Stored option value.
	 * @return array<string, mixed>
	 */
	public static function from_storage( $stored ) {
		if ( ! is_array( $stored ) ) {
			return self::defaults();
		}
		return self::sanitize( array_merge( self::defaults(), $stored ) );
	}

	/**
	 * Interpret a submitted checkbox / stored boolean.
	 *
	 * @param mixed $value Value.
	 * @return bool
	 */
	public static function to_bool( $value ) {
		if ( is_string( $value ) ) {
			$value = strtolower( trim( $value ) );
		}
		return in_array( $value, array( true, 1, '1', 'yes', 'on', 'true' ), true );
	}

	/**
	 * Revisions limit: -1 (WordPress default), 0 (no revisions) or a whole
	 * number up to REVISIONS_MAX. Empty input means "WordPress default".
	 *
	 * @param mixed $value Value.
	 * @return int
	 */
	public static function sanitize_revisions_limit( $value ) {
		if ( is_string( $value ) ) {
			$value = trim( $value );
		}
		if ( '' === $value || null === $value || ! is_numeric( $value ) ) {
			return -1;
		}
		$value = (int) floor( (float) $value );
		if ( $value < 0 ) {
			return -1;
		}
		return min( self::REVISIONS_MAX, $value );
	}
}
