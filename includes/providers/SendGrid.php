<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';

class SendGrid extends ProviderAbstract {

	public function get_slug() { return 'sendgrid'; }
	public function get_name() { return 'SendGrid'; }

	public function render_settings() {
		$api_key = esc_attr( $this->get_option('sendgrid_api_key') );
		?>
		<div class="km-provider-settings" id="km-settings-sendgrid">
			<table class="form-table">
				<tr>
					<th scope="row">API Key</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[sendgrid_api_key]" value="<?php echo $api_key; ?>" placeholder="SG.xxxxxxxxxxxxxxxxxxxxxxxx" />
						<p class="description">Found in your <a href="https://app.sendgrid.com/settings/api_keys" target="_blank">SendGrid API Keys</a> settings. Make sure it has <strong>Mail Send</strong> permission.</p>
					</td>
				</tr>
			</table>
		</div>
		<?php
	}

	public function send( $mailer ) {
		$api_key = $this->get_option('sendgrid_api_key');
		if ( empty($api_key) ) return false;

		// Build to array
		$to = array();
		foreach ( $mailer->getToAddresses() as $addr ) {
			$entry = array( 'email' => $addr[0] );
			if ( !empty($addr[1]) ) $entry['name'] = $addr[1];
			$to[] = $entry;
		}

		$from = array( 'email' => $mailer->From );
		if ( !empty($mailer->FromName) ) $from['name'] = $mailer->FromName;

		$content = array();
		if ( $mailer->ContentType === 'text/plain' ) {
			$content[] = array( 'type' => 'text/plain', 'value' => $mailer->Body );
		} else {
			$content[] = array( 'type' => 'text/html', 'value' => $mailer->Body );
			if ( !empty($mailer->AltBody) ) {
				array_unshift( $content, array( 'type' => 'text/plain', 'value' => $mailer->AltBody ) );
			}
		}

		$personalizations = array( array( 'to' => $to ) );

		// CC
		$cc = array();
		foreach ( $mailer->getCcAddresses() as $addr ) {
			$entry = array( 'email' => $addr[0] );
			if ( !empty($addr[1]) ) $entry['name'] = $addr[1];
			$cc[] = $entry;
		}
		if ( !empty($cc) ) $personalizations[0]['cc'] = $cc;

		// BCC
		$bcc = array();
		foreach ( $mailer->getBccAddresses() as $addr ) {
			$entry = array( 'email' => $addr[0] );
			if ( !empty($addr[1]) ) $entry['name'] = $addr[1];
			$bcc[] = $entry;
		}
		if ( !empty($bcc) ) $personalizations[0]['bcc'] = $bcc;

		$payload = array(
			'personalizations' => $personalizations,
			'from'             => $from,
			'subject'          => $mailer->Subject,
			'content'          => $content,
		);

		$response = wp_safe_remote_post( 'https://api.sendgrid.com/v3/mail/send', array(
			'headers' => array(
				'Authorization' => 'Bearer ' . $api_key,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode($payload),
			'timeout' => 30,
		));

		if ( is_wp_error($response) ) return false;

		$code = wp_remote_retrieve_response_code($response);
		return ( $code === 202 );
	}
}
