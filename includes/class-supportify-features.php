<?php
/**
 * Feature Management System.
 *
 * Manages free vs paid plan features and limitations.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */

/**
 * Feature flags class.
 *
 * @since 1.0.0
 */
class Supportify_Features {

	/**
	 * Check if current plan is paid.
	 *
	 * @since  1.0.0
	 * @return bool
	 */
	public static function is_paid_plan() {
		$plan = get_option( 'supportify_plan', array() );
		return isset( $plan['plan_type'] ) && 'paid' === $plan['plan_type'];
	}

	/**
	 * Check if feature is available.
	 *
	 * @since  1.0.0
	 * @param  string $feature Feature key.
	 * @return bool
	 */
	public static function is_feature_available( $feature ) {
		$features = self::get_available_features();
		return in_array( $feature, $features, true );
	}

	/**
	 * Get list of available features for current plan.
	 *
	 * @since  1.0.0
	 * @return array Feature keys.
	 */
	public static function get_available_features() {
		$is_paid = self::is_paid_plan();

		$features = array(
			'basic_tickets',
			'basic_chat',
		);

		if ( $is_paid ) {
			$features = array_merge(
				$features,
				array(
					'unlimited_chat',
					'file_attachments',
					'multiple_agents',
					'realtime_notifications',
					'advanced_filters',
					'priority_support',
					'custom_branding',
				)
			);
		}

		return $features;
	}

	/**
	 * Get chat limit per day.
	 *
	 * @since  1.0.0
	 * @return int Number of chats allowed per day. -1 for unlimited.
	 */
	public static function get_chat_limit() {
		if ( self::is_paid_plan() ) {
			return -1; // Unlimited.
		}

		$plan = get_option( 'supportify_plan', array() );
		return isset( $plan['chat_limit_per_day'] ) ? intval( $plan['chat_limit_per_day'] ) : 5;
	}

	/**
	 * Check if user can create new chat.
	 *
	 * @since  1.0.0
	 * @return bool|WP_Error True if allowed, WP_Error with message if not.
	 */
	public static function can_create_chat() {
		$limit = self::get_chat_limit();

		// Unlimited for paid plan.
		if ( -1 === $limit ) {
			return true;
		}

		// Count chats created today.
		$user_identifier = Supportify_User_Mapper::get_current_user_identifier();
		$today_count     = self::get_today_chat_count( $user_identifier );

		if ( $today_count >= $limit ) {
			return new WP_Error(
				'chat_limit_reached',
				sprintf(
					/* translators: %d: Chat limit per day */
					__( 'You have reached your daily chat limit (%d chats). Please upgrade to continue.', 'supportify' ),
					$limit
				)
			);
		}

		return true;
	}

	/**
	 * Get number of chats created today by user.
	 *
	 * @since  1.0.0
	 * @param  array $user_identifier User identifier.
	 * @return int
	 */
	private static function get_today_chat_count( $user_identifier ) {
		// This would query Supabase to count chats.
		// For now, return 0. Will be implemented in AJAX handler.
		return 0;
	}

	/**
	 * Get upgrade prompt message.
	 *
	 * @since  1.0.0
	 * @param  string $feature Feature key.
	 * @return string HTML message.
	 */
	public static function get_upgrade_prompt( $feature ) {
		$messages = array(
			'file_attachments'       => __( 'File attachments are available in the paid plan.', 'supportify' ),
			'unlimited_chat'         => __( 'Unlimited chats are available in the paid plan.', 'supportify' ),
			'multiple_agents'        => __( 'Multiple agent support is available in the paid plan.', 'supportify' ),
			'realtime_notifications' => __( 'Realtime notifications are available in the paid plan.', 'supportify' ),
			'advanced_filters'       => __( 'Advanced ticket filters are available in the paid plan.', 'supportify' ),
		);

		$message = isset( $messages[ $feature ] ) ? $messages[ $feature ] : __( 'This feature is available in the paid plan.', 'supportify' );

		return sprintf(
			'<div class="supportify-upgrade-prompt"><p>%s <a href="%s">%s</a></p></div>',
			esc_html( $message ),
			esc_url( admin_url( 'admin.php?page=supportify-plan' ) ),
			esc_html__( 'Upgrade Now', 'supportify' )
		);
	}

	/**
	 * Get feature comparison table.
	 *
	 * @since  1.0.0
	 * @return array Feature comparison data.
	 */
	public static function get_feature_comparison() {
		return array(
			array(
				'feature' => __( 'Basic Ticket System', 'supportify' ),
				'free'    => true,
				'paid'    => true,
			),
			array(
				'feature' => __( 'Live Chat (Limited)', 'supportify' ),
				'free'    => '5/day',
				'paid'    => false,
			),
			array(
				'feature' => __( 'Unlimited Live Chat', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
			array(
				'feature' => __( 'File Attachments', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
			array(
				'feature' => __( 'Multiple Agents', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
			array(
				'feature' => __( 'Realtime Notifications', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
			array(
				'feature' => __( 'Advanced Ticket Filters', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
			array(
				'feature' => __( 'Priority Support', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
			array(
				'feature' => __( 'Custom Branding', 'supportify' ),
				'free'    => false,
				'paid'    => true,
			),
		);
	}
}
