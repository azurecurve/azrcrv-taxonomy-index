<?php

// Check that code was called from ClassicPress with uninstallation constant declared.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Hard-coded rather than referencing the plugin's constants, since
// uninstall.php is called standalone without the main plugin file loaded.
$option_name = 'azrcrv-ti';

/**
 * Delete the plugin's own option for the current site. This plugin has no
 * database table and no cron event, so there is nothing else to clean up.
 */
function azrcrv_ti_uninstall_cleanup( $option_name ) {
	delete_option( $option_name );
}

if ( ! is_multisite() ) {

	azrcrv_ti_uninstall_cleanup( $option_name );

} else {
	global $wpdb;

	$site_ids         = $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" );
	$original_site_id = get_current_blog_id();

	foreach ( $site_ids as $site_id ) {
		switch_to_blog( $site_id );

		azrcrv_ti_uninstall_cleanup( $option_name );
	}

	switch_to_blog( $original_site_id );
}
