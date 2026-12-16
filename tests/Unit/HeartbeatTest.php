<?php
/**
 * Heartbeat rule tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Heartbeat;
use PHPUnit\Framework\TestCase;

final class HeartbeatTest extends TestCase {

	/**
	 * @dataProvider cases
	 *
	 * @param string $location Location setting.
	 * @param bool   $is_admin Dashboard request.
	 * @param string $pagenow  Admin file.
	 * @param bool   $expected Whether to disable.
	 */
	public function test_should_disable( $location, $is_admin, $pagenow, $expected ) {
		$this->assertSame( $expected, Heartbeat::should_disable( $location, $is_admin, $pagenow ) );
	}

	public static function cases() {
		return array(
			'default front end'       => array( 'default', false, '', false ),
			'default admin'           => array( 'default', true, 'index.php', false ),
			'admin_only front end'    => array( 'admin_only', false, '', true ),
			'admin_only dashboard'    => array( 'admin_only', true, 'index.php', false ),
			'editor_only front end'   => array( 'editor_only', false, '', true ),
			'editor_only dashboard'   => array( 'editor_only', true, 'index.php', true ),
			'editor_only post edit'   => array( 'editor_only', true, 'post.php', false ),
			'editor_only new post'    => array( 'editor_only', true, 'post-new.php', false ),
			'disable everywhere'      => array( 'disable', true, 'post.php', true ),
			'unknown value is ignored' => array( 'whatever', false, '', false ),
		);
	}

	public function test_custom_editor_pages() {
		$this->assertFalse( Heartbeat::should_disable( 'editor_only', true, 'admin.php', array( 'admin.php' ) ) );
	}

	public function test_handles_to_dequeue_includes_direct_and_indirect_dependents() {
		$deps  = array(
			'jquery'        => array( 'jquery-core', 'jquery-migrate' ),
			'heartbeat'     => array( 'jquery', 'wp-hooks' ),
			'autosave'      => array( 'heartbeat' ),
			'wp-auth-check' => array( 'heartbeat' ),
			'my-plugin'     => array( 'autosave' ),
			'unrelated'     => array( 'jquery' ),
		);
		$queue = array( 'unrelated', 'my-plugin', 'wp-auth-check', 'heartbeat' );

		$this->assertSame(
			array( 'my-plugin', 'wp-auth-check', 'heartbeat' ),
			Heartbeat::handles_to_dequeue( $deps, $queue )
		);
	}

	public function test_handles_to_dequeue_always_includes_target_and_survives_cycles() {
		$deps = array(
			'a' => array( 'b' ),
			'b' => array( 'a' ),
		);
		$this->assertSame( array( 'heartbeat' ), Heartbeat::handles_to_dequeue( $deps, array( 'a', 'missing' ) ) );
	}

	public function test_apply_interval() {
		$this->assertSame( array( 'interval' => 60 ), Heartbeat::apply_interval( array(), 60 ) );
		$this->assertSame( array( 'foo' => 1 ), Heartbeat::apply_interval( array( 'foo' => 1 ), 0 ) );
		$this->assertSame( array( 'interval' => 120 ), Heartbeat::apply_interval( array( 'interval' => 15 ), 120 ) );
	}
}
