<?php
/**
 * Uninstall: remove the plugin's settings.
 *
 * Nothing else is stored. Revisions trimmed while the plugin was active are
 * gone for good; nothing is restored or deleted here.
 *
 * @package AsimSaleem\CleanupToolkit
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( is_multisite() ) {
	$wpct_site_ids = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $wpct_site_ids as $wpct_site_id ) {
		switch_to_blog( (int) $wpct_site_id );
		delete_option( 'wpct_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'wpct_settings' );
}
