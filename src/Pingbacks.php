<?php
/**
 * Self-pingback filter.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Framework-free: decides which outgoing pingback targets point back at the
 * site itself.
 */
final class Pingbacks {

	/**
	 * Remove links that point to this site.
	 *
	 * A link is internal when its host matches the home URL host (case
	 * insensitive, "www." ignored, any scheme or port) and its path sits inside
	 * the home URL path, so a site installed at example.com/blog does not drop
	 * pingbacks to example.com/shop.
	 *
	 * Relative links ("/about/") are treated as internal too.
	 *
	 * @param array  $links    Link URLs found in the post.
	 * @param string $home_url The site's home URL.
	 * @return string[] Links to keep, re-indexed.
	 */
	public static function remove_internal( array $links, $home_url ) {
		$home      = self::parts( (string) $home_url );
		$home_path = rtrim( $home['path'], '/' ) . '/';

		$keep = array();
		foreach ( $links as $link ) {
			if ( ! is_string( $link ) || '' === trim( $link ) ) {
				continue;
			}
			$link = trim( $link );

			if ( '/' === $link[0] && ( ! isset( $link[1] ) || '/' !== $link[1] ) ) {
				continue; // Relative to this site.
			}

			$parts = self::parts( $link );
			if ( '' !== $home['host'] && $parts['host'] === $home['host'] ) {
				$path = rtrim( $parts['path'], '/' ) . '/';
				if ( 0 === strpos( $path, $home_path ) ) {
					continue;
				}
			}

			$keep[] = $link;
		}

		return $keep;
	}

	/**
	 * Normalised host and path of a URL.
	 *
	 * @param string $url URL.
	 * @return array{host: string, path: string}
	 */
	private static function parts( $url ) {
		if ( 0 === strpos( $url, '//' ) ) {
			$url = 'http:' . $url;
		}
		$host = (string) parse_url( $url, PHP_URL_HOST ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- Framework-free class.
		$path = (string) parse_url( $url, PHP_URL_PATH ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- Framework-free class.

		$host = strtolower( $host );
		if ( 0 === strpos( $host, 'www.' ) ) {
			$host = substr( $host, 4 );
		}

		return array(
			'host' => $host,
			'path' => '' === $path ? '/' : $path,
		);
	}
}
