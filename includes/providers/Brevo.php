<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';

class Brevo extends ProviderAbstract {

	public function get_slug() { return 'brevo'; }
	public function get_name() { return 'Brevo'; }

	public function render_settings() {
		$api_key = esc_attr( $this->get_option('brevo_api_key') );
		?>
		<div class="km-provider-settings" id="km-settings-brevo">
			<table class="form-table">
				<tr>
					<th scope="row">API Key</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[brevo_api_key]" value="<?php echo $api_key; ?>" placeholder="xkeysib-..." />
						<p class="description">Found in your <a href="https://app.brevo.com/settings/keys/api" target="_blank">Brevo API Keys</a> settings. Free plan includes 300 emails/day.</p>
					</td>
				</tr>
			</table>
		</div>
		<?php
	}

	public function send( $mailer ) {
		$api_key = $this->get_option('brevo_api_key');
		if ( empty($api_key) ) return false;

		$to = array();
		foreach ( $mailer->getToAddresses() as $addr ) {
			$entry = array( 'email' => $addr[0] );
			if ( !empty($addr[1]) ) $entry['name'] = $addr[1];
			$to[] = $entry;
		}

		$sender = array( 'email' => $mailer->From );
		if ( !empty($mailer->FromName) ) $sender['name'] = $mailer->FromName;

		$payload = array(
			'sender'  => $sender,
			'to'      => $to,
			'subject' => $mailer->Subject,
		);

		if ( $mailer->ContentType === 'text/plain' ) {
			$payload['textContent'] = $mailer->Body;
		} else {
			$payload['htmlContent'] = $mailer->Body;
			if ( !empty($mailer->AltBody) ) {
				$payload['textContent'] = $mailer->AltBody;
			}
		}

		$cc = array();
		foreach ( $mailer->getCcAddresses() as $addr ) {
			$entry = array( 'email' => $addr[0] );
			if ( !empty($addr[1]) ) $entry['name'] = $addr[1];
			$cc[] = $entry;
		}
		if ( !empty($cc) ) $payload['cc'] = $cc;

		$bcc = array();
		foreach ( $mailer->getBccAddresses() as $addr ) {
			$entry = array( 'email' => $addr[0] );
			if ( !empty($addr[1]) ) $entry['name'] = $addr[1];
			$bcc[] = $entry;
		}
		if ( !empty($bcc) ) $payload['bcc'] = $bcc;

		$response = wp_safe_remote_post( 'https://api.brevo.com/v3/smtp/email', array(
			'headers' => array(
				'api-key'      => $api_key,
				'Content-Type' => 'application/json',
			),
			'body'    => wp_json_encode($payload),
			'timeout' => 30,
		));

		if ( is_wp_error($response) ) return false;

		$code = wp_remote_retrieve_response_code($response);
		return ( $code === 201 );
	}
}
