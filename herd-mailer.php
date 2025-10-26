<?php
/**
 * Plugin Name: Herd Mailer
 * Description: Configure WordPress SMTP settings using a modern admin panel and REST API.
 * Version: 1.0.0
 * Author: Imtiaz Epu
 * Author URI: https://imtiazepu.com/
 * Text Domain: herd-mailer
 */

defined('ABSPATH') || exit;

// Load Composer autoload
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

use HMLR\Admin\HMLR_Settings_Page;
use HMLR\Admin\HMLR_Rest_Controller;

// Load admin UI
add_action('admin_init', [HMLR_Settings_Page::class, 'init']);

// Register REST routes
add_action('rest_api_init', [HMLR_Rest_Controller::class, 'register_routes']);