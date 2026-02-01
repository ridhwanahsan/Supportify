<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * When populating this file, consider the following flow
 * of control:
 *
 * - This method should be static
 * - Check if the $_REQUEST content actually is the plugin name
 * - Run an admin referrer check to make sure it is from the uninstall page
 * - Verify the output of $_GET makes sense
 * - Repeat with other user roles. Best directly by using the links/query string parameters.
 * - Repeat things for multisite. Once for a single site in the network, once sitewide.
 *
 * @package    Supportify
 * @since      1.0.0
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete all plugin options.
 */
delete_option( 'supportify_settings' );
delete_option( 'supportify_chat_settings' );
delete_option( 'supportify_ticket_settings' );
delete_option( 'supportify_plan' );
delete_option( 'supportify_activated_at' );

/**
 * Delete all user meta related to Supportify.
 */
delete_metadata( 'user', 0, 'supportify_supabase_uuid', '', true );
delete_metadata( 'user', 0, 'supportify_guest_session_id', '', true );

/**
 * For multisite installations, delete site-specific options.
 */
if ( is_multisite() ) {
	global $wpdb;
	
	// Get all sites in the network.
	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );
	
	foreach ( $blog_ids as $blog_id ) {
		switch_to_blog( $blog_id );
		
		delete_option( 'supportify_settings' );
		delete_option( 'supportify_chat_settings' );
		delete_option( 'supportify_ticket_settings' );
		delete_option( 'supportify_plan' );
		delete_option( 'supportify_activated_at' );
		
		restore_current_blog();
	}
}

// Note: We do NOT delete data from Supabase during uninstall.
// Site owners should manage their Supabase data independently.
