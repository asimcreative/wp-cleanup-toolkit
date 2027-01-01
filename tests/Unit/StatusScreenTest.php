<?php
/**
 * Status tab tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Admin\StatusScreen;
use AsimSaleem\CleanupToolkit\Settings;
use PHPUnit\Framework\TestCase;

final class StatusScreenTest extends TestCase {

	/**
	 * Core treats any negative WP_POST_REVISIONS as "keep every revision".
	 * Each case needs its own process because a constant cannot be redefined.
	 *
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 */
	public function test_negative_wp_post_revisions_is_reported_as_unlimited() {
		require_once dirname( __DIR__ ) . '/stubs/i18n-stubs.php';
		define( 'WP_POST_REVISIONS', -1 );

		$rows = ( new StatusScreen( Settings::defaults() ) )->rows();

		$this->assertSame( 'WP_POST_REVISIONS: unlimited (default).', end( $rows )[2] );
	}
}
