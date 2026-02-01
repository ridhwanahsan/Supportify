<?php
/**
 * Plan & Features Settings Page.
 *
 * Manages plan type and displays feature comparison.
 *
 * @package    Supportify
 * @subpackage Supportify/admin
 * @since      1.0.0
 */

/**
 * Plan settings class.
 *
 * @since 1.0.0
 */
class Supportify_Plan_Settings {

	/**
	 * Render plan settings page.
	 *
	 * @since 1.0.0
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Handle form submission.
		if ( isset( $_POST['supportify_plan_submit'] ) ) {
			$this->save_plan();
		}

		$plan      = get_option( 'supportify_plan', array() );
		$plan_type = isset( $plan['plan_type'] ) ? $plan['plan_type'] : 'free';
		$features  = Supportify_Features::get_feature_comparison();

		?>
		<div class="wrap">
			<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

			<?php settings_errors( 'supportify_plan_messages' ); ?>

			<div class="supportify-plan-grid">
				<div class="supportify-plan-main">
					<div class="supportify-current-plan">
						<h2><?php esc_html_e( 'Current Plan', 'supportify' ); ?></h2>
						<div class="plan-card <?php echo 'paid' === $plan_type ? 'plan-paid' : 'plan-free'; ?>">
							<h3><?php echo 'paid' === $plan_type ? esc_html__( 'Paid Plan', 'supportify' ) : esc_html__( 'Free Plan', 'supportify' ); ?></h3>
							<p>
								<?php
								if ( 'paid' === $plan_type ) {
									esc_html_e( 'You have access to all premium features.', 'supportify' );
								} else {
									esc_html_e( 'You are using the free version with limited features.', 'supportify' );
								}
								?>
							</p>
						</div>
					</div>

					<div class="supportify-plan-toggle">
						<h2><?php esc_html_e( 'Change Plan (Testing)', 'supportify' ); ?></h2>
						<form method="post" action="">
							<?php wp_nonce_field( 'supportify_plan_action', 'supportify_plan_nonce' ); ?>
							
							<table class="form-table">
								<tbody>
									<tr>
										<th scope="row"><?php esc_html_e( 'Plan Type', 'supportify' ); ?></th>
										<td>
											<label>
												<input type="radio" name="plan_type" value="free" <?php checked( $plan_type, 'free' ); ?> />
												<?php esc_html_e( 'Free Plan', 'supportify' ); ?>
											</label>
											<br />
											<label>
												<input type="radio" name="plan_type" value="paid" <?php checked( $plan_type, 'paid' ); ?> />
												<?php esc_html_e( 'Paid Plan', 'supportify' ); ?>
											</label>
											<p class="description">
												<?php esc_html_e( 'This is for testing purposes. In production, this would be controlled by a licensing system.', 'supportify' ); ?>
											</p>
										</td>
									</tr>
								</tbody>
							</table>

							<?php submit_button( __( 'Update Plan', 'supportify' ), 'primary', 'supportify_plan_submit' ); ?>
						</form>
					</div>

					<div class="supportify-feature-comparison">
						<h2><?php esc_html_e( 'Feature Comparison', 'supportify' ); ?></h2>
						<table class="widefat fixed striped">
							<thead>
								<tr>
									<th><?php esc_html_e( 'Feature', 'supportify' ); ?></th>
									<th><?php esc_html_e( 'Free', 'supportify' ); ?></th>
									<th><?php esc_html_e( 'Paid', 'supportify' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $features as $feature ) : ?>
									<tr>
										<td><?php echo esc_html( $feature['feature'] ); ?></td>
										<td>
											<?php
											if ( true === $feature['free'] ) {
												echo '<span class="dashicons dashicons-yes-alt" style="color: green;"></span>';
											} elseif ( false === $feature['free'] ) {
												echo '<span class="dashicons dashicons-minus" style="color: #ccc;"></span>';
											} else {
												echo esc_html( $feature['free'] );
											}
											?>
										</td>
										<td>
											<?php
											if ( true === $feature['paid'] ) {
												echo '<span class="dashicons dashicons-yes-alt" style="color: green;"></span>';
											} elseif ( false === $feature['paid'] ) {
												echo '<span class="dashicons dashicons-minus" style="color: #ccc;"></span>';
											} else {
												echo esc_html( $feature['paid'] );
											}
											?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>

				<div class="supportify-plan-sidebar">
					<div class="supportify-help-card">
						<h3><?php esc_html_e( 'Upgrade to Paid', 'supportify' ); ?></h3>
						<p><?php esc_html_e( 'Unlock all premium features including unlimited chats, file uploads, and priority support.', 'supportify' ); ?></p>
						<p>
							<a href="#" class="button button-primary button-large">
								<?php esc_html_e( 'Get Paid Plan', 'supportify' ); ?>
							</a>
						</p>
						<p class="description">
							<?php esc_html_e( 'Note: Payment integration is not included in this version. This is a placeholder for future licensing.', 'supportify' ); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Save plan settings.
	 *
	 * @since  1.0.0
	 * @access private
	 */
	private function save_plan() {
		if ( ! isset( $_POST['supportify_plan_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['supportify_plan_nonce'] ) ), 'supportify_plan_action' ) ) {
			add_settings_error( 'supportify_plan_messages', 'supportify_nonce_error', __( 'Security check failed.', 'supportify' ), 'error' );
			return;
		}

		$plan_type = isset( $_POST['plan_type'] ) ? sanitize_text_field( wp_unslash( $_POST['plan_type'] ) ) : 'free';

		$plan = array(
			'plan_type'          => $plan_type,
			'chat_limit_per_day' => 'free' === $plan_type ? 5 : -1,
		);

		update_option( 'supportify_plan', $plan );

		add_settings_error(
			'supportify_plan_messages',
			'supportify_plan_success',
			__( 'Plan updated successfully.', 'supportify' ),
			'success'
		);
	}
}
