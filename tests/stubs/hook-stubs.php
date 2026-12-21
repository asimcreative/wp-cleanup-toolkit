<?php
/**
 * A tiny stand-in for the WordPress hook functions, enough to check which core
 * callbacks a class removes and which filters it adds.
 *
 * Callbacks live in $GLOBALS['wpct_test_hooks'][ $hook ][ $priority ].
 *
 * @package AsimSaleem\CleanupToolkit
 */

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
		$GLOBALS['wpct_test_hooks'][ $hook ][ $priority ][] = array( $callback, $accepted_args );
		return true;
	}

	function add_action( $hook, $callback, $priority = 10, $accepted_args = 1 ) {
		return add_filter( $hook, $callback, $priority, $accepted_args );
	}

	function remove_filter( $hook, $callback, $priority = 10 ) {
		if ( empty( $GLOBALS['wpct_test_hooks'][ $hook ][ $priority ] ) ) {
			return false;
		}
		foreach ( $GLOBALS['wpct_test_hooks'][ $hook ][ $priority ] as $index => $entry ) {
			if ( $entry[0] === $callback ) {
				unset( $GLOBALS['wpct_test_hooks'][ $hook ][ $priority ][ $index ] );
				return true;
			}
		}
		return false;
	}

	function remove_action( $hook, $callback, $priority = 10 ) {
		return remove_filter( $hook, $callback, $priority );
	}

	function has_action( $hook, $callback ) {
		foreach ( isset( $GLOBALS['wpct_test_hooks'][ $hook ] ) ? $GLOBALS['wpct_test_hooks'][ $hook ] : array() as $priority => $entries ) {
			foreach ( $entries as $entry ) {
				if ( $entry[0] === $callback ) {
					return $priority;
				}
			}
		}
		return false;
	}

	function apply_filters( $hook, $value, ...$args ) {
		$hooks = isset( $GLOBALS['wpct_test_hooks'][ $hook ] ) ? $GLOBALS['wpct_test_hooks'][ $hook ] : array();
		ksort( $hooks );
		foreach ( $hooks as $entries ) {
			foreach ( $entries as $entry ) {
				$value = call_user_func_array( $entry[0], array_slice( array_merge( array( $value ), $args ), 0, $entry[1] ) );
			}
		}
		return $value;
	}

	function is_admin() {
		return ! empty( $GLOBALS['wpct_test_is_admin'] );
	}
}
