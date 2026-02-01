<?php
/**
 * Support Ticket Form and List.
 *
 * Renders ticket submission form and user's ticket list.
 *
 * @package    Supportify
 * @subpackage Supportify/public
 * @since      1.0.0
 */

/**
 * Ticket form class.
 *
 * @since 1.0.0
 */
class Supportify_Ticket_Form {

	/**
	 * Render ticket shortcode.
	 *
	 * @since  1.0.0
	 * @return string HTML output.
	 */
	public static function render_shortcode() {
		$api = new Supportify_Supabase_API();
		
		if ( ! $api->is_ready() ) {
			return '<div class="supportify-error">' . esc_html__( 'Ticket system is not configured. Please contact the site administrator.', 'supportify' ) . '</div>';
		}

		ob_start();
		?>
		<div class="supportify-tickets-container">
			<div class="supportify-tickets-tabs">
				<button class="supportify-tab-button active" data-tab="submit">
					<?php esc_html_e( 'Submit Ticket', 'supportify' ); ?>
				</button>
				<button class="supportify-tab-button" data-tab="my-tickets">
					<?php esc_html_e( 'My Tickets', 'supportify' ); ?>
				</button>
			</div>

			<div class="supportify-tab-content" id="supportify-submit-tab">
				<h3><?php esc_html_e( 'Submit a Support Ticket', 'supportify' ); ?></h3>
				<form id="supportify-ticket-form">
					<div class="form-group">
						<label for="ticket-subject"><?php esc_html_e( 'Subject', 'supportify' ); ?> *</label>
						<input
							type="text"
							id="ticket-subject"
							name="subject"
							required
							placeholder="<?php esc_attr_e( 'Brief description of your issue', 'supportify' ); ?>"
						/>
					</div>

					<div class="form-group">
						<label for="ticket-priority"><?php esc_html_e( 'Priority', 'supportify' ); ?></label>
						<select id="ticket-priority" name="priority">
							<option value="low"><?php esc_html_e( 'Low', 'supportify' ); ?></option>
							<option value="medium" selected><?php esc_html_e( 'Medium', 'supportify' ); ?></option>
							<option value="high"><?php esc_html_e( 'High', 'supportify' ); ?></option>
							<option value="urgent"><?php esc_html_e( 'Urgent', 'supportify' ); ?></option>
						</select>
					</div>

					<div class="form-group">
						<label for="ticket-message"><?php esc_html_e( 'Message', 'supportify' ); ?> *</label>
						<textarea
							id="ticket-message"
							name="message"
							rows="6"
							required
							placeholder="<?php esc_attr_e( 'Describe your issue in detail...', 'supportify' ); ?>"
						></textarea>
					</div>

					<?php if ( Supportify_Features::is_feature_available( 'file_attachments' ) ) : ?>
						<div class="form-group">
							<label for="ticket-attachment"><?php esc_html_e( 'Attachment (optional)', 'supportify' ); ?></label>
							<input type="file" id="ticket-attachment" name="attachment" />
						</div>
					<?php else : ?>
						<div class="supportify-upgrade-notice">
							<?php echo wp_kses_post( Supportify_Features::get_upgrade_prompt( 'file_attachments' ) ); ?>
						</div>
					<?php endif; ?>

					<div class="form-actions">
						<button type="submit" class="supportify-button supportify-button-primary">
							<?php esc_html_e( 'Submit Ticket', 'supportify' ); ?>
						</button>
					</div>

					<div id="supportify-ticket-response" class="supportify-response"></div>
				</form>
			</div>

			<div class="supportify-tab-content" id="supportify-my-tickets-tab" style="display: none;">
				<h3><?php esc_html_e( 'Your Support Tickets', 'supportify' ); ?></h3>
				<div id="supportify-tickets-list">
					<p class="loading"><?php esc_html_e( 'Loading tickets...', 'supportify' ); ?></p>
				</div>
			</div>
		</div>

		<script type="text/html" id="tmpl-supportify-ticket-item">
			<div class="supportify-ticket-item" data-ticket-id="{{ data.id }}">
				<div class="ticket-header">
					<h4>{{ data.subject }}</h4>
					<span class="ticket-status status-{{ data.status }}">{{ data.status }}</span>
				</div>
				<div class="ticket-meta">
					<span class="ticket-priority priority-{{ data.priority }}">{{ data.priority }}</span>
					<span class="ticket-date">{{ data.created_at }}</span>
				</div>
			</div>
		</script>
		<?php
		return ob_get_clean();
	}
}
