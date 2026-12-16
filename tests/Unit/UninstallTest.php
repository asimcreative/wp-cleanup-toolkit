<?php
/**
 * Checks that uninstall.php removes the settings option.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Settings;
use PHPUnit\Framework\TestCase;

final class UninstallTest extends TestCase {

	protected function setUp(): void {
		require_once dirname( __DIR__ ) . '/stubs/uninstall-stubs.php';
		if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
			define( 'WP_UNINSTALL_PLUGIN', 'wp-cleanup-toolkit/wp-cleanup-toolkit.php' );
		}
		$GLOBALS['wpct_test_deleted_options'] = array();
		$GLOBALS['wpct_test_blog']            = 0;
	}

	protected function tearDown(): void {
		unset( $GLOBALS['wpct_test_multisite'] );
	}

	public function test_single_site_deletes_the_option() {
		$GLOBALS['wpct_test_multisite'] = false;
		require dirname( __DIR__, 2 ) . '/uninstall.php';

		$this->assertSame( array( '0:' . Settings::OPTION ), $GLOBALS['wpct_test_deleted_options'] );
	}

	public function test_multisite_deletes_the_option_on_every_site() {
		$GLOBALS['wpct_test_multisite'] = true;
		require dirname( __DIR__, 2 ) . '/uninstall.php';

		$this->assertSame(
			array( '1:' . Settings::OPTION, '2:' . Settings::OPTION ),
			$GLOBALS['wpct_test_deleted_options']
		);
	}
}
