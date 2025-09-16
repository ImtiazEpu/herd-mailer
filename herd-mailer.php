<?php

/**
 * Plugin Name: Herd Mailer
 * Description: A plugin to configure PHPMailer for sending emails via Herd's SMTP service.
 * Version: 1.0.0
 * Author: Imtiaz Epu
 */

require_once __DIR__ . '/vendor/autoload.php';

use HerdMailer\Mailer\MailerConfigurator;

add_action( 'phpmailer_init', array( MailerConfigurator::class, 'configure' ) );
