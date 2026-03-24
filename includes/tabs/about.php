<?php
if (!defined('ABSPATH')) exit;
?>
<div style="max-width:620px;">

	<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:32px 36px;margin-bottom:16px;">
		<h2 style="margin-top:0;font-size:20px;">King SMTP is 100% Free</h2>
		<p style="color:#555;font-size:14px;line-height:1.6;">
			Everything you see in this plugin is completely free. No hidden upgrades, no premium tiers, no upsells.
		</p>

		<div style="margin:20px 0;display:flex;flex-direction:column;gap:10px;">
			<?php
			$features = array(
				'Email logging — free',
				'Alerts & notifications — free',
				'15+ SMTP providers — free',
			);
			foreach ( $features as $feature ) : ?>
				<div style="display:flex;align-items:center;gap:10px;font-size:14px;">
					<span style="color:#27ae60;font-size:18px;line-height:1;">&#10003;</span>
					<span><?php echo esc_html($feature); ?></span>
				</div>
			<?php endforeach; ?>
		</div>

		<p style="color:#555;font-size:14px;line-height:1.6;margin-bottom:0;">
			We believe powerful email tools should be accessible to everyone.
		</p>
	</div>

	<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:32px 36px;margin-bottom:16px;">
		<h2 style="margin-top:0;font-size:20px;">Powered by KingSMTP</h2>
		<p style="color:#555;font-size:14px;line-height:1.6;margin-bottom:0;">
			King SMTP is built and maintained by the team behind <a href="https://kingsmtp.com" target="_blank">KingSMTP</a> — a privacy-first SMTP provider that accepts crypto payments with no KYC required.
		</p>
	</div>

	<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:32px 36px;">
		<h2 style="margin-top:0;font-size:20px;">Support</h2>
		<p style="color:#555;font-size:14px;line-height:1.6;margin-bottom:0;">
			Need support or want to report a bug? Email <a href="mailto:wordpress@kingsmtp.com">wordpress@kingsmtp.com</a> or find us on Telegram at <a href="https://t.me/KingSMTPcom" target="_blank">@KingSMTPcom</a>.
		</p>
	</div>

</div>
