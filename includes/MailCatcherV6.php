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

// Load PHPMailer 6 (WordPress 5.5+), so we can subclass it.
if ( ! class_exists( '\PHPMailer\PHPMailer\PHPMailer', false ) ) {
	require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
	require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
	require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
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
		$provider            = $kingmailer ? $kingmailer->get_provider() : null;
		$slug                = $kingmailer ? $kingmailer->get_provider_slug() : 'kingsmtp';
		$is_retry            = ! empty( $GLOBALS['kingmailer_retry_log_id'] );

		$is_sent             = false;
		$error               = '';
		$provider_message_id = null;

		try {
			if ( $slug === 'smtp' ) {
				$is_sent = $this->postSend();
			} elseif ( $provider ) {
				$this->Mailer = 'mail'; // phpcs:ignore
				$is_sent = $provider->send( $this );
				if ( $is_sent && method_exists( $provider, 'get_last_message_id' ) ) {
					$provider_message_id = $provider->get_last_message_id();
				}
			}
		} catch ( \PHPMailer\PHPMailer\Exception $e ) {
			$this->mailHeader = ''; // phpcs:ignore
			$this->setError( $e->getMessage() );
			$error = $e->getMessage();
			if ( $this->exceptions ) throw $e;
		}

		// Skip log and alert for alert emails (loop prevention)
		if ( ! apply_filters( 'kingmailer_skip_log', false ) ) {
			$log_id = kingmailer_log_email( $this, $is_sent, $error, $provider_message_id );

			if ( ! $is_sent ) {
				if ( ! $is_retry && $log_id ) {
					// First failure: schedule retry after 1 minute, don't alert yet
					wp_schedule_single_event( time() + 60, 'kingmailer_retry_email', array( $log_id ) );
				} elseif ( ! $is_retry ) {
					// Log disabled, no retry possible — alert immediately
					kingmailer_send_failure_alert( $this, $error );
				}
				// If $is_retry: the cron handler decides whether to retry again or alert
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
