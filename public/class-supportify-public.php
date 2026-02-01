<?php
/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and hooks for public-facing side.
 *
 * @package    Supportify
 * @subpackage Supportify/public
 * @since      1.0.0
 */

/**
 * The public-facing functionality of the plugin.
 *
 * @since 1.0.0
 */
class Supportify_Public {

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
	 * @param string $plugin_name The name of the plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;

		// Load public sub-classes.
		require_once SUPPORTIFY_PLUGIN_DIR . 'public/class-supportify-chat-widget.php';
		require_once SUPPORTIFY_PLUGIN_DIR . 'public/class-supportify-ticket-form.php';

		// Initialize shortcodes.
		$this->register_shortcodes();

		// Auto-embed chat widget if enabled.
		add_action( 'wp_footer', array( $this, 'maybe_embed_chat_widget' ) );
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			$this->plugin_name,
			SUPPORTIFY_PLUGIN_URL . 'assets/css/public.css',
			array(),
			$this->version,
			'all'
		);
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since 1.0.0
	 */
	public function enqueue_scripts() {
		// Enqueue Supabase JavaScript client from CDN.
		wp_enqueue_script(
			'supabase-js',
			'https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2',
			array(),
			'2.0',
			true
		);

		// Enqueue plugin scripts.
		wp_enqueue_script(
			$this->plugin_name . '-chat',
			SUPPORTIFY_PLUGIN_URL . 'assets/js/chat-widget.js',
			array( 'jquery', 'supabase-js' ),
			$this->version,
			true
		);

		wp_enqueue_script(
			$this->plugin_name . '-tickets',
			SUPPORTIFY_PLUGIN_URL . 'assets/js/tickets.js',
			array( 'jquery' ),
			$this->version,
			true
		);

		// Localize scripts with data.
		$api    = new Supportify_Supabase_API();
		$config = $api->get_client_config();

		wp_localize_script(
			$this->plugin_name . '-chat',
			'supportifyPublic',
			array(
				'ajax_url'   => admin_url( 'admin-ajax.php' ),
				'nonce'      => wp_create_nonce( 'supportify_public_nonce' ),
				'supabase'   => $config,
				'is_ready'   => $api->is_ready(),
			)
		);

		wp_localize_script(
			$this->plugin_name . '-tickets',
			'supportifyTickets',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'supportify_public_nonce' ),
			)
		);
	}

	/**
	 * Register shortcodes.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function register_shortcodes() {
		add_shortcode( 'supportify_chat', array( 'Supportify_Chat_Widget', 'render_chat_widget' ) );
		add_shortcode( 'supportify_tickets', array( 'Supportify_Ticket_Form', 'render_shortcode' ) );
	}

	/**
	 * Maybe auto-embed chat widget in footer.
	 *
	 * @since 1.0.0
	 */
	public function maybe_embed_chat_widget() {
		$settings = get_option( 'supportify_chat_settings', array() );
		
		if ( isset( $settings['auto_embed'] ) && $settings['auto_embed'] ) {
			echo do_shortcode( '[supportify_chat]' );
		}
	}
}
