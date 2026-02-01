<?php
/**
 * Live Chat Widget.
 *
 * Renders the frontend chat widget with realtime messaging.
 *
 * @package    Supportify
 * @subpackage Supportify/public
 * @since      1.0.0
 */

/**
 * Chat widget class.
 *
 * @since 1.0.0
 */
class Supportify_Chat_Widget {

	/**
	 * Render chat widget shortcode.
	 *
	 * @since  1.0.0
	 * @return string HTML output.
	 */
	public static function render_chat_widget() {
		// Check if Supabase is configured.
		$api = new Supportify_Supabase_API();
		if ( ! $api->is_ready() ) {
			return '<div class="supportify-error">' . esc_html__( 'Chat is not configured. Please contact the administrator.', 'supportify' ) . '</div>';
		}

		// Check if user can create chat.
		if ( ! Supportify_Features::can_create_chat() ) {
			return Supportify_Features::get_upgrade_prompt( 'live_chat_limit' );
		}

		ob_start();
		?>
		<!-- Full-Screen Chat Interface -->
		<div class="supportify-fullscreen-chat">
			<!-- Chat Header -->
			<div class="supportify-chat-header">
				<div class="chat-header-left">
					<div class="chat-status-indicator online"></div>
					<div class="chat-header-info">
						<h2><?php esc_html_e( 'Live Support Chat', 'supportify' ); ?></h2>
						<p class="chat-status-text"><?php esc_html_e( 'We\'re here to help', 'supportify' ); ?></p>
					</div>
				</div>
				<div class="chat-header-right">
					<button class="chat-header-btn" id="supportify-minimize-chat" title="<?php esc_attr_e( 'Minimize', 'supportify' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<line x1="5" y1="12" x2="19" y2="12"></line>
						</svg>
					</button>
				</div>
			</div>

			<!-- Chat Messages Area -->
			<div id="supportify-chat-messages" class="supportify-chat-messages">
				<div class="supportify-welcome-message">
					<div class="welcome-icon">
						<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
						</svg>
					</div>
					<h3><?php esc_html_e( 'Welcome to Live Support!', 'supportify' ); ?></h3>
					<p><?php esc_html_e( 'How can we help you today? Our support team is ready to assist.', 'supportify' ); ?></p>
				</div>
			</div>

			<!-- Typing Indicator -->
			<div id="supportify-chat-typing" class="supportify-chat-typing" style="display: none;">
				<div class="typing-indicator">
					<span></span>
					<span></span>
					<span></span>
				</div>
				<span class="typing-text"><?php esc_html_e( 'Support agent is typing...', 'supportify' ); ?></span>
			</div>

			<!-- Chat Input Area -->
			<div class="supportify-chat-input-area">
				<div class="chat-input-wrapper">
					<button class="chat-input-btn" id="supportify-attach-file" title="<?php esc_attr_e( 'Attach file', 'supportify' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path>
						</svg>
					</button>
					<textarea
						id="supportify-chat-message-input"
						class="chat-message-input"
						placeholder="<?php esc_attr_e( 'Type your message here...', 'supportify' ); ?>"
						rows="1"
					></textarea>
					<button id="supportify-send-message" class="supportify-send-button">
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<line x1="22" y1="2" x2="11" y2="13"></line>
							<polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
						</svg>
						<span><?php esc_html_e( 'Send', 'supportify' ); ?></span>
					</button>
				</div>
				<div class="chat-input-footer">
					<small><?php esc_html_e( 'Press Enter to send, Shift+Enter for new line', 'supportify' ); ?></small>
				</div>
			</div>
		</div>

		<!-- JavaScript Templates -->
		<script type="text/template" id="tmpl-supportify-chat-message">
			<div class="supportify-message message-{{ data.sender_type }}">
				<div class="message-avatar">
					<# if (data.sender_type === 'agent') { #>
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
							<circle cx="12" cy="7" r="4"></circle>
						</svg>
					<# } else { #>
						<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
							<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
							<circle cx="12" cy="7" r="4"></circle>
						</svg>
					<# } #>
				</div>
				<div class="message-content-wrapper">
					<div class="message-info">
						<span class="message-sender"><# if (data.sender_type === 'agent') { #>Support Agent<# } else { #>You<# } #></span>
						<span class="message-time">{{ data.created_at }}</span>
					</div>
					<div class="message-content">
						<p>{{ data.message }}</p>
					</div>
				</div>
			</div>
		</script>
		<?php
		return ob_get_clean();
	}
}
