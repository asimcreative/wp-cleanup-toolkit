<?php
/**
 * Settings sanitizer tests.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Tests\Unit;

use AsimSaleem\CleanupToolkit\Settings;
use PHPUnit\Framework\TestCase;

final class SettingsTest extends TestCase {

	public function test_non_array_input_returns_defaults() {
		$this->assertSame( Settings::defaults(), Settings::sanitize( 'nope' ) );
		$this->assertSame( Settings::defaults(), Settings::sanitize( null ) );
		$this->assertSame( Settings::defaults(), Settings::from_storage( false ) );
	}

	public function test_risky_cleanups_are_off_by_default() {
		$defaults = Settings::defaults();
		$this->assertFalse( $defaults['remove_query_strings'] );
		$this->assertFalse( $defaults['block_css_without_block'] );
		$this->assertFalse( $defaults['disable_jquery_migrate'] );
		$this->assertSame( 'default', $defaults['heartbeat_location'] );
		$this->assertSame( 0, $defaults['heartbeat_interval'] );
		$this->assertSame( -1, $defaults['revisions_limit'] );
	}

	public function test_missing_checkboxes_are_false() {
		$clean = Settings::sanitize( array() );
		foreach ( Settings::boolean_keys() as $key ) {
			$this->assertFalse( $clean[ $key ], $key );
		}
	}

	public function test_checkbox_values_are_interpreted() {
		$clean = Settings::sanitize(
			array(
				'disable_emojis'       => '1',
				'disable_oembed'       => 'on',
				'remove_shortlink'     => 'yes',
				'remove_query_strings' => '0',
				'remove_rest_link'     => array( 'x' ),
			)
		);
		$this->assertTrue( $clean['disable_emojis'] );
		$this->assertTrue( $clean['disable_oembed'] );
		$this->assertTrue( $clean['remove_shortlink'] );
		$this->assertFalse( $clean['remove_query_strings'] );
		$this->assertFalse( $clean['remove_rest_link'] );
	}

	public function test_heartbeat_values_are_restricted_to_known_choices() {
		$clean = Settings::sanitize(
			array(
				'heartbeat_location' => 'editor_only',
				'heartbeat_interval' => '60',
			)
		);
		$this->assertSame( 'editor_only', $clean['heartbeat_location'] );
		$this->assertSame( 60, $clean['heartbeat_interval'] );

		$clean = Settings::sanitize(
			array(
				'heartbeat_location' => '<script>',
				'heartbeat_interval' => '5',
			)
		);
		$this->assertSame( 'default', $clean['heartbeat_location'] );
		$this->assertSame( 0, $clean['heartbeat_interval'] );
	}

	/**
	 * @dataProvider revisions_provider
	 *
	 * @param mixed $input    Raw value.
	 * @param int   $expected Sanitized value.
	 */
	public function test_revisions_limit( $input, $expected ) {
		$this->assertSame( $expected, Settings::sanitize_revisions_limit( $input ) );
	}

	public static function revisions_provider() {
		return array(
			'empty means default' => array( '', -1 ),
			'null means default'  => array( null, -1 ),
			'negative is default' => array( '-5', -1 ),
			'zero disables'       => array( '0', 0 ),
			'whole number'        => array( '5', 5 ),
			'decimal is floored'  => array( '3.9', 3 ),
			'padded string'       => array( ' 10 ', 10 ),
			'capped'              => array( 5000, Settings::REVISIONS_MAX ),
			'garbage is default'  => array( 'abc', -1 ),
		);
	}

	public function test_sanitize_is_idempotent() {
		$input = array(
			'disable_emojis'     => '1',
			'heartbeat_location' => 'admin_only',
			'heartbeat_interval' => '120',
			'revisions_limit'    => '7',
		);
		$once  = Settings::sanitize( $input );
		$this->assertSame( $once, Settings::sanitize( $once ) );
	}

	public function test_from_storage_fills_missing_keys_with_defaults() {
		$stored = array( 'disable_emojis' => false );
		$clean  = Settings::from_storage( $stored );
		$this->assertFalse( $clean['disable_emojis'] );
		$this->assertTrue( $clean['disable_oembed'] );
		$this->assertSame( array_keys( Settings::defaults() ), array_keys( $clean ) );
	}
}
