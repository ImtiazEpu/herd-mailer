<?php


namespace HerdMailer\Mailer;

use PHPMailer\PHPMailer\PHPMailer;

class MailerConfigurator {
	public static function configure( PHPMailer $phpmailer ): void {
		$phpmailer->isSMTP();
		$phpmailer->Host     = '127.0.0.1'; //phpcs:ignore
		$phpmailer->SMTPAuth = true;//phpcs:ignore
		$phpmailer->Port     = 2525;//phpcs:ignore
		$phpmailer->Username = 'WordPress';//phpcs:ignore
		$phpmailer->Password = '';//phpcs:ignore
	}
}
