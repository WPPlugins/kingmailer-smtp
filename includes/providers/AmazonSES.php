<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';

class AmazonSES extends ProviderAbstract {

	public function get_slug() { return 'ses'; }
	public function get_name() { return 'Amazon SES'; }

	public function render_settings() {
		$host     = esc_attr( $this->get_option('smtp_host', 'email-smtp.us-east-1.amazonaws.com') );
		$username = esc_attr( $this->get_option('username', '') );
		$password = esc_attr( $this->get_option('password', '') );
		?>
		<div class="km-provider-settings" id="km-settings-ses">
			<input type="hidden" name="kingmailer-smtp[smtp_port]" value="587">
			<input type="hidden" name="kingmailer-smtp[smtp_encryption]" value="tls">
			<input type="hidden" name="kingmailer-smtp[use_api]" value="0">
			<table class="form-table">
				<tr>
					<th scope="row">SMTP Endpoint</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[smtp_host]" value="<?php echo $host; ?>" placeholder="email-smtp.us-east-1.amazonaws.com" />
						<p class="description">Change the region if needed (e.g. <code>email-smtp.eu-west-1.amazonaws.com</code>).</p>
					</td>
				</tr>
				<tr>
					<th scope="row">SMTP Username</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[username]" value="<?php echo $username; ?>" placeholder="AKIAIOSFODNN7EXAMPLE" />
						<p class="description">Found in your <a href="https://console.aws.amazon.com/ses/home#smtp-settings:" target="_blank">Amazon SES SMTP Settings</a>.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">SMTP Password</th>
					<td>
						<input type="password" class="regular-text" name="kingmailer-smtp[password]" value="<?php echo $password; ?>" placeholder="••••••••••••••••" />
					</td>
				</tr>
			</table>
		</div>
		<?php
	}

	public function send( $mailer ) {
		return $mailer->postSend();
	}
}
