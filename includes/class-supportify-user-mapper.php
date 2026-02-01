<?php
/**
 * User Mapper between WordPress and Supabase.
 *
 * Maps WordPress user IDs to Supabase UUIDs and handles guest sessions.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */

/**
 * User mapper class.
 *
 * @since 1.0.0
 */
class Supportify_User_Mapper {

	/**
	 * Get current user identifier.
	 *
	 * Returns WordPress user ID if logged in, or guest session ID if not.
	 *
	 * @since  1.0.0
	 * @return array Array with 'type' (user|guest) and 'id'.
	 */
	public static function get_current_user_identifier() {
		if ( is_user_logged_in() ) {
			return array(
				'type' => 'user',
				'id'   => get_current_user_id(),
			);
		}

		// Generate or retrieve guest session ID.
		$session_id = self::get_guest_session_id();

		return array(
			'type' => 'guest',
			'id'   => $session_id,
		);
	}

	/**
	 * Get or create guest session ID.
	 *
	 * Stores session ID in cookie for guest users.
	 *
	 * @since  1.0.0
	 * @return string Session ID.
	 */
	public static function get_guest_session_id() {
		$cookie_name = 'supportify_guest_session';

		// Check if session ID exists in cookie.
		if ( isset( $_COOKIE[ $cookie_name ] ) && ! empty( $_COOKIE[ $cookie_name ] ) ) {
			return sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) );
		}

		// Generate new session ID.
		$session_id = 'guest_' . wp_generate_password( 32, false );

		// Set cookie (30 days expiration).
		setcookie(
			$cookie_name,
			$session_id,
			time() + ( 30 * DAY_IN_SECONDS ),
			COOKIEPATH,
			COOKIE_DOMAIN,
			is_ssl(),
			true // HttpOnly
		);

		return $session_id;
	}

	/**
	 * Get user display name.
	 *
	 * Returns WordPress user display name or 'Guest' for guest users.
	 *
	 * @since  1.0.0
	 * @param  array $user_identifier User identifier from get_current_user_identifier().
	 * @return string Display name.
	 */
	public static function get_user_display_name( $user_identifier ) {
		if ( 'user' === $user_identifier['type'] ) {
			$user = get_userdata( $user_identifier['id'] );
			return $user ? $user->display_name : __( 'Unknown User', 'supportify' );
		}

		return __( 'Guest', 'supportify' );
	}

	/**
	 * Get user email.
	 *
	 * Returns WordPress user email or empty string for guests.
	 *
	 * @since  1.0.0
	 * @param  array $user_identifier User identifier from get_current_user_identifier().
	 * @return string Email address.
	 */
	public static function get_user_email( $user_identifier ) {
		if ( 'user' === $user_identifier['type'] ) {
			$user = get_userdata( $user_identifier['id'] );
			return $user ? $user->user_email : '';
		}

		return '';
	}

	/**
	 * Get WordPress site URL for multi-site filtering.
	 *
	 * @since  1.0.0
	 * @return string Site URL.
	 */
	public static function get_site_identifier() {
		return get_site_url();
	}

	/**
	 * Map WordPress user ID to Supabase data format.
	 *
	 * @since  1.0.0
	 * @param  array $user_identifier User identifier from get_current_user_identifier().
	 * @return array Data ready for Supabase insertion.
	 */
	public static function get_supabase_user_data( $user_identifier ) {
		return array(
			'wp_user_id'   => 'user' === $user_identifier['type'] ? $user_identifier['id'] : null,
			'session_id'   => 'guest' === $user_identifier['type'] ? $user_identifier['id'] : null,
			'wp_site_url'  => self::get_site_identifier(),
			'display_name' => self::get_user_display_name( $user_identifier ),
			'email'        => self::get_user_email( $user_identifier ),
		);
	}
}
