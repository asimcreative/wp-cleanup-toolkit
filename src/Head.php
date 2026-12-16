<?php
/**
 * Head and header cleanups.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit;

defined( 'ABSPATH' ) || exit;

/**
 * Removes markup and headers WordPress prints on every page that most sites
 * never use. None of these change what visitors see.
 */
final class Head {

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
	 * Register hooks. Called on plugins_loaded, after default-filters.php has
	 * added the core callbacks removed here.
	 *
	 * @return void
	 */
	public function register() {
		if ( $this->settings['disable_emojis'] ) {
			$this->disable_emojis();
		}

		if ( $this->settings['disable_oembed'] ) {
			// Discovery links in <head>. The oEmbed REST endpoint keeps working,
			// so other sites can still embed your posts if they know the URL.
			remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
			remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 4 );
			// Core only enqueues wp-embed.js while this action is hooked.
			remove_action( 'wp_head', 'wp_oembed_add_host_js' );
			add_action( 'wp_enqueue_scripts', array( $this, 'dequeue_embed_script' ), 100 );
			add_action( 'wp_footer', array( $this, 'dequeue_embed_script' ), 1 );
		}

		if ( $this->settings['remove_shortlink'] ) {
			remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
			remove_action( 'template_redirect', 'wp_shortlink_header', 11 );
		}

		if ( $this->settings['remove_rest_link'] ) {
			// Only the discovery link and Link header. The REST API itself stays on.
			remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
			remove_action( 'template_redirect', 'rest_output_link_header', 11 );
		}

		if ( $this->settings['remove_rsd_link'] ) {
			remove_action( 'wp_head', 'rsd_link' );
		}

		if ( $this->settings['remove_feed_links'] ) {
			// The feeds still exist; only the <link rel="alternate"> tags go.
			remove_action( 'wp_head', 'feed_links', 2 );
			remove_action( 'wp_head', 'feed_links_extra', 3 );
		}

		if ( $this->settings['remove_pingback_header'] ) {
			add_filter( 'wp_headers', array( $this, 'remove_pingback_header' ) );
		}
	}

	/**
	 * Remove the emoji detection script, styles and related filters.
	 *
	 * @return void
	 */
	private function disable_emojis() {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'embed_head', 'print_emoji_detection_script' );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'enqueue_embed_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );

		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );

		// Dashboard callbacks are added by wp-admin/includes/admin-filters.php,
		// which loads after plugins_loaded.
		add_action( 'admin_init', array( $this, 'disable_admin_emojis' ) );

		add_filter( 'tiny_mce_plugins', array( $this, 'remove_tinymce_emoji' ) );
		add_filter( 'emoji_svg_url', '__return_false' );
	}

	/**
	 * Remove dashboard emoji callbacks.
	 *
	 * @return void
	 */
	public function disable_admin_emojis() {
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
	}

	/**
	 * Drop the wpemoji plugin from the classic editor.
	 *
	 * @param mixed $plugins TinyMCE plugin names.
	 * @return mixed
	 */
	public function remove_tinymce_emoji( $plugins ) {
		if ( ! is_array( $plugins ) ) {
			return $plugins;
		}
		return array_values( array_diff( $plugins, array( 'wpemoji' ) ) );
	}

	/**
	 * Make sure wp-embed.js is not printed on the front end.
	 *
	 * @return void
	 */
	public function dequeue_embed_script() {
		wp_dequeue_script( 'wp-embed' );
	}

	/**
	 * Remove the X-Pingback response header.
	 *
	 * @param mixed $headers Response headers.
	 * @return mixed
	 */
	public function remove_pingback_header( $headers ) {
		if ( is_array( $headers ) ) {
			unset( $headers['X-Pingback'] );
		}
		return $headers;
	}
}
