<?php
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for admin area.
 *
 * @package    Supportify
 * @subpackage Supportify/admin
 * @since      1.0.0
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * @since 1.0.0
 */
class Supportify_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since 1.0.0
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;

		// Load admin sub-classes.
		require_once SUPPORTIFY_PLUGIN_DIR . 'admin/class-supportify-settings.php';
		require_once SUPPORTIFY_PLUGIN_DIR . 'admin/class-supportify-chat-admin.php';
		require_once SUPPORTIFY_PLUGIN_DIR . 'admin/class-supportify-tickets-admin.php';
		require_once SUPPORTIFY_PLUGIN_DIR . 'admin/class-supportify-plan-settings.php';
		require_once SUPPORTIFY_PLUGIN_DIR . 'admin/class-supportify-debug.php';
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			SUPPORTIFY_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		wp_enqueue_script(
			$this->plugin_name,
			SUPPORTIFY_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			$this->version,
			false
		);

		// Localize script with AJAX URL and nonce.
		wp_localize_script(
			$this->plugin_name,
			'supportifyAdmin',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'supportify_admin_nonce' ),
			)
		);
	}

	/**
	 * Add admin menu pages.
	 *
	 * @since 1.0.0
	 */
	public function add_admin_menu() {
		// Main menu page.
		add_menu_page(
			__( 'Supportify', 'supportify' ),
			__( 'Supportify', 'supportify' ),
			'manage_options',
			'supportify',
			array( new Supportify_Settings(), 'render_settings_page' ),
			'dashicons-format-chat',
			58
		);

		// Supabase Settings (same as main menu).
		add_submenu_page(
			'supportify',
			__( 'Supabase Settings', 'supportify' ),
			__( 'Settings', 'supportify' ),
			'manage_options',
			'supportify',
			array( new Supportify_Settings(), 'render_settings_page' )
		);

		// Live Chat.
		add_submenu_page(
			'supportify',
			__( 'Live Chat', 'supportify' ),
			__( 'Live Chat', 'supportify' ),
			'manage_options',
			'supportify-chat',
			array( new Supportify_Chat_Admin(), 'render_page' )
		);

		// Tickets.
		add_submenu_page(
			'supportify',
			__( 'Support Tickets', 'supportify' ),
			__( 'Tickets', 'supportify' ),
			'manage_options',
			'supportify-tickets',
			array( new Supportify_Tickets_Admin(), 'render_page' )
		);

		// Plan & Features.
		add_submenu_page(
			'supportify',
			__( 'Plan & Features', 'supportify' ),
			__( 'Plan & Features', 'supportify' ),
			'manage_options',
			'supportify-plan',
			array( new Supportify_Plan_Settings(), 'render_page' )
		);

		// Debug.
		add_submenu_page(
			'supportify',
			__( 'Debug & Connection', 'supportify' ),
			__( 'Debug', 'supportify' ),
			'manage_options',
			'supportify-debug',
			array( new Supportify_Debug(), 'render_page' )
		);
	}
}
