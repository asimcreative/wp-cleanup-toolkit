<?php
/**
 * Asset cleanup tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Assets;
use AsimSaleem\CleanupToolkit\Settings;
use PHPUnit\Framework\TestCase;

require_once dirname( __DIR__ ) . '/stubs/hook-stubs.php';

final class AssetsTest extends TestCase {

	const SRC = 'https://example.com/wp-includes/js/dist/file.min.js?ver=7.2';

	protected function setUp(): void {
		$GLOBALS['wpct_test_hooks']    = array();
		$GLOBALS['wpct_test_is_admin'] = false;
	}

	protected function tearDown(): void {
		$GLOBALS['wpct_test_is_admin'] = false;
	}

	/**
	 * @dataProvider loader_filters
	 *
	 * @param string $filter Core filter for the URL of an asset.
	 */
	public function test_ver_is_removed_from_every_kind_of_asset( $filter ) {
		( new Assets( array_merge( Settings::defaults(), array( 'remove_query_strings' => true ) ) ) )->register();

		$this->assertSame( strtok( self::SRC, '?' ), apply_filters( $filter, self::SRC, 'my-asset' ) );

		add_filter(
			'wpct_query_string_exclude',
			static function () {
				return array( 'my-asset' );
			}
		);
		$this->assertSame( self::SRC, apply_filters( $filter, self::SRC, 'my-asset' ) );
	}

	/**
	 * @dataProvider loader_filters
	 *
	 * @param string $filter Core filter for the URL of an asset.
	 */
	public function test_ver_is_kept_in_the_dashboard_and_by_default( $filter ) {
		( new Assets( Settings::defaults() ) )->register();
		$this->assertSame( self::SRC, apply_filters( $filter, self::SRC, 'my-asset' ) );

		( new Assets( array_merge( Settings::defaults(), array( 'remove_query_strings' => true ) ) ) )->register();
		$GLOBALS['wpct_test_is_admin'] = true;
		$this->assertSame( self::SRC, apply_filters( $filter, self::SRC, 'my-asset' ) );
	}

	public static function loader_filters() {
		return array(
			'scripts'        => array( 'script_loader_src' ),
			'styles'         => array( 'style_loader_src' ),
			'script modules' => array( 'script_module_loader_src' ),
		);
	}
}
