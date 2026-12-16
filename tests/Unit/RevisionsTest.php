<?php
/**
 * Revisions rule tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Revisions;
use PHPUnit\Framework\TestCase;

final class RevisionsTest extends TestCase {

	public function test_default_setting_leaves_wordpress_value() {
		$this->assertSame( -1, Revisions::to_keep( -1, -1 ) );
		$this->assertSame( 3, Revisions::to_keep( -1, 3 ) );
	}

	public function test_limit_overrides_wordpress_value() {
		$this->assertSame( 5, Revisions::to_keep( 5, -1 ) );
		$this->assertSame( 0, Revisions::to_keep( 0, 10 ) );
	}

	public function test_post_types_without_revision_support_are_untouched() {
		$this->assertSame( 0, Revisions::to_keep( 5, 0, false ) );
	}
}
