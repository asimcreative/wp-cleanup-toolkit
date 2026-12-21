<?php
/**
 * Head cleanup tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Head;
use AsimSaleem\CleanupToolkit\Settings;
use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/stubs/hook-stubs.php';

final class HeadTest extends TestCase {

	protected function setUp(): void {
		$GLOBALS['wpct_test_hooks'] = array();
		// As in wp-includes/default-filters.php.
		add_action( 'wp_head', 'wp_oembed_add_discovery_links', 4 );
		add_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		add_action( 'wp_head', 'wp_oembed_add_host_js' );
	}

	public function test_oembed_discovery_links_are_removed() {
		( new Head( Settings::defaults() ) )->register();

		$this->assertFalse( has_action( 'wp_head', 'wp_oembed_add_discovery_links' ) );
	}

	/**
	 * WordPress prints embedded posts of other WordPress sites as a hidden
	 * iframe that wp-embed.js reveals. It only enqueues that script on pages
	 * with such an embed, and only while this action is hooked.
	 */
	public function test_the_script_for_embedded_wordpress_posts_is_kept() {
		( new Head( Settings::defaults() ) )->register();

		$this->assertSame( 10, has_action( 'wp_head', 'wp_oembed_add_host_js' ) );
		$this->assertArrayNotHasKey( 'wp_footer', $GLOBALS['wpct_test_hooks'] );
	}

	public function test_nothing_is_removed_when_the_setting_is_off() {
		( new Head( array_merge( Settings::defaults(), array( 'disable_oembed' => false ) ) ) )->register();

		$this->assertSame( 4, has_action( 'wp_head', 'wp_oembed_add_discovery_links' ) );
	}
}
