<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */

/**
 * Fired during plugin activation.
 *
 * @since 1.0.0
 */
class Supportify_Activator {

	/**
	 * Plugin activation handler.
	 *
	 * Sets up default options and flushes rewrite rules.
	 *
	 * @since 1.0.0
	 */
	public static function activate() {
		
		// Set default options if they don't exist.
		if ( false === get_option( 'supportify_settings' ) ) {
			$default_settings = array(
				'supabase_url'     => '',
				'supabase_api_key' => '',
				'connection_valid' => false,
			);
			add_option( 'supportify_settings', $default_settings );
		}

		// Set default chat settings.
		if ( false === get_option( 'supportify_chat_settings' ) ) {
			$default_chat_settings = array(
				'enable_chat'       => true,
				'auto_embed'        => false,
				'chat_position'     => 'bottom-right',
				'welcome_message'   => __( 'Hi! How can we help you today?', 'supportify' ),
				'offline_message'   => __( 'We are currently offline. Please leave a message.', 'supportify' ),
			);
			add_option( 'supportify_chat_settings', $default_chat_settings );
		}

		// Set default ticket settings.
		if ( false === get_option( 'supportify_ticket_settings' ) ) {
			$default_ticket_settings = array(
				'enable_tickets'      => true,
				'require_login'       => false,
				'default_priority'    => 'medium',
				'notify_admin_email'  => get_option( 'admin_email' ),
			);
			add_option( 'supportify_ticket_settings', $default_ticket_settings );
		}

		// Set default plan settings (Free plan by default).
		if ( false === get_option( 'supportify_plan' ) ) {
			$default_plan = array(
				'plan_type'          => 'free',
				'chat_limit_per_day' => 5,
			);
			add_option( 'supportify_plan', $default_plan );
		}

		// Flush rewrite rules for potential custom endpoints.
		flush_rewrite_rules();

		// Set activation timestamp.
		if ( false === get_option( 'supportify_activated_at' ) ) {
			add_option( 'supportify_activated_at', current_time( 'timestamp' ) );
		}
	}
}
