<?php

	/**
	 * Plugin Name:  King SMTP - Email Log & Delivery
	 * Plugin URI:   https://wordpress.org/plugins/kingmailer-smtp/
	 * Description:  Send WordPress emails via any SMTP provider. Includes email logging, delivery failure alerts, blacklist monitoring, and detailed per-email diagnostics. Bitcoin SMTP.
	 * Version:      0.5.0
	 * Requires at least: 3.3
	 * Author:       Kingmailer
	 * Author URI:   https://kingsmtp.com
	 * License:      GPLv2 or later
	 * Text Domain:  kingmailer-smtp
	 * Domain Path:  /languages/
	 */

	/*
	 * wordpress-smtp - Sending mail from Wordpress using Kingmailer
	 * Copyright (C) 2020 Krishna Moniz
	 * Copyright (C) 2016 Mailgun, et al.
	 * Copyright (C) 2007 WPForms
	 * 
	 * This is a test version of the software. The plugin includes code that is 
	 * commented out, because some parts need additional testing and will be roled out in future versions.
	 *
	 * This program is free software; you can redistribute it and/or modify
	 * it under the terms of the GNU General Public License as published by
	 * the Free Software Foundation; either version 2 of the License, or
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

	/**
	 * Entrypoint for the Kingmailer plugin. Sets up the mailing "strategy" -
	 * either API or SMTP.
	 *
	 * Registers handlers for later actions and sets up config variables with
	 * Wordpress.
	 */
	class Kingmailer
	{
		public $options;
		public $plugin_file;
		public $plugin_basename;
		public $api_endpoint;

		/**
		 * Setup shared functionality for Admin and Front End.
		 *
		 * @since    0.1
		 */
		public function __construct()
		{
			$this->options = get_option('kingmailer-smtp');
			$this->plugin_file = __FILE__;
			$this->plugin_basename = plugin_basename($this->plugin_file);

			// Redefine PHPMailer.
			add_action( 'plugins_loaded', [ $this, 'replace_phpmailer' ] );
			add_action( 'phpmailer_init', [ $this, 'phpmailer_init' ]  );
		}

		/**
		 * Get the active provider slug.
		 * Falls back to 'kingsmtp' if use_api=1, 'smtp' if use_api=0 (backwards compat).
		 */
		public function get_provider_slug() {
			$options  = get_option('kingmailer-smtp', array());
			$provider = isset($options['provider']) ? $options['provider'] : '';

			if ( $provider ) return $provider;

			// Backwards compatibility with old use_api setting
			return ( isset($options['use_api']) && $options['use_api'] === '0' ) ? 'smtp' : 'kingsmtp';
		}

		/**
		 * Load and return the active provider instance.
		 */
		public function get_provider() {
			$slug = $this->get_provider_slug();
			$map  = array(
				'kingsmtp' => 'KingSMTP',
				'smtp'     => 'SMTP',
				'mailgun'  => 'Mailgun',
				'sendgrid' => 'SendGrid',
				'brevo'    => 'Brevo',
			);

			if ( ! isset($map[$slug]) ) $slug = 'kingsmtp';

			$class_file = dirname(__FILE__) . '/includes/providers/' . $map[$slug] . '.php';
			if ( file_exists($class_file) ) {
				require_once $class_file;
			}

			$class = '\\Kingmailer\\Providers\\' . $map[$slug];
			return class_exists($class) ? new $class() : null;
		}

		/**
		 * Init the \PHPMailer replacement.
		 *
		 * @since 1.0.0
		 *
		 * @return MailCatcherInterface
		 */
		public function replace_phpmailer() {

			global $phpmailer;

			return $this->replace_w_fake_phpmailer( $phpmailer );
		}

		/**
		 * Overwrite default PhpMailer with our MailCatcher.
		 *
		 * @since 1.0.0
		 * @since 1.5.0 Throw external PhpMailer exceptions, inherits default WP behavior.
		 *
		 * @param null $obj PhpMailer object to override with own implementation.
		 *
		 * @return MailCatcherInterface
		 */
		protected function replace_w_fake_phpmailer( &$obj = null ) {

			$obj = $this->generate_mail_catcher( true );

			return $obj;
		}

		/**
		 * Generate the correct MailCatcher object based on the PHPMailer version used in WP.
		 *
		 * Also conditionally require the needed class files.
		 *
		 * @see   https://make.wordpress.org/core/2020/07/01/external-library-updates-in-wordpress-5-5-call-for-testing/
		 *
		 * @since 2.2.0
		 *
		 * @param bool $exceptions True if external exceptions should be thrown.
		 *
		 * @return MailCatcherInterface
		 */
		public function generate_mail_catcher( $exceptions = null ) {

			$mail_catcher = null;
			if ( version_compare( get_bloginfo( 'version' ), '5.5-alpha', '<' ) ) {
				if ( ! class_exists( '\PHPMailer', false ) ) {
					require_once ABSPATH . WPINC . '/class-phpmailer.php';
				}

				if ( ! class_exists( '\Kingmailer\MailCatcher', false ) ) {
					require_once dirname(__FILE__) . '/includes/MailCatcher.php';
				}

				$mail_catcher = new  \Kingmailer\MailCatcher( $exceptions );
			} else {
				if ( ! class_exists( '\PHPMailer\PHPMailer\PHPMailer', false ) ) {
					require_once ABSPATH . WPINC . '/PHPMailer/PHPMailer.php';
				}

				if ( ! class_exists( '\PHPMailer\PHPMailer\Exception', false ) ) {
					require_once ABSPATH . WPINC . '/PHPMailer/Exception.php';
				}

				if ( ! class_exists( '\PHPMailer\PHPMailer\SMTP', false ) ) {
					require_once ABSPATH . WPINC . '/PHPMailer/SMTP.php';
				}

				if ( ! class_exists( '\Kingmailer\MailCatcherV6', false ) ) {
					require_once dirname(__FILE__) . '/includes/MailCatcherV6.php';
				}

				$mail_catcher = new \Kingmailer\MailCatcherV6( $exceptions );
			}

			return $mail_catcher;
		}
				
		/**
		 * Get specific option from the options table.
		 *
		 * @param    string $option  Name of option to be used as array key for retrieving the specific value
		 * @param    array  $options Array to iterate over for specific values
		 * @param    bool   $default False if no options are set
		 *
		 * @return    mixed
		 *
		 * @since    0.1
		 */
		public function get_option($option, $options = null, $default = false)
		{
			if (is_null($options)):
				$options = &$this->options;
			endif;
			if (isset($options[ $option ])):
				return $options[ $option ];
			else:
				return $default;
			endif;
		}

		/**
		 * Hook into phpmailer to override SMTP based configurations
		 * to use the Kingmailer SMTP server.
		 *
		 * @param    object $phpmailer The PHPMailer object to modify by reference
		 *
		 * @return    void
		 *
		 * @since    0.1
		 */
		public function phpmailer_init($phpmailer)
		{
			$options = get_option('kingmailer-smtp');

			$from = isset($options['from-address']) ? $options['from-address'] : '';
			$fromName = isset($options['from-name']) ? $options['from-name'] : '';

			// Set the sender name and e-mail
			if(!empty($from) && !empty($options['override-from']) && (bool) $options['override-from']){
				$phpmailer->SetFrom($from, $fromName);
			}

			// Configure PHPMailer for SMTP provider
			if ( $this->get_provider_slug() === 'smtp' ) {
				$host       = isset($options['smtp_host']) ? $options['smtp_host'] : '';
				$port       = isset($options['smtp_port']) ? $options['smtp_port'] : '587';
				$username   = (defined('KINGMAILER_USERNAME') && KINGMAILER_USERNAME) ? KINGMAILER_USERNAME : (isset($options['username']) ? $options['username'] : '');
				$password   = (defined('KINGMAILER_PASSWORD') && KINGMAILER_PASSWORD) ? KINGMAILER_PASSWORD : (isset($options['password']) ? $options['password'] : '');
				$encryption = isset($options['smtp_encryption']) ? $options['smtp_encryption'] : 'tls';

				$phpmailer->isSMTP();
				$phpmailer->Host       = $host;
				$phpmailer->Port       = (int) $port;
				$phpmailer->Username   = $username;
				$phpmailer->Password   = $password;
				$phpmailer->SMTPAuth   = !empty($username);
				$phpmailer->SMTPSecure = ( $encryption === 'ssl' ) ? 'ssl' : ( ( $encryption === 'none' ) ? '' : 'tls' );
			}
		}

		/**
		 * Deactivate this plugin and die.
		 * Deactivate the plugin when files critical to it's operation cannot be loaded
		 *
		 * @param    $file    Files critical to plugin functionality
		 *
		 * @return    void
		 *
		 * @since    0.1
		 */
		public function deactivate_and_die($file)
		{
			load_plugin_textdomain('kingmailer-smtp', false, 'kingmailer/languages');
			$message = sprintf(__('Kingmailer has been automatically deactivated because the file <strong>%s</strong> is missing. Please reinstall the plugin and reactivate.'),
				$file);
			if (!function_exists('deactivate_plugins')):
				include ABSPATH . 'wp-admin/includes/plugin.php';
			endif;
			deactivate_plugins(__FILE__);
			wp_die($message);
		}

		/**
		 * Make a Kingmailer api call.
		 *
		 * @param    string $uri    The endpoint for the Kingmailer API
		 * @param    array  $params Array of parameters passed to the API
		 * @param    string $method The form request type
		 *
		 * @return    array
		 *
		 * @since    0.1
		 */
		public function api_call($uri, $params = array(), $method = 'POST')
		{

			$options = get_option('kingmailer-smtp');
			$api_key = (defined('KINGMAILER_APIKEY') && KINGMAILER_APIKEY) ? KINGMAILER_APIKEY : $options[ 'api_key' ];
			$domain = (defined('KINGMAILER_DOMAIN') && KINGMAILER_DOMAIN) ? KINGMAILER_DOMAIN : $options[ 'domain' ];

			$this->api_endpoint = 'https://kingmailer.org/api/v1/send/message';

			$time = time();
			$url = $this->api_endpoint . $uri;
			$headers = array(
				'X-Server-API-Key' => $api_key
			);

			switch ($method) {
				case 'GET':
					$params[ 'sess' ] = '';
					$querystring = http_build_query($params);
					$url = $url . '?' . $querystring;
					$params = '';
					break;
				case 'POST':
				case 'PUT':
				case 'DELETE':
					$params[ 'sess' ] = '';
					$params[ 'time' ] = $time;
					$params[ 'hash' ] = sha1(date('U'));
					break;
			}

			// make the request
			$args = array(
				'method' => $method,
				'body' => $params,
				'headers' => $headers,
				'sslverify' => true,
			);

			// make the remote request
			$result = wp_remote_request($url, $args);
			if (!is_wp_error($result)) {
				return $result[ 'body' ];
			} 



			return $result->get_error_message();
		}

	}


if ( ! defined( 'KINGMAILERCO_SMTP_PLUGIN_VER' ) ) {
	define( 'KINGMAILERCO_SMTP_PLUGIN_VER', '0.5.0' );
}

// Explicitly global: WP-CLI loads plugins inside a function, so a plain assignment would stay local.
global $kingmailer;
$kingmailer = new Kingmailer();


if (is_admin()){
	if (@include dirname(__FILE__) . '/includes/admin.php'){
		$kingmailerAdmin = new KingmailerAdmin();
	} else {
		Kingmailer::deactivate_and_die(dirname(__FILE__) . '/includes/admin.php');
	}
}


/**
 * Log an email to the database.
 * Returns the log entry ID (insert or update).
 */
function kingmailer_log_email( $mailer, $is_sent, $error = '', $provider_message_id = null ) {
	$options = get_option('kingmailer-smtp');
	if ( empty($options['log-enabled']) || $options['log-enabled'] !== '1' ) return null;

	global $wpdb;
	$table = $wpdb->prefix . 'kingmailer_log';

	$delivery_status = null;
	if ( $is_sent && $provider_message_id ) {
		$delivery_status = 'pending';
	}

	// If this is a retry, UPDATE the existing log entry instead of inserting
	$retry_log_id = ! empty( $GLOBALS['kingmailer_retry_log_id'] ) ? intval( $GLOBALS['kingmailer_retry_log_id'] ) : 0;
	if ( $retry_log_id ) {
		$wpdb->update( $table, array(
			'status'              => $is_sent ? 'sent' : 'retrying',
			'error'               => $error,
			'provider_message_id' => $provider_message_id,
			'delivery_status'     => $delivery_status,
		), array( 'id' => $retry_log_id ), array( '%s', '%s', '%s', '%s' ), array( '%d' ) );
		return $retry_log_id;
	}

	$to_addresses = array();
	foreach ( $mailer->getToAddresses() as $addr ) {
		$to_addresses[] = isset($addr[1]) && $addr[1] ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
	}
	$from_email = $mailer->FromName ? $mailer->FromName . ' <' . $mailer->From . '>' : $mailer->From;

	$wpdb->insert( $table, array(
		'sent_at'             => current_time('mysql'),
		'from_email'          => $from_email,
		'to_email'            => implode(', ', $to_addresses),
		'subject'             => $mailer->Subject,
		'message'             => $mailer->Body,
		'status'              => $is_sent ? 'sent' : 'retrying',
		'error'               => $error,
		'provider_message_id' => $provider_message_id,
		'delivery_status'     => $delivery_status,
		'retry_count'         => 0,
	), array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d' ) );

	return $wpdb->insert_id;
}

/**
 * Async retry handler — called by WP cron.
 * Retry schedule: attempt 1 after 1 min, attempt 2 after 5 min. Alert on final failure.
 */
function kingmailer_do_retry_email( $log_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'kingmailer_log';

	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", intval($log_id) ) );
	if ( ! $row || $row->status === 'sent' ) return;

	$retry_count = intval( $row->retry_count ) + 1;
	$wpdb->update( $table, array( 'retry_count' => $retry_count ), array( 'id' => $log_id ), array( '%d' ), array( '%d' ) );

	// Attempt resend — set global so kingmailer_log_email updates instead of inserts
	$GLOBALS['kingmailer_retry_log_id'] = $log_id;
	$result = wp_mail( $row->to_email, $row->subject, $row->message );
	unset( $GLOBALS['kingmailer_retry_log_id'] );

	if ( $result ) return; // Log entry already updated to 'sent' by kingmailer_log_email

	// Still failing — schedule next retry or give up
	if ( $retry_count < 2 ) {
		$delay = ( $retry_count === 1 ) ? 300 : 300; // 5 minutes
		wp_schedule_single_event( time() + $delay, 'kingmailer_retry_email', array( $log_id ) );
	} else {
		// Final failure — update status and send alert
		$wpdb->update( $table, array( 'status' => 'failed' ), array( 'id' => $log_id ), array( '%s' ), array( '%d' ) );
		// Send alert using stored log data
		$options     = get_option('kingmailer-smtp');
		$alert_email = ! empty($options['alert-email']) ? $options['alert-email'] : get_option('admin_email');
		if ( $alert_email && ! empty($options['alert-enabled']) && $options['alert-enabled'] === '1' ) {
			$subject = '[' . get_bloginfo('name') . '] Email delivery failed';
			$body  = "King SMTP alert: an email failed to deliver after 3 attempts.\n\n";
			$body .= "To: " . $row->to_email . "\n";
			$body .= "Subject: " . $row->subject . "\n";
			$body .= "Time: " . $row->sent_at . "\n";
			if ( ! empty($row->error) ) {
				$body .= "Error: " . $row->error . "\n";
			}
			$body .= "\nCheck your Email Log: " . admin_url('options-general.php?page=kingmailer-smtp&tab=email-log');
			add_filter('kingmailer_skip_log', '__return_true');
			wp_mail( $alert_email, $subject, $body );
			remove_filter('kingmailer_skip_log', '__return_true');
		}
	}
}
add_action( 'kingmailer_retry_email', 'kingmailer_do_retry_email' );

/**
 * Webhook endpoint — receives delivery status events from Postal/KingSMTP.
 * Configure your Postal server to POST to: [site]/wp-json/kingmailer-smtp/v1/webhook
 */
add_action( 'rest_api_init', function() {
	register_rest_route( 'kingmailer-smtp/v1', '/webhook', array(
		'methods'             => 'POST',
		'callback'            => 'kingmailer_handle_webhook',
		'permission_callback' => '__return_true',
	));
});

function kingmailer_handle_webhook( $request ) {
	global $wpdb;
	$table   = $wpdb->prefix . 'kingmailer_log';
	$payload = $request->get_json_params();
	if ( empty($payload) ) return new WP_REST_Response( array('status' => 'ignored'), 200 );

	$event      = isset($payload['event']) ? $payload['event'] : '';
	$message_id = isset($payload['payload']['message']['id']) ? intval($payload['payload']['message']['id']) : 0;
	if ( !$message_id ) return new WP_REST_Response( array('status' => 'ignored'), 200 );

	$event_map = array(
		'MessageDelivered' => 'delivered',
		'MessageBounced'   => 'bounced',
		'MessageHeld'      => 'failed',
		'MessageDelayed'   => 'pending',
	);

	if ( !isset($event_map[$event]) ) return new WP_REST_Response( array('status' => 'ignored'), 200 );

	$wpdb->update(
		$table,
		array( 'delivery_status' => $event_map[$event] ),
		array( 'provider_message_id' => $message_id ),
		array( '%s' ),
		array( '%d' )
	);

	return new WP_REST_Response( array('status' => 'ok'), 200 );
}

/**
 * Daily maintenance: auto-resolve pending deliveries + clean up old log entries.
 */
function kingmailer_daily_maintenance() {
	global $wpdb;
	$table   = $wpdb->prefix . 'kingmailer_log';
	$options = get_option('kingmailer-smtp');

	// Auto-resolve pending deliveries older than 24h (fallback when no webhook configured)
	$wpdb->query(
		"UPDATE $table SET delivery_status = 'delivered'
		 WHERE delivery_status = 'pending'
		 AND sent_at < DATE_SUB(NOW(), INTERVAL 24 HOUR)"
	);

	// Delete old log entries based on retention setting
	$retention = isset($options['log-retention']) ? intval($options['log-retention']) : 30;
	if ( $retention > 0 ) {
		$wpdb->query( $wpdb->prepare(
			"DELETE FROM $table WHERE sent_at < DATE_SUB(NOW(), INTERVAL %d DAY)",
			$retention
		));
	}
}
add_action( 'kingmailer_daily_maintenance', 'kingmailer_daily_maintenance' );

if ( !wp_next_scheduled('kingmailer_daily_maintenance') ) {
	wp_schedule_event( time(), 'daily', 'kingmailer_daily_maintenance' );
}

/**
 * Send a failure alert email.
 */
function kingmailer_send_failure_alert( $mailer, $error = '' ) {
	$options = get_option('kingmailer-smtp');
	if ( empty($options['alert-enabled']) || $options['alert-enabled'] !== '1' ) return;

	$alert_email = !empty($options['alert-email']) ? $options['alert-email'] : get_option('admin_email');
	if ( empty($alert_email) ) return;

	$to_addresses = array();
	foreach ( $mailer->getToAddresses() as $addr ) {
		$to_addresses[] = $addr[0];
	}

	// Fallback to PHPMailer's ErrorInfo if no error string passed
	if ( empty($error) && !empty($mailer->ErrorInfo) ) {
		$error = $mailer->ErrorInfo;
	}

	$subject = '[' . get_bloginfo('name') . '] Email delivery failed';
	$body  = "King SMTP alert: an email failed to deliver.\n\n";
	$body .= "To: " . implode(', ', $to_addresses) . "\n";
	$body .= "Subject: " . $mailer->Subject . "\n";
	$body .= "Time: " . current_time('mysql') . "\n";
	if ( !empty($error) ) {
		$body .= "Error: " . $error . "\n";
	}
	$body .= "\nCheck your Email Log: " . admin_url('options-general.php?page=kingmailer-smtp&tab=email-log');

	// Use wp_mail directly (bypasses our plugin to avoid loops)
	add_filter('kingmailer_skip_log', '__return_true');
	wp_mail( $alert_email, $subject, $body );
	remove_filter('kingmailer_skip_log', '__return_true');
}

/**
 * Temporary function for error checking
 */
function km_error_log($string, $source = "Unknown source")
{
	$object_output = "";

	if(is_object($string) || is_array($string)) {
		foreach($string as $key => $value) {
			$object_output .= "[" . $key . "] => " . $value . " | ";
		}
		error_log( "\n" . $source . ": " . $object_output , 3, "/var/www/html/wp-content/plugins/kingmailer-smtp/php_errors.log");
	} else {
		error_log( "\n" . $source . ": " . $string, 3, "/var/www/html/wp-content/plugins/kingmailer-smtp/php_errors.log");
	}

}

