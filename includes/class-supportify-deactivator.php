<?php
/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */

/**
 * Fired during plugin deactivation.
 *
 * @since 1.0.0
 */
class Supportify_Deactivator {

	/**
	 * Plugin deactivation handler.
	 *
	 * Flushes rewrite rules and performs cleanup.
	 *
	 * @since 1.0.0
	 */
	public static function deactivate() {
		
		// Flush rewrite rules.
		flush_rewrite_rules();

		// Note: We do NOT delete user data or settings on deactivation.
		// Data removal should only happen during uninstall.
		// See uninstall.php for data cleanup.
	}
}
