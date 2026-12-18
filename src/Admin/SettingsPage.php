<?php
/**
 * Settings → Cleanup Toolkit screen.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Admin;

use AsimSaleem\CleanupToolkit\Plugin;
use AsimSaleem\CleanupToolkit\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Admin screen built on the Settings API.
 *
 * Saving goes through options.php: settings_fields() prints the nonce and
 * WordPress checks it plus the "manage_options" capability before calling
 * Settings::sanitize().
 */
final class SettingsPage {

	const SLUG  = 'wp-cleanup-toolkit';
	const GROUP = 'wpct';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/**
	 * Add the page under Settings.
	 *
	 * @return void
	 */
	public function add_page() {
		add_options_page(
			__( 'WP Cleanup Toolkit', 'wp-cleanup-toolkit' ),
			__( 'Cleanup Toolkit', 'wp-cleanup-toolkit' ),
			'manage_options',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	/**
	 * Register the option, sections and fields.
	 *
	 * @return void
	 */
	public function register_settings() {
		register_setting(
			self::GROUP,
			Settings::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( Settings::class, 'sanitize' ),
				'default'           => Settings::defaults(),
				'show_in_rest'      => false,
			)
		);

		foreach ( $this->sections() as $section_id => $section ) {
			add_settings_section( $section_id, $section['title'], array( $this, 'render_section' ), self::SLUG );
			foreach ( $section['fields'] as $key => $field ) {
				add_settings_field(
					'wpct_' . $key,
					$field['label'],
					array( $this, 'render_field' ),
					self::SLUG,
					$section_id,
					array_merge(
						$field,
						array(
							'key'       => $key,
							'label_for' => 'checkbox' === $field['type'] ? null : 'wpct_' . $key,
						)
					)
				);
			}
		}
	}

	/**
	 * Section and field definitions.
	 *
	 * @return array<string, array{title: string, description: string, fields: array<string, array>}>
	 */
	public function sections() {
		return array(
			'wpct_head'      => array(
				'title'       => __( 'Head and headers', 'wp-cleanup-toolkit' ),
				'description' => __( 'Markup and response headers WordPress adds to every page. Removing them does not change what visitors see.', 'wp-cleanup-toolkit' ),
				'fields'      => array(
					'disable_emojis'         => array(
						'type'        => 'checkbox',
						'label'       => __( 'Disable emojis', 'wp-cleanup-toolkit' ),
						'description' => __( 'Removes the emoji detection script and styles on the front end and in the dashboard. Emojis still display using the visitor\'s system font.', 'wp-cleanup-toolkit' ),
					),
					'disable_oembed'         => array(
						'type'        => 'checkbox',
						'label'       => __( 'Disable oEmbed discovery', 'wp-cleanup-toolkit' ),
						'description' => __( 'Removes the oEmbed discovery links and the wp-embed script. Embedding YouTube, X and other providers in your posts keeps working.', 'wp-cleanup-toolkit' ),
					),
					'remove_shortlink'       => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove shortlink', 'wp-cleanup-toolkit' ),
						'description' => __( 'Removes the ?p=123 shortlink tag and Link header.', 'wp-cleanup-toolkit' ),
					),
					'remove_rest_link'       => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove REST API link', 'wp-cleanup-toolkit' ),
						'description' => __( 'Removes the api.w.org discovery tag and Link header. The REST API itself keeps working.', 'wp-cleanup-toolkit' ),
					),
					'remove_pingback_header' => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove X-Pingback header', 'wp-cleanup-toolkit' ),
						'description' => __( 'Stops advertising the XML-RPC pingback endpoint on single posts.', 'wp-cleanup-toolkit' ),
					),
					'remove_rsd_link'        => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove RSD link', 'wp-cleanup-toolkit' ),
						'description' => __( 'Removes the Really Simple Discovery link used by old desktop blogging clients.', 'wp-cleanup-toolkit' ),
					),
					'remove_feed_links'      => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove RSS feed links', 'wp-cleanup-toolkit' ),
						'description' => __( 'Removes the feed tags from the page head. Your feeds still work at /feed/, but feed readers can no longer find them automatically.', 'wp-cleanup-toolkit' ),
					),
				),
			),
			'wpct_assets'    => array(
				'title'       => __( 'Scripts and styles', 'wp-cleanup-toolkit' ),
				'description' => __( 'Front end only. Check a few pages after changing these.', 'wp-cleanup-toolkit' ),
				'fields'      => array(
					'disable_jquery_migrate'  => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove jQuery Migrate', 'wp-cleanup-toolkit' ),
						'description' => __( 'Stops loading jquery-migrate.js with jQuery on the front end. Old themes and plugins that use removed jQuery functions may break; open your browser console to check.', 'wp-cleanup-toolkit' ),
					),
					'dashicons_logged_out'    => array(
						'type'        => 'checkbox',
						'label'       => __( 'Dashicons for logged-in users only', 'wp-cleanup-toolkit' ),
						'description' => __( 'Skips dashicons.css for visitors. Styles that declare dashicons as a dependency still load it.', 'wp-cleanup-toolkit' ),
					),
					'block_css_without_block' => array(
						'type'        => 'checkbox',
						'label'       => __( 'Skip block CSS on pages without blocks', 'wp-cleanup-toolkit' ),
						'description' => __( 'Opt-in. Classic themes only. On single posts and pages whose content has no blocks (and when no block widgets are active), the block library styles are not loaded. Leave this off if a shortcode, page builder or template outputs blocks.', 'wp-cleanup-toolkit' ),
						'warning'     => true,
					),
					'remove_query_strings'    => array(
						'type'        => 'checkbox',
						'label'       => __( 'Remove ?ver= from asset URLs', 'wp-cleanup-toolkit' ),
						'description' => __( 'Opt-in. Only helps with a few old proxies and audit tools. Warning: the version string is what makes browsers download a fresh file after an update. Without it, visitors may keep an outdated cached file until their cache expires. Leave this off unless you have a reason.', 'wp-cleanup-toolkit' ),
						'warning'     => true,
					),
				),
			),
			'wpct_behaviour' => array(
				'title'       => __( 'Background activity', 'wp-cleanup-toolkit' ),
				'description' => __( 'Heartbeat requests, stored revisions and pingbacks.', 'wp-cleanup-toolkit' ),
				'fields'      => array(
					'heartbeat_location'     => array(
						'type'        => 'select',
						'label'       => __( 'Heartbeat', 'wp-cleanup-toolkit' ),
						'description' => __( 'The Heartbeat API sends a request to admin-ajax.php about once a minute (more often on some screens) while a dashboard page is open. "Editor only" keeps post locking and autosave notices working. Turning it off everywhere also disables post locking and the "session expired" login dialog.', 'wp-cleanup-toolkit' ),
						'options'     => array(
							'default'     => __( 'WordPress default', 'wp-cleanup-toolkit' ),
							'admin_only'  => __( 'Disable on the front end', 'wp-cleanup-toolkit' ),
							'editor_only' => __( 'Only on the post editor', 'wp-cleanup-toolkit' ),
							'disable'     => __( 'Disable everywhere', 'wp-cleanup-toolkit' ),
						),
					),
					'heartbeat_interval'     => array(
						'type'        => 'select',
						'label'       => __( 'Heartbeat interval', 'wp-cleanup-toolkit' ),
						'description' => __( 'How often the Heartbeat runs where it is enabled. The block editor sets its own short interval for post locks.', 'wp-cleanup-toolkit' ),
						'options'     => $this->interval_options(),
					),
					'revisions_limit'        => array(
						'type'        => 'number',
						'label'       => __( 'Post revisions to keep', 'wp-cleanup-toolkit' ),
						'description' => __( 'Leave empty for the WordPress default (unlimited unless WP_POST_REVISIONS says otherwise). 0 stops saving revisions. Existing revisions are not deleted; older ones are trimmed the next time a post is updated.', 'wp-cleanup-toolkit' ),
						'min'         => 0,
						'max'         => Settings::REVISIONS_MAX,
					),
					'disable_self_pingbacks' => array(
						'type'        => 'checkbox',
						'label'       => __( 'Disable self-pingbacks', 'wp-cleanup-toolkit' ),
						'description' => __( 'Stops WordPress from pinging your own posts when you link to them.', 'wp-cleanup-toolkit' ),
					),
				),
			),
		);
	}

	/**
	 * Labels for the heartbeat interval select.
	 *
	 * @return array<int, string>
	 */
	private function interval_options() {
		$options = array();
		foreach ( Settings::heartbeat_intervals() as $seconds ) {
			$options[ $seconds ] = 0 === $seconds
				? __( 'WordPress default', 'wp-cleanup-toolkit' )
				/* translators: %d: number of seconds. */
				: sprintf( _n( '%d second', '%d seconds', $seconds, 'wp-cleanup-toolkit' ), $seconds );
		}
		return $options;
	}

	/**
	 * Section intro text.
	 *
	 * @param array $args Section args (id, title, callback).
	 * @return void
	 */
	public function render_section( $args ) {
		$sections = $this->sections();
		if ( isset( $args['id'], $sections[ $args['id'] ] ) ) {
			printf( '<p>%s</p>', esc_html( $sections[ $args['id'] ]['description'] ) );
		}
	}

	/**
	 * Render a field.
	 *
	 * @param array $field Field definition plus "key".
	 * @return void
	 */
	public function render_field( $field ) {
		$settings = Settings::from_storage( get_option( Settings::OPTION, array() ) );
		$key      = $field['key'];
		$id       = 'wpct_' . $key;
		$name     = Settings::OPTION . '[' . $key . ']';
		$value    = isset( $settings[ $key ] ) ? $settings[ $key ] : '';
		$desc_id  = $id . '-description';
		// Screen readers read the description when the control gets focus.
		$describe = empty( $field['description'] ) ? '' : ' aria-describedby="' . esc_attr( $desc_id ) . '"';

		switch ( $field['type'] ) {
			case 'checkbox':
				// The row heading is not a <label> for checkboxes, so name the
				// control with a legend; otherwise every checkbox is just "Enabled".
				printf(
					'<fieldset><legend class="screen-reader-text"><span>%5$s</span></legend><label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1"%6$s %3$s /> %4$s</label></fieldset>',
					esc_attr( $id ),
					esc_attr( $name ),
					checked( (bool) $value, true, false ),
					esc_html__( 'Enabled', 'wp-cleanup-toolkit' ),
					esc_html( $field['label'] ),
					$describe // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				);
				break;

			case 'select':
				printf( '<select id="%1$s" name="%2$s"%3$s>', esc_attr( $id ), esc_attr( $name ), $describe ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				foreach ( $field['options'] as $option_value => $label ) {
					printf(
						'<option value="%1$s" %2$s>%3$s</option>',
						esc_attr( (string) $option_value ),
						selected( (string) $value, (string) $option_value, false ),
						esc_html( $label )
					);
				}
				echo '</select>';
				break;

			case 'number':
				printf(
					'<input type="number" class="small-text" id="%1$s" name="%2$s" value="%3$s" min="%4$d" max="%5$d" step="1" placeholder="%6$s"%7$s />',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (int) $value < 0 ? '' : (string) $value ),
					(int) $field['min'],
					(int) $field['max'],
					esc_attr__( 'Default', 'wp-cleanup-toolkit' ),
					$describe // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				);
				break;
		}

		if ( ! empty( $field['description'] ) ) {
			printf(
				'<p class="description" id="%s"%s>%s</p>',
				esc_attr( $desc_id ),
				empty( $field['warning'] ) ? '' : ' style="color:#b32d2e;"',
				esc_html( $field['description'] )
			);
		}
	}

	/**
	 * Render the page.
	 *
	 * @return void
	 */
	public function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$tab  = $this->current_tab();
		$base = admin_url( 'options-general.php?page=' . self::SLUG );

		echo '<div class="wrap">';
		printf( '<h1>%s</h1>', esc_html__( 'WP Cleanup Toolkit', 'wp-cleanup-toolkit' ) );

		echo '<nav class="nav-tab-wrapper" aria-label="' . esc_attr__( 'Secondary menu', 'wp-cleanup-toolkit' ) . '">';
		foreach ( array(
			'settings' => __( 'Settings', 'wp-cleanup-toolkit' ),
			'status'   => __( 'Status', 'wp-cleanup-toolkit' ),
		) as $slug => $label ) {
			printf(
				'<a href="%1$s" class="nav-tab%2$s"%3$s>%4$s</a>',
				esc_url( add_query_arg( 'tab', $slug, $base ) ),
				$slug === $tab ? ' nav-tab-active' : '',
				$slug === $tab ? ' aria-current="page"' : '',
				esc_html( $label )
			);
		}
		echo '</nav>';

		if ( 'status' === $tab ) {
			( new StatusScreen( Plugin::settings() ) )->render();
		} else {
			echo '<form action="options.php" method="post">';
			settings_fields( self::GROUP );
			do_settings_sections( self::SLUG );
			submit_button();
			echo '</form>';
		}

		$this->render_footer();
		echo '</div>';
	}

	/**
	 * Current tab.
	 *
	 * @return string
	 */
	private function current_tab() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Tab navigation only, nothing is saved.
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'settings';
		return in_array( $tab, array( 'settings', 'status' ), true ) ? $tab : 'settings';
	}

	/**
	 * Credit line under the settings.
	 *
	 * @return void
	 */
	private function render_footer() {
		printf(
			'<p class="wpct-footer" style="margin-top:2em;color:#646970;">%s</p>',
			wp_kses(
				sprintf(
					/* translators: %s: author link. */
					__( 'Developed by %s', 'wp-cleanup-toolkit' ),
					'<a href="https://www.asimsaleem.dev" target="_blank" rel="noopener noreferrer">Asim Saleem</a>'
				),
				array(
					'a' => array(
						'href'   => array(),
						'target' => array(),
						'rel'    => array(),
					),
				)
			)
		);
	}
}
