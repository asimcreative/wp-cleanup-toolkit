<?php
/**
 * Front-end script and style cleanups.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

use WP_Scripts;

defined( 'ABSPATH' ) || exit;

/**
 * Stops WordPress from loading scripts and styles a page does not need.
 * Everything here applies to the front end only; the dashboard is untouched.
 */
final class Assets {

	/**
	 * Effective settings.
	 *
	 * @var array<string, mixed>
	 */
	private $settings;

	/**
	 * Constructor.
	 *
	 * @param array<string, mixed> $settings Effective settings.
	 */
	public function __construct( array $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register() {
		if ( $this->settings['disable_jquery_migrate'] ) {
			add_action( 'wp_default_scripts', array( $this, 'remove_jquery_migrate' ) );
		}

		if ( $this->settings['dashicons_logged_out'] ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_dashicons' ), 100 );
		}

		if ( $this->settings['block_css_without_block'] ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_block_css' ), 100 );
		}

		if ( $this->settings['remove_query_strings'] ) {
			add_filter( 'script_loader_src', array( $this, 'strip_version' ), 20, 2 );
			add_filter( 'style_loader_src', array( $this, 'strip_version' ), 20, 2 );
			// Script modules (WordPress 6.5+): their tags, preloads and import map.
			add_filter( 'script_module_loader_src', array( $this, 'strip_version' ), 20, 2 );
		}
	}

	/**
	 * Drop jquery-migrate from the "jquery" alias on the front end.
	 *
	 * The jquery-migrate handle stays registered, so a theme or plugin that
	 * lists it as a dependency explicitly still gets it.
	 *
	 * @param WP_Scripts $scripts Script registry.
	 * @return void
	 */
	public function remove_jquery_migrate( $scripts ) {
		if ( is_admin() || wp_doing_ajax() || ! $scripts instanceof WP_Scripts ) {
			return;
		}
		if ( ! isset( $scripts->registered['jquery'] ) ) {
			return;
		}
		$jquery       = $scripts->registered['jquery'];
		$jquery->deps = array_values( array_diff( (array) $jquery->deps, array( 'jquery-migrate' ) ) );
	}

	/**
	 * Dequeue dashicons for visitors who are not logged in.
	 *
	 * Only dequeued, never deregistered: a theme or plugin style that depends
	 * on dashicons still pulls it in.
	 *
	 * @return void
	 */
	public function dequeue_dashicons() {
		if ( is_user_logged_in() || is_admin_bar_showing() ) {
			return;
		}
		wp_dequeue_style( 'dashicons' );
	}

	/**
	 * Whether block library CSS can be skipped for the current request.
	 *
	 * Deliberately conservative: only classic (non-block) themes, only single
	 * posts/pages whose content has no blocks, and only when no block widget
	 * is active in a sidebar.
	 *
	 * @return bool
	 */
	public function can_skip_block_css() {
		$skip = false;

		if ( ! wp_is_block_theme() && is_singular() ) {
			$post = get_queried_object();
			$skip = $post instanceof \WP_Post
				&& ! has_blocks( $post )
				&& ! is_active_widget( false, false, 'block', true );
		}

		/**
		 * Filter whether block library CSS is dequeued on this request.
		 *
		 * Return false for pages where a shortcode, widget or template renders
		 * blocks that the check above cannot see.
		 *
		 * @param bool $skip Whether to dequeue the block styles.
		 */
		return (bool) apply_filters( 'wpct_skip_block_css', $skip );
	}

	/**
	 * Dequeue the block library styles on pages without blocks.
	 *
	 * @return void
	 */
	public function dequeue_block_css() {
		if ( ! $this->can_skip_block_css() ) {
			return;
		}

		/**
		 * Filter the style handles dequeued on pages without blocks.
		 *
		 * @param string[] $handles Style handles.
		 */
		$handles = apply_filters(
			'wpct_block_css_handles',
			array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles' )
		);

		foreach ( (array) $handles as $handle ) {
			wp_dequeue_style( (string) $handle );
		}
	}

	/**
	 * Remove "ver" from front-end asset URLs.
	 *
	 * @param mixed  $src    Asset URL.
	 * @param string $handle Asset handle, or the id of a script module.
	 * @return mixed
	 */
	public function strip_version( $src, $handle = '' ) {
		if ( is_admin() ) {
			return $src;
		}

		/**
		 * Filter the handles whose version is kept.
		 *
		 * @param string[] $handles Script and style handles, and script module ids.
		 */
		$keep = (array) apply_filters( 'wpct_query_string_exclude', array() );
		if ( in_array( $handle, $keep, true ) ) {
			return $src;
		}

		return QueryString::strip_version( $src );
	}
}
