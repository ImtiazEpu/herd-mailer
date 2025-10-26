<?php

namespace HMLR\Admin;

defined( 'ABSPATH' ) || exit;

class HMLR_Settings_Page {

	/**
	 * Initialize hooks for the admin page.
	 */
	/*public static function init(): void {
		add_action( 'admin_menu', array( self::class, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( self::class, 'enqueue_assets' ) );
	}*/

	/**
	 * Register the settings page under "Settings".
	 */
	public static function register_menu(): void {
		add_options_page(
			__( 'Herd Mailer Settings', 'herd-mailer' ),
			__( 'Herd Mailer', 'herd-mailer' ),
			'manage_options',
			'herd-mailer-settings',
			array( self::class, 'render_page' )
		);
	}

	/**
	 * Enqueue the React-built JS/CSS when our page is loaded.
	 */
	public static function enqueue_assets( string $hook ): void {
		if ( false === strpos( $hook, 'herd-mailer-settings' ) ) {
			return;
		}

		$base_url  = HMLR_BUILD . 'admin/';
		$base_path = HMLR_PATH . 'build/admin/';

		error_log( 'HMLR build URL: ' . $base_url );

		if ( file_exists( $base_path . 'index.css' ) ) {
			wp_enqueue_style(
				'hmlr-admin-style',
				$base_url . 'index.css',
				array(),
				filemtime( $base_path . 'index.css' )
			);
		}

		if ( file_exists( $base_path . 'index.js' ) ) {
			wp_enqueue_script(
				'hmlr-admin-script',
				$base_url . 'index.js',
				array( 'wp-i18n', 'wp-element' ),
				filemtime( $base_path . 'index.js' ),
				true
			);

			wp_localize_script(
				'hmlr-admin-script',
				'HMLR_Admin',
				array(
					'nonce'   => wp_create_nonce( 'wp_rest' ),
					'restUrl' => esc_url_raw( rest_url( 'herd-mailer/v1/' ) ),
				)
			);
		}
	}

	/**
	 * Render the React mount point.
	 */
	public static function render_page(): void {
		echo '<div class="wrap">';
		echo '<div id="hmlr-admin-root"></div></div>';
	}
}
