<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';

class Mailgun extends ProviderAbstract {

	public function get_slug() { return 'mailgun'; }
	public function get_name() { return 'Mailgun'; }

	public function render_settings() {
		$api_key = esc_attr( $this->get_option('mailgun_api_key') );
		$domain  = esc_attr( $this->get_option('mailgun_domain') );
		$region  = $this->get_option('mailgun_region', 'us');
		?>
		<div class="km-provider-settings" id="km-settings-mailgun">
			<table class="form-table">
				<tr>
					<th scope="row">API Key</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[mailgun_api_key]" value="<?php echo $api_key; ?>" placeholder="key-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" />
						<p class="description">Found in your <a href="https://app.mailgun.com/app/account/security/api_keys" target="_blank">Mailgun API Keys</a> page.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Domain</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[mailgun_domain]" value="<?php echo $domain; ?>" placeholder="mg.yourdomain.com" />
						<p class="description">Your sending domain as configured in Mailgun.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Region</th>
					<td>
						<select name="kingmailer-smtp[mailgun_region]">
							<option value="us" <?php selected($region, 'us'); ?>>US (api.mailgun.net)</option>
							<option value="eu" <?php selected($region, 'eu'); ?>>EU (api.eu.mailgun.net)</option>
						</select>
						<p class="description">Select EU if your Mailgun account is on the EU region.</p>
					</td>
				</tr>
			</table>
		</div>
		<?php
	}

	public function send( $mailer ) {
		$api_key = $this->get_option('mailgun_api_key');
		$domain  = $this->get_option('mailgun_domain');
		$region  = $this->get_option('mailgun_region', 'us');

		if ( empty($api_key) || empty($domain) ) return false;

		$base_url = ( $region === 'eu' )
			? 'https://api.eu.mailgun.net/v3/'
			: 'https://api.mailgun.net/v3/';

		$url = $base_url . $domain . '/messages';

		// Build recipients
		$to = array();
		foreach ( $mailer->getToAddresses() as $addr ) {
			$to[] = !empty($addr[1]) ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
		}

		$body = array(
			'from'    => $mailer->FromName ? $mailer->FromName . ' <' . $mailer->From . '>' : $mailer->From,
			'to'      => implode(', ', $to),
			'subject' => $mailer->Subject,
		);

		if ( $mailer->ContentType === 'text/plain' ) {
			$body['text'] = $mailer->Body;
		} else {
			$body['html'] = $mailer->Body;
			if ( !empty($mailer->AltBody) ) {
				$body['text'] = $mailer->AltBody;
			}
		}

		// CC and BCC
		$cc = array();
		foreach ( $mailer->getCcAddresses() as $addr ) {
			$cc[] = !empty($addr[1]) ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
		}
		if ( !empty($cc) ) $body['cc'] = implode(', ', $cc);

		$bcc = array();
		foreach ( $mailer->getBccAddresses() as $addr ) {
			$bcc[] = !empty($addr[1]) ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
		}
		if ( !empty($bcc) ) $body['bcc'] = implode(', ', $bcc);

		$response = wp_safe_remote_post( $url, array(
			'headers' => array(
				'Authorization' => 'Basic ' . base64_encode( 'api:' . $api_key ),
			),
			'body'    => $body,
			'timeout' => 30,
		));

		if ( is_wp_error($response) ) return false;

		$code = wp_remote_retrieve_response_code($response);
		return ( $code === 200 || $code === 202 );
	}
}
