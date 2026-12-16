<?php
/**
 * Query string stripper tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\QueryString;
use PHPUnit\Framework\TestCase;

final class QueryStringTest extends TestCase {

	/**
	 * @dataProvider urls
	 *
	 * @param string $input    URL.
	 * @param string $expected Expected URL.
	 */
	public function test_strip_version( $input, $expected ) {
		$this->assertSame( $expected, QueryString::strip_version( $input ) );
	}

	public static function urls() {
		return array(
			'only ver'             => array( 'https://example.com/a.js?ver=6.4', 'https://example.com/a.js' ),
			'ver first'            => array( 'https://example.com/a.css?ver=1&media=all', 'https://example.com/a.css?media=all' ),
			'ver last'             => array( 'https://example.com/a.css?media=all&ver=1', 'https://example.com/a.css?media=all' ),
			'encoded ampersand'    => array( 'https://example.com/a.css?family=Inter&amp;ver=2', 'https://example.com/a.css?family=Inter' ),
			'uppercase name'       => array( 'https://example.com/a.js?VER=3', 'https://example.com/a.js' ),
			'similar name kept'    => array( 'https://example.com/a.js?version=3', 'https://example.com/a.js?version=3' ),
			'no query'             => array( 'https://example.com/a.js', 'https://example.com/a.js' ),
			'fragment kept'        => array( 'https://example.com/a.svg?ver=1#icon', 'https://example.com/a.svg#icon' ),
			'empty ver'            => array( '/wp-includes/js/a.js?ver=', '/wp-includes/js/a.js' ),
			'ver without value'    => array( '/a.js?ver&x=1', '/a.js?x=1' ),
			'protocol relative'    => array( '//cdn.example.com/a.js?ver=9', '//cdn.example.com/a.js' ),
		);
	}

	public function test_non_strings_pass_through() {
		$this->assertFalse( QueryString::strip_version( false ) );
		$this->assertNull( QueryString::strip_version( null ) );
	}
}
