<?php
/**
 * AJAX Request Handlers.
 *
 * Handles all AJAX requests for chat, tickets, and admin actions.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */

/**
 * AJAX handler class.
 *
 * @since 1.0.0
 */
class Supportify_Ajax {

	/**
	 * Supabase API instance.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    Supportify_Supabase_API
	 */
	private $supabase;

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->supabase = new Supportify_Supabase_API();
	}

	/**
	 * Initialize AJAX hooks.
	 *
	 * @since 1.0.0
	 */
	public function init() {
		// Public AJAX actions (for both logged-in and non-logged-in users).
		add_action( 'wp_ajax_supportify_send_chat_message', array( $this, 'send_chat_message' ) );
		add_action( 'wp_ajax_nopriv_supportify_send_chat_message', array( $this, 'send_chat_message' ) );

		add_action( 'wp_ajax_supportify_get_chat_messages', array( $this, 'get_chat_messages' ) );
		add_action( 'wp_ajax_nopriv_supportify_get_chat_messages', array( $this, 'get_chat_messages' ) );

		add_action( 'wp_ajax_supportify_create_chat', array( $this, 'create_chat' ) );
		add_action( 'wp_ajax_nopriv_supportify_create_chat', array( $this, 'create_chat' ) );

		add_action( 'wp_ajax_supportify_create_ticket', array( $this, 'create_ticket' ) );
		add_action( 'wp_ajax_nopriv_supportify_create_ticket', array( $this, 'create_ticket' ) );

		add_action( 'wp_ajax_supportify_get_tickets', array( $this, 'get_tickets' ) );
		add_action( 'wp_ajax_supportify_reply_ticket', array( $this, 'reply_ticket' ) );

		// Admin-only AJAX actions.
		add_action( 'wp_ajax_supportify_test_connection', array( $this, 'test_connection' ) );
		add_action( 'wp_ajax_supportify_get_admin_chats', array( $this, 'get_admin_chats' ) );
		add_action( 'wp_ajax_supportify_update_ticket_status', array( $this, 'update_ticket_status' ) );
		add_action( 'wp_ajax_supportify_get_admin_tickets', array( $this, 'get_admin_tickets' ) );
	}

	/**
	 * Test Supabase connection (Admin only).
	 *
	 * @since 1.0.0
	 */
	public function test_connection() {
		check_ajax_referer( 'supportify_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized access.', 'supportify' ) ) );
		}

		$result = $this->supabase->validate_connection();

		if ( $result['success'] ) {
			wp_send_json_success( $result );
		} else {
			wp_send_json_error( $result );
		}
	}

	/**
	 * Create new chat session.
	 *
	 * @since 1.0.0
	 */
	public function create_chat() {
		check_ajax_referer( 'supportify_public_nonce', 'nonce' );

		// Check if user can create chat (feature limit).
		$can_create = Supportify_Features::can_create_chat();
		if ( is_wp_error( $can_create ) ) {
			wp_send_json_error( array( 'message' => $can_create->get_error_message() ) );
		}

		$user_identifier = Supportify_User_Mapper::get_current_user_identifier();
		$user_data       = Supportify_User_Mapper::get_supabase_user_data( $user_identifier );

		$chat_data = array(
			'session_id'  => 'user' === $user_identifier['type'] ? 'user_' . $user_identifier['id'] . '_' . time() : $user_identifier['id'],
			'wp_user_id'  => $user_data['wp_user_id'],
			'wp_site_url' => $user_data['wp_site_url'],
			'status'      => 'open',
			'created_at'  => gmdate( 'Y-m-d H:i:s' ),
		);

		$result = $this->supabase->insert( 'live_chats', $chat_data );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array(
			'chat'    => $result,
			'message' => __( 'Chat session created successfully.', 'supportify' ),
		) );
	}

	/**
	 * Send chat message.
	 *
	 * @since 1.0.0
	 */
	public function send_chat_message() {
		check_ajax_referer( 'supportify_public_nonce', 'nonce' );

		$chat_id = isset( $_POST['chat_id'] ) ? sanitize_text_field( wp_unslash( $_POST['chat_id'] ) ) : '';
		$message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		if ( empty( $chat_id ) || empty( $message ) ) {
			wp_send_json_error( array( 'message' => __( 'Chat ID and message are required.', 'supportify' ) ) );
		}

		$user_identifier = Supportify_User_Mapper::get_current_user_identifier();

		$message_data = array(
			'chat_id'     => $chat_id,
			'sender_type' => 'user',
			'sender_id'   => $user_identifier['id'],
			'message'     => $message,
			'created_at'  => gmdate( 'Y-m-d H:i:s' ),
		);

		$result = $this->supabase->insert( 'chat_messages', $message_data );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array(
			'message_data' => $result,
			'message'      => __( 'Message sent successfully.', 'supportify' ),
		) );
	}

	/**
	 * Get chat messages.
	 *
	 * @since 1.0.0
	 */
	public function get_chat_messages() {
		check_ajax_referer( 'supportify_public_nonce', 'nonce' );

		$chat_id = isset( $_POST['chat_id'] ) ? sanitize_text_field( wp_unslash( $_POST['chat_id'] ) ) : '';

		if ( empty( $chat_id ) ) {
			wp_send_json_error( array( 'message' => __( 'Chat ID is required.', 'supportify' ) ) );
		}

		$result = $this->supabase->select(
			'chat_messages',
			array(
				'eq'    => array( 'chat_id' => $chat_id ),
				'order' => 'created_at.asc',
				'limit' => 100,
			)
		);

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'messages' => $result ) );
	}

	/**
	 * Create new support ticket.
	 *
	 * @since 1.0.0
	 */
	public function create_ticket() {
		check_ajax_referer( 'supportify_public_nonce', 'nonce' );

		$subject  = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : '';
		$message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
		$priority = isset( $_POST['priority'] ) ? sanitize_text_field( wp_unslash( $_POST['priority'] ) ) : 'medium';

		if ( empty( $subject ) || empty( $message ) ) {
			wp_send_json_error( array( 'message' => __( 'Subject and message are required.', 'supportify' ) ) );
		}

		$user_identifier = Supportify_User_Mapper::get_current_user_identifier();
		$user_data       = Supportify_User_Mapper::get_supabase_user_data( $user_identifier );

		// Create ticket.
		$ticket_data = array(
			'wp_user_id'  => $user_data['wp_user_id'],
			'wp_site_url' => $user_data['wp_site_url'],
			'subject'     => $subject,
			'status'      => 'open',
			'priority'    => $priority,
			'created_at'  => gmdate( 'Y-m-d H:i:s' ),
		);

		$ticket_result = $this->supabase->insert( 'tickets', $ticket_data );

		if ( is_wp_error( $ticket_result ) ) {
			wp_send_json_error( array( 'message' => $ticket_result->get_error_message() ) );
		}

		// Add first message to ticket.
		if ( ! empty( $ticket_result ) && isset( $ticket_result[0]['id'] ) ) {
			$message_data = array(
				'ticket_id'   => $ticket_result[0]['id'],
				'sender_type' => 'user',
				'sender_id'   => (string) $user_identifier['id'],
				'message'     => $message,
				'created_at'  => gmdate( 'Y-m-d H:i:s' ),
			);

			$this->supabase->insert( 'messages', $message_data );
		}

		wp_send_json_success( array(
			'ticket'  => $ticket_result,
			'message' => __( 'Ticket created successfully.', 'supportify' ),
		) );
	}

	/**
	 * Get user tickets.
	 *
	 * @since 1.0.0
	 */
	public function get_tickets() {
		check_ajax_referer( 'supportify_public_nonce', 'nonce' );

		$user_identifier = Supportify_User_Mapper::get_current_user_identifier();

		$where = array();
		if ( 'user' === $user_identifier['type'] ) {
			$where['wp_user_id'] = $user_identifier['id'];
		}

		$result = $this->supabase->select(
			'tickets',
			array(
				'eq'    => $where,
				'order' => 'created_at.desc',
				'limit' => 50,
			)
		);

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'tickets' => $result ) );
	}

	/**
	 * Reply to ticket.
	 *
	 * @since 1.0.0
	 */
	public function reply_ticket() {
		check_ajax_referer( 'supportify_public_nonce', 'nonce' );

		$ticket_id = isset( $_POST['ticket_id'] ) ? sanitize_text_field( wp_unslash( $_POST['ticket_id'] ) ) : '';
		$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		if ( empty( $ticket_id ) || empty( $message ) ) {
			wp_send_json_error( array( 'message' => __( 'Ticket ID and message are required.', 'supportify' ) ) );
		}

		$user_identifier = Supportify_User_Mapper::get_current_user_identifier();

		$message_data = array(
			'ticket_id'   => $ticket_id,
			'sender_type' => current_user_can( 'manage_options' ) ? 'agent' : 'user',
			'sender_id'   => (string) $user_identifier['id'],
			'message'     => $message,
			'created_at'  => gmdate( 'Y-m-d H:i:s' ),
		);

		$result = $this->supabase->insert( 'messages', $message_data );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array(
			'message_data' => $result,
			'message'      => __( 'Reply sent successfully.', 'supportify' ),
		) );
	}

	/**
	 * Get all chats for admin.
	 *
	 * @since 1.0.0
	 */
	public function get_admin_chats() {
		check_ajax_referer( 'supportify_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized access.', 'supportify' ) ) );
		}

		$result = $this->supabase->select(
			'live_chats',
			array(
				'order' => 'created_at.desc',
				'limit' => 100,
			)
		);

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'chats' => $result ) );
	}

	/**
	 * Get all tickets for admin.
	 *
	 * @since 1.0.0
	 */
	public function get_admin_tickets() {
		check_ajax_referer( 'supportify_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized access.', 'supportify' ) ) );
		}

		$status = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : '';

		$args = array(
			'order' => 'created_at.desc',
			'limit' => 100,
		);

		if ( ! empty( $status ) ) {
			$args['eq'] = array( 'status' => $status );
		}

		$result = $this->supabase->select( 'tickets', $args );

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array( 'tickets' => $result ) );
	}

	/**
	 * Update ticket status (Admin only).
	 *
	 * @since 1.0.0
	 */
	public function update_ticket_status() {
		check_ajax_referer( 'supportify_admin_nonce', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized access.', 'supportify' ) ) );
		}

		$ticket_id = isset( $_POST['ticket_id'] ) ? sanitize_text_field( wp_unslash( $_POST['ticket_id'] ) ) : '';
		$status    = isset( $_POST['status'] ) ? sanitize_text_field( wp_unslash( $_POST['status'] ) ) : '';

		if ( empty( $ticket_id ) || empty( $status ) ) {
			wp_send_json_error( array( 'message' => __( 'Ticket ID and status are required.', 'supportify' ) ) );
		}

		$result = $this->supabase->update(
			'tickets',
			array( 'status' => $status ),
			array( 'id' => 'eq.' . $ticket_id )
		);

		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}

		wp_send_json_success( array(
			'ticket'  => $result,
			'message' => __( 'Ticket status updated successfully.', 'supportify' ),
		) );
	}
}
