<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

require_once dirname(__FILE__) . '/ProviderAbstract.php';

class SMTP extends ProviderAbstract {

	public function get_slug() { return 'smtp'; }
	public function get_name() { return 'SMTP'; }

	private $presets = array(
		'gmail'     => array( 'label' => 'Gmail',           'host' => 'smtp.gmail.com',       'port' => '587', 'encryption' => 'tls' ),
		'outlook'   => array( 'label' => 'Outlook / M365',  'host' => 'smtp.office365.com',   'port' => '587', 'encryption' => 'tls' ),
		'zoho'      => array( 'label' => 'Zoho Mail',        'host' => 'smtp.zoho.com',        'port' => '587', 'encryption' => 'tls' ),
		'mailjet'   => array( 'label' => 'Mailjet',          'host' => 'in-v3.mailjet.com',    'port' => '587', 'encryption' => 'tls' ),
		'smtpcom'   => array( 'label' => 'SMTP.com',         'host' => 'send.smtp.com',        'port' => '587', 'encryption' => 'tls' ),
		'smtp2go'   => array( 'label' => 'SMTP2GO',          'host' => 'mail.smtp2go.com',     'port' => '587', 'encryption' => 'tls' ),
	);

	public function render_settings() {
		$host       = esc_attr( $this->get_option('smtp_host', '') );
		$port       = esc_attr( $this->get_option('smtp_port', '587') );
		$username   = esc_attr( $this->get_option('username', '') );
		$password   = esc_attr( $this->get_option('password', '') );
		$encryption = $this->get_option('smtp_encryption', 'tls');
		?>
		<div class="km-provider-settings" id="km-settings-smtp">

			<p style="margin-bottom:8px;color:#555;font-size:13px;">Quick setup — click to pre-fill settings:</p>
			<div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;">
				<?php foreach ( $this->presets as $key => $preset ) : ?>
					<button type="button"
						class="button button-secondary km-smtp-preset"
						data-host="<?php echo esc_attr($preset['host']); ?>"
						data-port="<?php echo esc_attr($preset['port']); ?>"
						data-encryption="<?php echo esc_attr($preset['encryption']); ?>"
						style="font-size:12px;">
						<?php echo esc_html($preset['label']); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<table class="form-table">
				<tr>
					<th scope="row">SMTP Host</th>
					<td>
						<input type="text" class="regular-text" id="km-smtp-host" name="kingmailer-smtp[smtp_host]" value="<?php echo $host; ?>" placeholder="smtp.gmail.com" />
						<p class="description">Your SMTP server hostname.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">SMTP Port</th>
					<td>
						<input type="number" style="width:100px;" id="km-smtp-port" name="kingmailer-smtp[smtp_port]" value="<?php echo $port; ?>" placeholder="587" />
						<p class="description">Common ports: <code>587</code> (TLS), <code>465</code> (SSL), <code>25</code> (none)</p>
					</td>
				</tr>
				<tr>
					<th scope="row">Encryption</th>
					<td>
						<select id="km-smtp-encryption" name="kingmailer-smtp[smtp_encryption]">
							<option value="tls"  <?php selected($encryption, 'tls'); ?>>TLS (recommended, port 587)</option>
							<option value="ssl"  <?php selected($encryption, 'ssl'); ?>>SSL (port 465)</option>
							<option value="none" <?php selected($encryption, 'none'); ?>>None (not recommended)</option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row">Username</th>
					<td>
						<input type="text" class="regular-text" name="kingmailer-smtp[username]" value="<?php echo $username; ?>" placeholder="you@gmail.com" />
					</td>
				</tr>
				<tr>
					<th scope="row">Password</th>
					<td>
						<input type="password" class="regular-text" name="kingmailer-smtp[password]" value="<?php echo $password; ?>" placeholder="••••••••" />
						<p class="description">For Gmail, use an <a href="https://support.google.com/accounts/answer/185833" target="_blank">App Password</a>, not your regular password.</p>
					</td>
				</tr>
			</table>
			<input type="hidden" name="kingmailer-smtp[use_api]" value="0">
		</div>
		<?php
	}

	public function send( $mailer ) {
		return $mailer->postSend();
	}
}
