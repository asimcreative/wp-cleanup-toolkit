<?php
/**
 * Status tab.
 *
 * @package AsimSaleem\CleanupToolkit
 */

namespace AsimSaleem\CleanupToolkit\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Lists every cleanup with its current state and anything on this site that
 * changes what it does.
 */
final class StatusScreen {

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
	 * Status rows: [label, state (true active, null partial/warning, false off), details].
	 *
	 * @return array<int, array{0: string, 1: bool|null, 2: string}>
	 */
	public function rows() {
		$s    = $this->settings;
		$rows = array();

		$simple = array(
			'disable_emojis'         => array( __( 'Emojis disabled', 'wp-cleanup-toolkit' ), __( 'Emoji detection script and styles removed.', 'wp-cleanup-toolkit' ) ),
			'disable_oembed'         => array( __( 'oEmbed discovery removed', 'wp-cleanup-toolkit' ), __( 'Discovery links removed. Embeds in your content still work.', 'wp-cleanup-toolkit' ) ),
			'remove_shortlink'       => array( __( 'Shortlink removed', 'wp-cleanup-toolkit' ), '' ),
			'remove_rest_link'       => array( __( 'REST API link removed', 'wp-cleanup-toolkit' ), __( 'The REST API is still available at /wp-json/.', 'wp-cleanup-toolkit' ) ),
			'remove_pingback_header' => array( __( 'X-Pingback header removed', 'wp-cleanup-toolkit' ), '' ),
			'remove_rsd_link'        => array( __( 'RSD link removed', 'wp-cleanup-toolkit' ), '' ),
			'remove_feed_links'      => array( __( 'RSS feed links removed', 'wp-cleanup-toolkit' ), __( 'Feeds are still published at /feed/.', 'wp-cleanup-toolkit' ) ),
			'dashicons_logged_out'   => array( __( 'Dashicons for logged-in users only', 'wp-cleanup-toolkit' ), '' ),
			'disable_self_pingbacks' => array( __( 'Self-pingbacks disabled', 'wp-cleanup-toolkit' ), '' ),
		);

		foreach ( $simple as $key => $labels ) {
			$rows[] = array( $labels[0], (bool) $s[ $key ], $s[ $key ] ? $labels[1] : '' );
		}

		$rows[] = array(
			__( 'jQuery Migrate removed', 'wp-cleanup-toolkit' ),
			(bool) $s['disable_jquery_migrate'],
			$s['disable_jquery_migrate']
				? __( 'Front end only. Watch the browser console for "is not a function" errors from old scripts.', 'wp-cleanup-toolkit' )
				: __( 'Off (optional).', 'wp-cleanup-toolkit' ),
		);

		$rows[] = $this->block_css_row();

		$rows[] = array(
			__( 'Query strings removed', 'wp-cleanup-toolkit' ),
			$s['remove_query_strings'] ? null : false,
			$s['remove_query_strings']
				? __( 'Active. Browsers may keep serving old copies of updated CSS and JavaScript until their cache expires.', 'wp-cleanup-toolkit' )
				: __( 'Off (recommended).', 'wp-cleanup-toolkit' ),
		);

		$rows[] = $this->heartbeat_row();
		$rows[] = $this->revisions_row();

		return $rows;
	}

	/**
	 * Block CSS row.
	 *
	 * @return array{0: string, 1: bool|null, 2: string}
	 */
	private function block_css_row() {
		$label = __( 'Block CSS skipped on pages without blocks', 'wp-cleanup-toolkit' );

		if ( ! $this->settings['block_css_without_block'] ) {
			return array( $label, false, __( 'Off (optional).', 'wp-cleanup-toolkit' ) );
		}
		if ( wp_is_block_theme() ) {
			return array( $label, null, __( 'Enabled, but the active theme is a block theme, which needs these styles everywhere. Nothing is removed.', 'wp-cleanup-toolkit' ) );
		}
		if ( is_active_widget( false, false, 'block', true ) ) {
			return array( $label, null, __( 'Enabled, but a block widget is active in a sidebar, so the styles are kept on every page.', 'wp-cleanup-toolkit' ) );
		}
		return array( $label, true, __( 'Applies to single posts and pages whose content has no blocks.', 'wp-cleanup-toolkit' ) );
	}

	/**
	 * Heartbeat row.
	 *
	 * @return array{0: string, 1: bool|null, 2: string}
	 */
	private function heartbeat_row() {
		$labels = array(
			'default'     => __( 'WordPress default.', 'wp-cleanup-toolkit' ),
			'admin_only'  => __( 'Disabled on the front end.', 'wp-cleanup-toolkit' ),
			'editor_only' => __( 'Runs on the post editor only.', 'wp-cleanup-toolkit' ),
			'disable'     => __( 'Disabled everywhere. Post locking and the session-expired dialog are off.', 'wp-cleanup-toolkit' ),
		);

		$location = $this->settings['heartbeat_location'];
		$interval = (int) $this->settings['heartbeat_interval'];
		$details  = $labels[ $location ];
		if ( $interval > 0 && 'disable' !== $location ) {
			/* translators: %d: number of seconds. */
			$details .= ' ' . sprintf( _n( 'Interval: %d second.', 'Interval: %d seconds.', $interval, 'wp-cleanup-toolkit' ), $interval );
		}

		$active = 'default' !== $location || $interval > 0;
		return array( __( 'Heartbeat control', 'wp-cleanup-toolkit' ), $active, $details );
	}

	/**
	 * Revisions row, including what wp-config.php says.
	 *
	 * @return array{0: string, 1: bool|null, 2: string}
	 */
	private function revisions_row() {
		$limit = (int) $this->settings['revisions_limit'];
		$label = __( 'Post revisions limited', 'wp-cleanup-toolkit' );

		$constant = defined( 'WP_POST_REVISIONS' ) ? constant( 'WP_POST_REVISIONS' ) : true;
		// Core keeps every revision for true and for any negative number.
		if ( true === $constant || (int) $constant < 0 ) {
			$core = __( 'WP_POST_REVISIONS: unlimited (default).', 'wp-cleanup-toolkit' );
		} elseif ( false === $constant || 0 === (int) $constant ) {
			$core = __( 'WP_POST_REVISIONS: revisions disabled.', 'wp-cleanup-toolkit' );
		} else {
			/* translators: %d: number of revisions. */
			$core = sprintf( __( 'WP_POST_REVISIONS: %d.', 'wp-cleanup-toolkit' ), (int) $constant );
		}

		if ( $limit < 0 ) {
			return array( $label, false, $core );
		}

		$details = 0 === $limit
			? __( 'Revisions are not saved.', 'wp-cleanup-toolkit' )
			/* translators: %d: number of revisions. */
			: sprintf( _n( 'Keeping %d revision per post.', 'Keeping %d revisions per post.', $limit, 'wp-cleanup-toolkit' ), $limit );

		return array( $label, true, $details . ' ' . $core . ' ' . __( 'This setting takes precedence.', 'wp-cleanup-toolkit' ) );
	}

	/**
	 * Render the status table.
	 *
	 * @return void
	 */
	public function render() {
		$rows   = $this->rows();
		$active = 0;
		foreach ( $rows as $row ) {
			if ( true === $row[1] ) {
				++$active;
			}
		}

		printf(
			'<p>%s</p>',
			esc_html(
				sprintf(
					/* translators: 1: number of active cleanups, 2: total number of cleanups. */
					__( '%1$d of %2$d cleanups are active.', 'wp-cleanup-toolkit' ),
					$active,
					count( $rows )
				)
			)
		);

		echo '<table class="widefat striped"><thead><tr>';
		printf(
			'<th scope="col">%s</th><th scope="col">%s</th><th scope="col">%s</th>',
			esc_html__( 'Cleanup', 'wp-cleanup-toolkit' ),
			esc_html__( 'Status', 'wp-cleanup-toolkit' ),
			esc_html__( 'Details', 'wp-cleanup-toolkit' )
		);
		echo '</tr></thead><tbody>';

		foreach ( $rows as $row ) {
			list( $label, $state, $details ) = $row;
			if ( true === $state ) {
				$icon  = 'yes-alt';
				$color = '#00a32a';
				$text  = __( 'Active', 'wp-cleanup-toolkit' );
			} elseif ( null === $state ) {
				$icon  = 'warning';
				$color = '#dba617';
				$text  = __( 'Check', 'wp-cleanup-toolkit' );
			} else {
				$icon  = 'minus';
				$color = '#787c82';
				$text  = __( 'Inactive', 'wp-cleanup-toolkit' );
			}
			printf(
				'<tr><td><strong>%1$s</strong></td><td><span class="dashicons dashicons-%2$s" style="color:%3$s;" aria-hidden="true"></span> %4$s</td><td>%5$s</td></tr>',
				esc_html( $label ),
				esc_attr( $icon ),
				esc_attr( $color ),
				esc_html( $text ),
				esc_html( $details )
			);
		}

		echo '</tbody></table>';

		printf(
			'<p class="description">%s</p>',
			esc_html__( 'This screen shows what the plugin is set to do. A caching or optimisation plugin, your theme or your host can add the same output back or remove it too, so check the page source of your site after changes.', 'wp-cleanup-toolkit' )
		);
	}
}
