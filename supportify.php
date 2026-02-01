<?php
/**
 * Plugin Name:       Supportify
 * Plugin URI:        https://supportify.io
 * Description:       Live Chat & Support Ticket System powered by Supabase. Realtime messaging, user support, and ticket management.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Your Name
 * Author URI:        https://yoursite.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       supportify
 * Domain Path:       /languages
 *
 * @package Supportify
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 */
define( 'SUPPORTIFY_VERSION', '1.0.0' );

/**
 * Plugin directory path.
 */
define( 'SUPPORTIFY_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'SUPPORTIFY_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'SUPPORTIFY_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-supportify-activator.php
 */
function activate_supportify() {
	require_once SUPPORTIFY_PLUGIN_DIR . 'includes/class-supportify-activator.php';
	Supportify_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-supportify-deactivator.php
 */
function deactivate_supportify() {
	require_once SUPPORTIFY_PLUGIN_DIR . 'includes/class-supportify-deactivator.php';
	Supportify_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_supportify' );
register_deactivation_hook( __FILE__, 'deactivate_supportify' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require_once SUPPORTIFY_PLUGIN_DIR . 'includes/class-supportify.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since 1.0.0
 */
function run_supportify() {
	$plugin = new Supportify();
	$plugin->run();
}

run_supportify();
