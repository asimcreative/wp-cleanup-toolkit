<?php
/**
 * Heartbeat, revisions and self-pingback controls.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Background work WordPress does on its own: Heartbeat requests, stored
 * revisions and pingbacks to your own posts.
 */
final class Behaviour {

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
		if ( 'default' !== $this->settings['heartbeat_location'] ) {
			add_action( 'wp_enqueue_scripts', array( $this, 'maybe_disable_heartbeat' ), 100 );
			add_action( 'admin_enqueue_scripts', array( $this, 'maybe_disable_heartbeat' ), 100 );
			add_action( 'wp_print_footer_scripts', array( $this, 'maybe_disable_heartbeat' ), 1 );
			add_action( 'admin_print_footer_scripts', array( $this, 'maybe_disable_heartbeat' ), 1 );
		}

		if ( $this->settings['heartbeat_interval'] > 0 ) {
			add_filter( 'heartbeat_settings', array( $this, 'heartbeat_interval' ), 20 );
		}

		if ( $this->settings['revisions_limit'] >= 0 ) {
			add_filter( 'wp_revisions_to_keep', array( $this, 'revisions_to_keep' ), 10, 2 );
		}

		if ( $this->settings['disable_self_pingbacks'] ) {
			add_action( 'pre_ping', array( $this, 'remove_self_pingbacks' ) );
		}
	}

	/**
	 * Dequeue the heartbeat script where it is not wanted.
	 *
	 * Queued scripts that depend on it (autosave in the classic editor, the
	 * login-expired dialog) are dequeued as well, so nothing is left with a
	 * missing dependency. Runs after scripts are enqueued and again right
	 * before footer scripts are printed, to catch late enqueues.
	 *
	 * @return void
	 */
	public function maybe_disable_heartbeat() {
		global $pagenow;

		/**
		 * Filter the admin files where "editor only" keeps the heartbeat.
		 *
		 * @param string[] $pages Admin file names, e.g. "post.php".
		 */
		$editor_pages = (array) apply_filters( 'wpct_heartbeat_editor_pages', Heartbeat::editor_pages() );

		if ( ! Heartbeat::should_disable( $this->settings['heartbeat_location'], is_admin(), (string) $pagenow, $editor_pages ) ) {
			return;
		}

		$scripts = wp_scripts();
		$deps    = array();
		foreach ( $scripts->registered as $handle => $dependency ) {
			$deps[ $handle ] = (array) $dependency->deps;
		}

		foreach ( Heartbeat::handles_to_dequeue( $deps, (array) $scripts->queue ) as $handle ) {
			wp_dequeue_script( $handle );
		}
	}

	/**
	 * Set the heartbeat interval.
	 *
	 * @param mixed $settings Heartbeat settings.
	 * @return mixed
	 */
	public function heartbeat_interval( $settings ) {
		if ( ! is_array( $settings ) ) {
			return $settings;
		}
		return Heartbeat::apply_interval( $settings, $this->settings['heartbeat_interval'] );
	}

	/**
	 * Limit stored revisions.
	 *
	 * @param int      $num  Revisions WordPress would keep.
	 * @param \WP_Post $post Post being saved.
	 * @return int
	 */
	public function revisions_to_keep( $num, $post ) {
		$supports = $post instanceof \WP_Post ? post_type_supports( $post->post_type, 'revisions' ) : true;
		return Revisions::to_keep( $this->settings['revisions_limit'], $num, $supports );
	}

	/**
	 * Remove links to this site before WordPress sends pingbacks.
	 *
	 * Hooked to pre_ping, which passes the link list by reference.
	 *
	 * @param array $links Link URLs (by reference).
	 * @return void
	 */
	public function remove_self_pingbacks( &$links ) {
		$links = Pingbacks::remove_internal( (array) $links, home_url() );
	}
}
