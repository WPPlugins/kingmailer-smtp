<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';

class Gmail extends ProviderAbstract {

	public function get_slug() { return 'gmail'; }
	public function get_name() { return 'Gmail'; }

	public function render_settings() {
		$username = esc_attr( $this->get_option('username', '') );
		$password = esc_attr( $this->get_option('password', '') );
		?>
		<div class="km-provider-settings" id="km-settings-gmail">
			<input type="hidden" name="kingmailer-smtp[smtp_host]" value="smtp.gmail.com">
			<input type="hidden" name="kingmailer-smtp[smtp_port]" value="587">
			<input type="hidden" name="kingmailer-smtp[smtp_encryption]" value="tls">
			<input type="hidden" name="kingmailer-smtp[use_api]" value="0">
			<table class="form-table">
				<tr>
					<th scope="row">Gmail Address</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[username]" value="<?php echo $username; ?>" placeholder="you@gmail.com" />
					</td>
				</tr>
				<tr>
					<th scope="row">App Password</th>
					<td>
						<input type="password" class="regular-text" name="kingmailer-smtp[password]" value="<?php echo $password; ?>" placeholder="••••••••••••••••" />
						<p class="description">Use a <a href="https://support.google.com/accounts/answer/185833" target="_blank">Google App Password</a>, not your regular Gmail password. Requires 2-Step Verification to be enabled.</p>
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
