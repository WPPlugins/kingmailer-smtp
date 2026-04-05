<?php
if (!defined('ABSPATH')) exit;
?>
<div class="km-padded">
	<div class="km-about-sections">

		<div class="km-about-card">
			<h3>King SMTP is 100% Free</h3>
			<p class="km-about-text">Everything you see in this plugin is completely free. No hidden upgrades, no premium tiers, no upsells.</p>
			<div class="km-about-free-list">
				<?php foreach (array('Email logging — free', 'Alerts &amp; notifications — free', '15+ SMTP providers — free') as $feature) : ?>
					<div class="km-about-free-item">
						<div class="km-check-icon">✓</div>
						<span><?php echo $feature; ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="km-about-text" style="margin-top:12px;">We believe powerful email tools should be accessible to everyone.</p>
		</div>

		<div class="km-about-card">
			<h3>Powered by KingSMTP</h3>
			<p class="km-about-text">King SMTP is built and maintained by the team behind <a class="km-about-link" href="https://kingsmtp.com" target="_blank">KingSMTP</a> — a privacy-first SMTP provider that accepts crypto payments with no KYC required.</p>
		</div>

		<div class="km-about-card">
			<h3>Support</h3>
			<p class="km-about-text">Need support or want to report a bug? Email <a class="km-about-link" href="mailto:wordpress@kingsmtp.com">wordpress@kingsmtp.com</a> or find us on Telegram at <a class="km-about-link" href="https://t.me/kingsmtpcom" target="_blank">@KingSMTPcom</a>.</p>
		</div>

	</div>
</div>
