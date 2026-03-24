<?php
/*
 * Class MailCatcherV6.
 * Copyright (C) 2020 Krishna Moniz
 * Copyright (C) 2020 WPForms
 * 
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along
 * with this program; if not, write to the Free Software Foundation, Inc.,
 * 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301 USA.
 */

namespace Kingmailer;

// Load PHPMailer class, so we can subclass it.
if ( ! class_exists( 'PHPMailer', false ) ) {
	require_once ABSPATH . WPINC . '/class-phpmailer.php';
}

if ( ! class_exists( 'MailCatcherInterface', false ) ) {
	require_once dirname(__FILE__) . '/MailCatcherInterface.php';
}

if ( ! class_exists( 'APIMailer', false ) ) {
	require_once dirname(__FILE__) . '/APIMailer.php';
}

/**
 * Class MailCatcher replaces the \PHPMailer\PHPMailer\PHPMailer introduced in WP 5.5 and
 * modifies the email sending logic. Thus, we can use other mailers API to do what we need, or stop emails completely.
 *
 * @since 0.1
 */
class MailCatcherV6 extends \PHPMailer\PHPMailer\PHPMailer implements MailCatcherInterface {

	/**
	 * Callback Action function name.
	 *
	 * The function that handles the result of the send email action.
	 * It is called out by send() for each email sent.
	 *
	 * @since 0.1
	 *
	 * @var string
	 */
	public $action_function = '\WPMailSMTP\Processor::send_callback';

	/**
	 * Modify the default send() behaviour.
	 * For those mailers, that relies on PHPMailer class - call it directly.
	 * For others - init the correct provider and process it.
	 *
	 * @since 0.1
	 *
	 * @throws \PHPMailer\PHPMailer\Exception When sending via PhpMailer fails for some reason.
	 *
	 * @return bool
	 */
	public function send() { // phpcs:ignore

		do_action( 'kingmailer_smtp_pre_send_before', $this );

		if ( ! $this->preSend() ) {
			return false;
		}

		do_action( 'kingmailer_smtp_send_before', $this );

		global $kingmailer;
		$provider = $kingmailer ? $kingmailer->get_provider() : null;
		$slug     = $kingmailer ? $kingmailer->get_provider_slug() : 'kingsmtp';

		$is_sent = false;
		$error   = '';

		try {
			if ( $slug === 'smtp' ) {
				// PHPMailer handles SMTP natively via phpmailer_init hook
				$is_sent = $this->postSend();
			} elseif ( $provider ) {
				// API-based provider (KingSMTP, Mailgun, SendGrid, etc.)
				$this->Mailer = 'mail'; // phpcs:ignore
				$is_sent = $provider->send( $this );
			}
		} catch ( \PHPMailer\PHPMailer\Exception $e ) {
			$this->mailHeader = ''; // phpcs:ignore
			$this->setError( $e->getMessage() );
			$error = $e->getMessage();
			if ( $this->exceptions ) throw $e;
		}

		// Skip log and alert for alert emails (loop prevention)
		if ( ! apply_filters( 'kingmailer_skip_log', false ) ) {
			kingmailer_log_email( $this, $is_sent, $error );
			if ( ! $is_sent ) {
				kingmailer_send_failure_alert( $this );
			}
		}

		do_action( 'kingmailer_smtp_send_after', $this, $is_sent );

		return $is_sent;
	}

	/**
	 * Get the PHPMailer line ending.
	 *
	 * @since 0.1
	 *
	 * @return string
	 */
	public function get_line_ending() {

		return static::$LE; // phpcs:ignore
	}

	/**
	 * Create a unique ID to use for multipart email boundaries.
	 *
	 * @since 0.1
	 *
	 * @return string
	 */
	public function generate_id() {

		return $this->generateId();
	}

}
