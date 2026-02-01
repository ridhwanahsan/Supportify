<?php
/**
 * Support Tickets Admin Interface.
 *
 * Admin page to view and manage support tickets.
 *
 * @package    Supportify
 * @subpackage Supportify/admin
 * @since      1.0.0
 */

/**
 * Tickets admin class.
 *
 * @since 1.0.0
 */
class Supportify_Tickets_Admin {

	/**
	 * Render tickets admin page.
	 *
	 * @since 1.0.0
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$current_status = isset( $_GET['status'] ) ? sanitize_text_field( wp_unslash( $_GET['status'] ) ) : 'all';

		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<div class="supportify-tickets-filters">
				<ul class="subsubsub">
					<li>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=supportify-tickets' ) ); ?>" class="<?php echo 'all' === $current_status ? 'current' : ''; ?>">
							<?php esc_html_e( 'All', 'supportify' ); ?>
						</a> |
					</li>
					<li>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=supportify-tickets&status=open' ) ); ?>" class="<?php echo 'open' === $current_status ? 'current' : ''; ?>">
							<?php esc_html_e( 'Open', 'supportify' ); ?>
						</a> |
					</li>
					<li>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=supportify-tickets&status=pending' ) ); ?>" class="<?php echo 'pending' === $current_status ? 'current' : ''; ?>">
							<?php esc_html_e( 'Pending', 'supportify' ); ?>
						</a> |
					</li>
					<li>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=supportify-tickets&status=solved' ) ); ?>" class="<?php echo 'solved' === $current_status ? 'current' : ''; ?>">
							<?php esc_html_e( 'Solved', 'supportify' ); ?>
						</a> |
					</li>
					<li>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=supportify-tickets&status=closed' ) ); ?>" class="<?php echo 'closed' === $current_status ? 'current' : ''; ?>">
							<?php esc_html_e( 'Closed', 'supportify' ); ?>
						</a>
					</li>
				</ul>
			</div>

			<div id="supportify-tickets-list" data-status="<?php echo esc_attr( $current_status ); ?>">
				<p><?php esc_html_e( 'Loading tickets...', 'supportify' ); ?></p>
			</div>
		</div>

		<script type="text/html" id="tmpl-supportify-ticket-row">
			<tr data-ticket-id="{{ data.id }}">
				<td class="ticket-id">#{{ data.id.substring(0, 8) }}</td>
				<td class="ticket-subject">
					<strong>{{ data.subject }}</strong>
				</td>
				<td class="ticket-status">
					<select class="supportify-ticket-status-select" data-ticket-id="{{ data.id }}">
						<option value="open" <# if (data.status === 'open') { #>selected<# } #>><?php esc_html_e( 'Open', 'supportify' ); ?></option>
						<option value="pending" <# if (data.status === 'pending') { #>selected<# } #>><?php esc_html_e( 'Pending', 'supportify' ); ?></option>
						<option value="solved" <# if (data.status === 'solved') { #>selected<# } #>><?php esc_html_e( 'Solved', 'supportify' ); ?></option>
						<option value="closed" <# if (data.status === 'closed') { #>selected<# } #>><?php esc_html_e( 'Closed', 'supportify' ); ?></option>
					</select>
				</td>
				<td class="ticket-priority">
					<span class="priority-badge priority-{{ data.priority }}">{{ data.priority }}</span>
				</td>
				<td class="ticket-date">{{ data.created_at }}</td>
				<td class="ticket-actions">
					<button class="button button-small view-ticket" data-ticket-id="{{ data.id }}">
						<?php esc_html_e( 'View', 'supportify' ); ?>
					</button>
				</td>
			</tr>
		</script>
		<?php
	}
}
