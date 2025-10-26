<?php

namespace HMLR\Admin;

defined( 'ABSPATH' ) || exit;

class HMLR_Rest_Controller {

	/**
	 * Register REST routes for getting and saving settings.
	 */
	public static function register_routes(): void {
		register_rest_route(
			'herd-mailer/v1',
			'/settings',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'get_settings' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			'herd-mailer/v1',
			'/settings',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'save_settings' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
			)
		);

		register_rest_route(
			'herd-mailer/v1',
			'/test-email',
			array(
				'methods'             => 'POST',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => array( self::class, 'send_test_email' ),
			)
		);
	}

	/**
	 * Return saved SMTP settings from wp_options.
	 */
	public static function get_settings( \WP_REST_Request $request ): \WP_REST_Response {
		$settings = get_option( 'hmlr_smtp_settings', array() );
		return new \WP_REST_Response( $settings, 200 );
	}

	/**
	 * Save SMTP settings to wp_options.
	 */
	public static function save_settings( \WP_REST_Request $request ): \WP_REST_Response {
		$params = $request->get_json_params();

		// Sanitize and validate here if needed
		$allowed_keys = array(
			'host',
			'port',
			'username',
			'password',
			'auth',
			'tls',
		);

		$cleaned = array();
		foreach ( $allowed_keys as $key ) {
			$cleaned[ $key ] = isset( $params[ $key ] ) ? sanitize_text_field( $params[ $key ] ) : '';
		}

		update_option( 'hmlr_smtp_settings', $cleaned );

		return new \WP_REST_Response( array( 'success' => true ), 200 );
	}

	public static function send_test_email( \WP_REST_Request $request ): \WP_REST_Response {
		$to      = get_option( 'admin_email' );
		$subject = 'Herd Mailer Test Email';
		$message = 'This is a test email sent from the Herd Mailer plugin to confirm SMTP configuration.';

		$sent = wp_mail( $to, $subject, $message );

		if ( $sent ) {
			return new \WP_REST_Response( array( 'success' => true ), 200 );
		} else {
			return new \WP_REST_Response(
				array(
					'success' => false,
					'message' => 'Failed to send email. Please check your SMTP settings.',
				),
				500
			);
		}
	}
}
