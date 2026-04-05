<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';
require_once dirname(__FILE__) . '/../APIMailer.php';

class KingSMTP extends ProviderAbstract {

	public function get_slug() { return 'kingsmtp'; }
	public function get_name() { return 'KingSMTP'; }

	public function render_settings() {
		$domain   = esc_attr( $this->get_option('domain') );
		$api_host = esc_attr( $this->get_option('api_host', 'kingmailer.org') );
		$api_key  = esc_attr( $this->get_option('api_key') );
		?>
		<div class="km-provider-settings" id="km-settings-kingsmtp">
			<table class="form-table">
				<tr>
					<th scope="row">Domain</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[domain]" value="<?php echo $domain; ?>" placeholder="example.com" />
						<p class="description">The domain you verified in your <a href="https://kingsmtp.com" target="_blank">KingSMTP account</a>.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">API Host</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[api_host]" value="<?php echo $api_host; ?>" placeholder="kingmailer.org" />
						<p class="description">Default: <code>kingmailer.org</code>. Only change if you use a self-hosted Postal installation.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">API Key</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[api_key]" value="<?php echo $api_key; ?>" placeholder="ur7keAGRjYB3W5NfKQEm563Z" />
						<p class="description">Found in the Credentials section of your KingSMTP account.</p>
					</td>
				</tr>
			</table>
			<input type="hidden" name="kingmailer-smtp[use_api]" value="1">
		</div>
		<?php
	}

	private $last_message_id = null;

	public function send( $mailer ) {
		$api_mailer = new \Kingmailer\APIMailer( $mailer );
		if ( ! $api_mailer ) return false;

		$api_mailer->send();
		$is_sent = $api_mailer->is_email_sent();
		if ( $is_sent ) {
			$this->last_message_id = $api_mailer->get_first_message_id();
		}
		return $is_sent;
	}

	public function get_last_message_id() {
		return $this->last_message_id;
	}
}
