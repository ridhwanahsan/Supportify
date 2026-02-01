<?php
/**
 * Supabase Settings Page.
 *
 * Manages Supabase connection credentials and validation.
 *
 * @package    Supportify
 * @subpackage Supportify/admin
 * @since      1.0.0
 */

/**
 * Settings page class.
 *
 * @since 1.0.0
 */
class Supportify_Settings {

	/**
	 * Render settings page.
	 *
	 * @since 1.0.0
	 */
	public function render_settings_page() {
		// Check user capabilities.
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Handle form submission.
		if ( isset( $_POST['supportify_settings_submit'] ) ) {
			$this->save_settings();
		}

		// Get current settings.
		$settings = get_option( 'supportify_settings', array() );
		$supabase_url = isset( $settings['supabase_url'] ) ? $settings['supabase_url'] : '';
		$api_key      = isset( $settings['supabase_api_key'] ) ? $settings['supabase_api_key'] : '';
		$is_valid     = isset( $settings['connection_valid'] ) ? $settings['connection_valid'] : false;

		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php settings_errors( 'supportify_messages' ); ?>

			<div class="supportify-settings-grid">
				<div class="supportify-settings-main">
					<form method="post" action="">
						<?php wp_nonce_field( 'supportify_settings_action', 'supportify_settings_nonce' ); ?>

						<table class="form-table" role="presentation">
							<tbody>
								<tr>
									<th scope="row">
										<label for="supabase_url"><?php esc_html_e( 'Supabase Project URL', 'supportify' ); ?></label>
									</th>
									<td>
										<input
											type="url"
											id="supabase_url"
											name="supabase_url"
											value="<?php echo esc_attr( $supabase_url ); ?>"
											class="regular-text"
											placeholder="https://xxxxxxxxxxxxx.supabase.co"
											required
										/>
										<p class="description">
											<?php esc_html_e( 'Your Supabase project URL (found in Project Settings > API)', 'supportify' ); ?>
										</p>
									</td>
								</tr>
								<tr>
									<th scope="row">
										<label for="supabase_api_key"><?php esc_html_e( 'Supabase API Key (anon)', 'supportify' ); ?></label>
									</th>
									<td>
										<input
											type="text"
											id="supabase_api_key"
											name="supabase_api_key"
											value="<?php echo esc_attr( $api_key ); ?>"
											class="regular-text"
											placeholder="eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
											required
										/>
										<p class="description">
											<?php esc_html_e( 'Your Supabase anon (public) API key. Never use the service_role key!', 'supportify' ); ?>
										</p>
									</td>
								</tr>
							</tbody>
						</table>

						<?php if ( $is_valid ) : ?>
							<div class="notice notice-success inline">
								<p>
									<span class="dashicons dashicons-yes-alt"></span>
									<?php esc_html_e( 'Connected to Supabase successfully!', 'supportify' ); ?>
								</p>
							</div>
						<?php endif; ?>

						<?php submit_button( __( 'Save & Test Connection', 'supportify' ), 'primary', 'supportify_settings_submit' ); ?>
					</form>
				</div>

				<div class="supportify-settings-sidebar">
					<div class="supportify-help-card">
						<h3><?php esc_html_e( 'Setup Guide', 'supportify' ); ?></h3>
						<ol>
							<li><?php esc_html_e( 'Create a Supabase account at supabase.com', 'supportify' ); ?></li>
							<li><?php esc_html_e( 'Create a new project', 'supportify' ); ?></li>
							<li><?php esc_html_e( 'Run the schema.sql in your Supabase SQL Editor', 'supportify' ); ?></li>
							<li><?php esc_html_e( 'Get your Project URL and anon key from Project Settings > API', 'supportify' ); ?></li>
							<li><?php esc_html_e( 'Enter credentials above and save', 'supportify' ); ?></li>
						</ol>
						<p>
							<a href="<?php echo esc_url( SUPPORTIFY_PLUGIN_DIR . 'database/schema.sql' ); ?>" class="button button-secondary">
								<?php esc_html_e( 'View schema.sql', 'supportify' ); ?>
							</a>
						</p>
					</div>

					<div class="supportify-help-card">
						<h3><?php esc_html_e( 'Documentation', 'supportify' ); ?></h3>
						<ul>
							<li><a href="#"><?php esc_html_e( 'Full Setup Guide', 'supportify' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Troubleshooting', 'supportify' ); ?></a></li>
							<li><a href="#"><?php esc_html_e( 'Security Best Practices', 'supportify' ); ?></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Save settings and validate connection.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function save_settings() {
		// Verify nonce.
		if ( ! isset( $_POST['supportify_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['supportify_settings_nonce'] ) ), 'supportify_settings_action' ) ) {
			add_settings_error(
				'supportify_messages',
				'supportify_nonce_error',
				__( 'Security check failed. Please try again.', 'supportify' ),
				'error'
			);
			return;
		}

		// Sanitize inputs.
		$supabase_url = isset( $_POST['supabase_url'] ) ? esc_url_raw( wp_unslash( $_POST['supabase_url'] ) ) : '';
		$api_key      = isset( $_POST['supabase_api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['supabase_api_key'] ) ) : '';

		// Save settings.
		$settings = array(
			'supabase_url'     => $supabase_url,
			'supabase_api_key' => $api_key,
			'connection_valid' => false,
		);

		update_option( 'supportify_settings', $settings );

		// Validate connection.
		$api    = new Supportify_Supabase_API();
		$result = $api->validate_connection();

		if ( $result['success'] ) {
			$settings['connection_valid'] = true;
			update_option( 'supportify_settings', $settings );

			add_settings_error(
				'supportify_messages',
				'supportify_connection_success',
				$result['message'],
				'success'
			);
		} else {
			add_settings_error(
				'supportify_messages',
				'supportify_connection_error',
				$result['message'],
				'error'
			);
		}
	}
}
