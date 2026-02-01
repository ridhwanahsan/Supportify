<?php
/**
 * Supabase API Integration Class.
 *
 * Handles all communication with Supabase REST API.
 *
 * @package    Supportify
 * @subpackage Supportify/includes
 * @since      1.0.0
 */

/**
 * Supabase API wrapper class.
 *
 * @since 1.0.0
 */
class Supportify_Supabase_API {

	/**
	 * Supabase project URL.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string
	 */
	private $supabase_url;

	/**
	 * Supabase anon API key.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    string
	 */
	private $api_key;

	/**
	 * Whether the connection is validated.
	 *
	 * @since  1.0.0
	 * @access private
	 * @var    bool
	 */
	private $is_connected;

	/**
	 * Constructor.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$settings = get_option( 'supportify_settings', array() );
		
		$this->supabase_url  = isset( $settings['supabase_url'] ) ? $settings['supabase_url'] : '';
		$this->api_key       = isset( $settings['supabase_api_key'] ) ? $settings['supabase_api_key'] : '';
		$this->is_connected  = isset( $settings['connection_valid'] ) ? $settings['connection_valid'] : false;
	}

	/**
	 * Validate Supabase connection.
	 *
	 * @since  1.0.0
	 * @return array Response with 'success' boolean and 'message' string.
	 */
	public function validate_connection() {
		if ( empty( $this->supabase_url ) || empty( $this->api_key ) ) {
			return array(
				'success' => false,
				'message' => __( 'Supabase URL and API Key are required.', 'supportify' ),
			);
		}

		// Try to query a table to validate connection.
		$response = $this->select( 'tickets', array( 'limit' => 1 ) );

		if ( is_wp_error( $response ) ) {
			return array(
				'success' => false,
				'message' => sprintf(
					/* translators: %s: Error message */
					__( 'Connection failed: %s', 'supportify' ),
					$response->get_error_message()
				),
			);
		}

		return array(
			'success' => true,
			'message' => __( 'Successfully connected to Supabase!', 'supportify' ),
		);
	}

	/**
	 * SELECT query to Supabase.
	 *
	 * @since 1.0.0
	 * @param string $table   Table name.
	 * @param array  $args    Query arguments (select, eq, limit, order, etc.).
	 * @return array|WP_Error Response data or WP_Error on failure.
	 */
	public function select( $table, $args = array() ) {
		if ( ! $this->is_ready() ) {
			return new WP_Error( 'not_configured', __( 'Supabase is not configured.', 'supportify' ) );
		}

		$defaults = array(
			'select' => '*',
			'limit'  => 100,
		);
		$args = wp_parse_args( $args, $defaults );

		$url = trailingslashit( $this->supabase_url ) . 'rest/v1/' . $table;

		// Build query string.
		$query_params = array();
		
		if ( isset( $args['select'] ) ) {
			$query_params['select'] = $args['select'];
		}
		
		if ( isset( $args['eq'] ) ) {
			foreach ( $args['eq'] as $column => $value ) {
				$query_params[ $column ] = 'eq.' . $value;
			}
		}

		if ( isset( $args['limit'] ) ) {
			$query_params['limit'] = $args['limit'];
		}

		if ( isset( $args['order'] ) ) {
			$query_params['order'] = $args['order'];
		}

		if ( isset( $args['offset'] ) ) {
			$query_params['offset'] = $args['offset'];
		}

		$url = add_query_arg( $query_params, $url );

		$response = wp_remote_get(
			$url,
			array(
				'headers' => $this->get_headers(),
				'timeout' => 15,
			)
		);

		return $this->parse_response( $response );
	}

	/**
	 * INSERT into Supabase table.
	 *
	 * @since 1.0.0
	 * @param string $table Table name.
	 * @param array  $data  Data to insert.
	 * @return array|WP_Error Response data or WP_Error on failure.
	 */
	public function insert( $table, $data ) {
		if ( ! $this->is_ready() ) {
			return new WP_Error( 'not_configured', __( 'Supabase is not configured.', 'supportify' ) );
		}

		$url = trailingslashit( $this->supabase_url ) . 'rest/v1/' . $table;

		$response = wp_remote_post(
			$url,
			array(
				'headers' => array_merge(
					$this->get_headers(),
					array( 'Prefer' => 'return=representation' )
				),
				'body'    => wp_json_encode( $data ),
				'timeout' => 15,
			)
		);

		return $this->parse_response( $response );
	}

	/**
	 * UPDATE Supabase table.
	 *
	 * @since 1.0.0
	 * @param string $table Table name.
	 * @param array  $data  Data to update.
	 * @param array  $where Conditions (e.g., array('id' => 'eq.123')).
	 * @return array|WP_Error Response data or WP_Error on failure.
	 */
	public function update( $table, $data, $where ) {
		if ( ! $this->is_ready() ) {
			return new WP_Error( 'not_configured', __( 'Supabase is not configured.', 'supportify' ) );
		}

		$url = trailingslashit( $this->supabase_url ) . 'rest/v1/' . $table;

		// Add WHERE conditions to URL.
		foreach ( $where as $column => $value ) {
			$url = add_query_arg( $column, $value, $url );
		}

		$response = wp_remote_request(
			$url,
			array(
				'method'  => 'PATCH',
				'headers' => array_merge(
					$this->get_headers(),
					array( 'Prefer' => 'return=representation' )
				),
				'body'    => wp_json_encode( $data ),
				'timeout' => 15,
			)
		);

		return $this->parse_response( $response );
	}

	/**
	 * DELETE from Supabase table.
	 *
	 * @since 1.0.0
	 * @param string $table Table name.
	 * @param array  $where Conditions (e.g., array('id' => 'eq.123')).
	 * @return array|WP_Error Response data or WP_Error on failure.
	 */
	public function delete( $table, $where ) {
		if ( ! $this->is_ready() ) {
			return new WP_Error( 'not_configured', __( 'Supabase is not configured.', 'supportify' ) );
		}

		$url = trailingslashit( $this->supabase_url ) . 'rest/v1/' . $table;

		// Add WHERE conditions to URL.
		foreach ( $where as $column => $value ) {
			$url = add_query_arg( $column, $value, $url );
		}

		$response = wp_remote_request(
			$url,
			array(
				'method'  => 'DELETE',
				'headers' => $this->get_headers(),
				'timeout' => 15,
			)
		);

		return $this->parse_response( $response );
	}

	/**
	 * Get Supabase connection config for JavaScript client.
	 *
	 * @since  1.0.0
	 * @return array Configuration array for frontend.
	 */
	public function get_client_config() {
		return array(
			'url'    => $this->supabase_url,
			'apiKey' => $this->api_key,
		);
	}

	/**
	 * Check if Supabase is configured and ready.
	 *
	 * @since  1.0.0
	 * @return bool
	 */
	public function is_ready() {
		return ! empty( $this->supabase_url ) && ! empty( $this->api_key );
	}

	/**
	 * Get HTTP headers for Supabase requests.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return array
	 */
	private function get_headers() {
		return array(
			'apikey'       => $this->api_key,
			'Authorization' => 'Bearer ' . $this->api_key,
			'Content-Type'  => 'application/json',
		);
	}

	/**
	 * Parse Supabase API response.
	 *
	 * @since  1.0.0
	 * @access private
	 * @param  array|WP_Error $response WordPress HTTP API response.
	 * @return array|WP_Error Parsed data or WP_Error.
	 */
	private function parse_response( $response ) {
		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = wp_remote_retrieve_response_code( $response );
		$body = wp_remote_retrieve_body( $response );

		// Check for HTTP errors.
		if ( $code < 200 || $code >= 300 ) {
			$error_message = __( 'Unknown error occurred.', 'supportify' );
			
			$decoded = json_decode( $body, true );
			if ( isset( $decoded['message'] ) ) {
				$error_message = $decoded['message'];
			} elseif ( isset( $decoded['error'] ) ) {
				$error_message = $decoded['error'];
			}

			return new WP_Error(
				'supabase_error',
				sprintf(
					/* translators: %1$d: HTTP status code, %2$s: Error message */
					__( 'Supabase API error (%1$d): %2$s', 'supportify' ),
					$code,
					$error_message
				)
			);
		}

		// Parse JSON response.
		$data = json_decode( $body, true );
		
		if ( null === $data ) {
			return new WP_Error( 'json_decode_error', __( 'Failed to decode JSON response.', 'supportify' ) );
		}

		return $data;
	}
}
