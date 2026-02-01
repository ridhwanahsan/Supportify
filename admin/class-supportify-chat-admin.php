<?php
/**
 * Live Chat Admin Interface.
 *
 * Admin page to view and respond to live chats.
 *
 * @package    Supportify
 * @subpackage Supportify/admin
 * @since      1.0.0
 */

/**
 * Chat admin class.
 *
 * @since 1.0.0
 */
class Supportify_Chat_Admin {

	/**
	 * Render chat admin page.
	 *
	 * @since 1.0.0
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<div class="supportify-chat-admin">
				<div class="supportify-chat-list">
					<h2><?php esc_html_e( 'Active Chats', 'supportify' ); ?></h2>
					<div id="supportify-chats-container">
						<p><?php esc_html_e( 'Loading chats...', 'supportify' ); ?></p>
					</div>
				</div>

				<div class="supportify-chat-conversation" id="supportify-chat-conversation">
					<div class="supportify-no-chat-selected">
						<p><?php esc_html_e( 'Select a chat to view conversation', 'supportify' ); ?></p>
					</div>
				</div>
			</div>
		</div>

		<script type="text/html" id="tmpl-supportify-chat-item">
			<div class="supportify-chat-item" data-chat-id="{{ data.id }}">
				<div class="chat-info">
					<strong>{{ data.session_id }}</strong>
					<span class="chat-status status-{{ data.status }}">{{ data.status }}</span>
				</div>
				<div class="chat-meta">
					<span class="chat-time">{{ data.created_at }}</span>
				</div>
			</div>
		</script>

		<script type="text/html" id="tmpl-supportify-chat-message">
			<div class="supportify-message message-{{ data.sender_type }}">
				<div class="message-content">
					<p>{{ data.message }}</p>
				</div>
				<div class="message-meta">
					<span class="message-time">{{ data.created_at }}</span>
				</div>
			</div>
		</script>
		<?php
	}
}
