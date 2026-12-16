<?php
/**
 * Self-pingback filter tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Pingbacks;
use PHPUnit\Framework\TestCase;

final class PingbacksTest extends TestCase {

	public function test_internal_links_are_removed() {
		$links = array(
			'https://example.com/hello-world/',
			'http://www.example.com/about/',
			'https://EXAMPLE.com:8443/contact/',
			'//example.com/protocol-relative/',
			'/relative/',
			'https://other.org/post/',
			'https://sub.example.com/page/',
		);

		$this->assertSame(
			array( 'https://other.org/post/', 'https://sub.example.com/page/' ),
			Pingbacks::remove_internal( $links, 'https://example.com' )
		);
	}

	public function test_subdirectory_installs_only_drop_links_inside_the_site() {
		$links = array(
			'https://example.com/blog/my-post/',
			'https://example.com/blog',
			'https://example.com/shop/item/',
			'https://example.com/blogger/',
		);

		$this->assertSame(
			array( 'https://example.com/shop/item/', 'https://example.com/blogger/' ),
			Pingbacks::remove_internal( $links, 'https://example.com/blog/' )
		);
	}

	public function test_empty_and_invalid_entries_are_dropped() {
		$this->assertSame(
			array( 'https://other.org/' ),
			Pingbacks::remove_internal( array( '', '  ', null, 42, 'https://other.org/' ), 'https://example.com' )
		);
	}

	public function test_empty_home_url_keeps_absolute_links() {
		$this->assertSame(
			array( 'https://example.com/a/' ),
			Pingbacks::remove_internal( array( 'https://example.com/a/' ), '' )
		);
	}
}
