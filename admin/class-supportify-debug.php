<?php
/**
 * Debug & Connection Status Page.
 *
 * Displays connection diagnostics and system information.
 *
 * @package    Supportify
 * @subpackage Supportify/admin
 * @since      1.0.0
 */

/**
 * Debug page class.
 *
 * @since 1.0.0
 */
class Supportify_Debug {

	/**
	 * Render debug page.
	 *
	 * @since 1.0.0
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = get_option( 'supportify_settings', array() );
		$api      = new Supportify_Supabase_API();

		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<div class="supportify-debug-grid">
				<div class="supportify-debug-section">
					<h2><?php esc_html_e( 'Connection Test', 'supportify' ); ?></h2>
					<p><?php esc_html_e( 'Test your connection to Supabase:', 'supportify' ); ?></p>
					<button id="supportify-test-connection" class="button button-primary">
						<?php esc_html_e( 'Test Connection', 'supportify' )    ; ?>
					</button>
					<div id="supportify-connection-result" style="margin-top: 15px;"></div>
				</div>

				<div class="supportify-debug-section">
					<h2><?php esc_html_e( 'Supabase Configuration', 'supportify' ); ?></h2>
					<table class="widefat">
						<tbody>
							<tr>
								<th><?php esc_html_e( 'Project URL', 'supportify' ); ?></th>
								<td>
									<?php
									if ( ! empty( $settings['supabase_url'] ) ) {
										echo '<code>' . esc_html( $settings['supabase_url'] ) . '</code>';
									} else {
										echo '<span style="color: red;">' . esc_html__( 'Not configured', 'supportify' ) . '</span>';
									}
									?>
								</td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'API Key', 'supportify' ); ?></th>
								<td>
									<?php
									if ( ! empty( $settings['supabase_api_key'] ) ) {
										echo '<code>' . esc_html( substr( $settings['supabase_api_key'], 0, 20 ) ) . '...</code>';
									} else {
										echo '<span style="color: red;">' . esc_html__( 'Not configured', 'supportify' ) . '</span>';
									}
									?>
								</td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'Connection Status', 'supportify' ); ?></th>
								<td>
									<?php
									if ( isset( $settings['connection_valid'] ) && $settings['connection_valid'] ) {
										echo '<span style="color: green;">✓ ' . esc_html__( 'Connected', 'supportify' ) . '</span>';
									} else {
										echo '<span style="color: orange;">⚠ ' . esc_html__( 'Not validated', 'supportify' ) . '</span>';
									}
									?>
								</td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'API Ready', 'supportify' ); ?></th>
								<td>
									<?php
									if ( $api->is_ready() ) {
										echo '<span style="color: green;">✓ ' . esc_html__( 'Ready', 'supportify' ) . '</span>';
									} else {
										echo '<span style="color: red;">✗ ' . esc_html__( 'Not Ready', 'supportify' ) . '</span>';
									}
									?>
								</td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="supportify-debug-section">
					<h2><?php esc_html_e( 'System Information', 'supportify' ); ?></h2>
					<table class="widefat">
						<tbody>
							<tr>
								<th><?php esc_html_e( 'WordPress Version', 'supportify' ); ?></th>
								<td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'PHP Version', 'supportify' ); ?></th>
								<td><?php echo esc_html( phpversion() ); ?></td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'Plugin Version', 'supportify' ); ?></th>
								<td><?php echo esc_html( SUPPORTIFY_VERSION ); ?></td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'Site URL', 'supportify' ); ?></th>
								<td><code><?php echo esc_html( get_site_url() ); ?></code></td>
							</tr>
							<tr>
								<th><?php esc_html_e( 'Multisite', 'supportify' ); ?></th>
								<td><?php echo is_multisite() ? esc_html__( 'Yes', 'supportify' ) : esc_html__( 'No', 'supportify' ); ?></td>
							</tr>
						</tbody>
					</table>
				</div>

				<div class="supportify-debug-section">
					<h2><?php esc_html_e( 'Required Supabase Tables', 'supportify' ); ?></h2>
					<p><?php esc_html_e( 'Make sure these tables exist in your Supabase project:', 'supportify' ); ?></p>
					<ul>
						<li><code>tickets</code></li>
						<li><code>messages</code></li>
						<li><code>live_chats</code></li>
						<li><code>chat_messages</code></li>
					</ul>
					<p>
						<a href="<?php echo esc_url( SUPPORTIFY_PLUGIN_URL . 'database/schema.sql' ); ?>" class="button" target="_blank">
							<?php esc_html_e( 'View SQL Schema', 'supportify' ); ?>
						</a>
					</p>
				</div>

				<div class="supportify-debug-section">
					<h2><?php esc_html_e( 'RLS Policies', 'supportify' ); ?></h2>
					<p><?php esc_html_e( 'Row Level Security must be enabled on all tables. Check the RLS policies in your Supabase project.', 'supportify' ); ?></p>
					<p>
						<a href="<?php echo esc_url( SUPPORTIFY_PLUGIN_URL . 'database/rls-policies.sql' ); ?>" class="button" target="_blank">
							<?php esc_html_e( 'View RLS Policies', 'supportify' ); ?>
						</a>
					</p>
				</div>
			</div>
		</div>
		<?php
	}
}
