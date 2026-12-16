<?php
/**
 * Removes the "ver" query argument from asset URLs.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Framework-free URL helper.
 *
 * Only the "ver" argument is removed. Other arguments (for example the
 * "family" argument of a font URL) are kept in their original order, and so
 * is any #fragment.
 */
final class QueryString {

	/**
	 * Strip "ver" from a script or style URL.
	 *
	 * @param mixed $src Asset URL as passed to script_loader_src / style_loader_src.
	 * @return mixed The URL without "ver", or the input unchanged when it is not a string.
	 */
	public static function strip_version( $src ) {
		if ( ! is_string( $src ) || false === strpos( $src, '?' ) ) {
			return $src;
		}

		$fragment = '';
		$hash     = strpos( $src, '#' );
		if ( false !== $hash ) {
			$fragment = substr( $src, $hash );
			$src      = substr( $src, 0, $hash );
		}

		$question = strpos( $src, '?' );
		if ( false === $question ) {
			return $src . $fragment;
		}

		$base  = substr( $src, 0, $question );
		$query = substr( $src, $question + 1 );

		$kept = array();
		foreach ( explode( '&', str_replace( '&amp;', '&', $query ) ) as $pair ) {
			if ( '' === $pair ) {
				continue;
			}
			$name = strtolower( rawurldecode( strtok( $pair, '=' ) ) );
			if ( 'ver' === $name ) {
				continue;
			}
			$kept[] = $pair;
		}

		return $base . ( $kept ? '?' . implode( '&', $kept ) : '' ) . $fragment;
	}
}
