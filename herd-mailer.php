<?php
/**
 * Plugin Name: Herd Mailer
 * Description: Configure WordPress SMTP settings using a modern admin panel and REST API.
 * Version: 1.0.0
 * Author: Imtiaz Epu
 * Author URI: https://imtiazepu.com/
 * Text Domain: herd-mailer
 */

defined( 'ABSPATH' ) || exit;


define( 'HMLR_VERSION', '1.0.0' );
define( 'HMLR_FILE', __FILE__ );
define( 'HMLR_PATH', plugin_dir_path( HMLR_FILE ) );
define( 'HMLR_URL', plugin_dir_url( HMLR_FILE ) );
define( 'HMLR_BUILD', HMLR_URL . 'build/' );

// Load Composer autoload
if ( file_exists( __DIR__ . '/vendor/autoload.php' ) ) {
	require_once __DIR__ . '/vendor/autoload.php';
}

use HMLR\Admin\HMLR_Settings_Page;
use HMLR\Admin\HMLR_Rest_Controller;
use HMLR\Mailer\HMLR_Mailer_Configurator;

add_action( 'admin_menu', array( HMLR_Settings_Page::class, 'register_menu' ) );
add_action( 'admin_enqueue_scripts', array( HMLR_Settings_Page::class, 'enqueue_assets' ) );
add_action( 'rest_api_init', array( HMLR_Rest_Controller::class, 'register_routes' ) );

// ✅ Configure PHPMailer using your plugin's config loader
add_action( 'phpmailer_init', array( HMLR_Mailer_Configurator::class, 'configure' ) );
