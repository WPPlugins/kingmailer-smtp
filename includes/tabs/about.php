<?php
if (!defined('ABSPATH')) exit;
?>
<div class="km-padded">
	<div class="km-about-sections">

		<div class="km-about-card">
			<h3><?php esc_html_e('King SMTP is 100% Free', 'kingmailer-smtp'); ?></h3>
			<p class="km-about-text"><?php esc_html_e('Everything you see in this plugin is completely free. No hidden upgrades, no premium tiers, no upsells.', 'kingmailer-smtp'); ?></p>
			<div class="km-about-free-list">
				<?php
				$features = array(
					__('Email logging — free', 'kingmailer-smtp'),
					__('Alerts &amp; notifications — free', 'kingmailer-smtp'),
					__('15+ SMTP providers — free', 'kingmailer-smtp'),
				);
				foreach ($features as $feature) : ?>
					<div class="km-about-free-item">
						<div class="km-check-icon">✓</div>
						<span><?php echo $feature; ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="km-about-text" style="margin-top:12px;"><?php esc_html_e('We believe powerful email tools should be accessible to everyone.', 'kingmailer-smtp'); ?></p>
		</div>

		<div class="km-about-card">
			<h3><?php esc_html_e('Powered by KingSMTP', 'kingmailer-smtp'); ?></h3>
			<p class="km-about-text"><?php printf(
				/* translators: %s: link to kingsmtp.com */
				__('King SMTP is built and maintained by the team behind %s — a privacy-first SMTP provider that accepts crypto payments with no KYC required.', 'kingmailer-smtp'),
				'<a class="km-about-link" href="https://kingsmtp.com" target="_blank">KingSMTP</a>'
			); ?></p>
		</div>

		<div class="km-about-card">
			<h3><?php esc_html_e('Support', 'kingmailer-smtp'); ?></h3>
			<p class="km-about-text"><?php printf(
				/* translators: 1: email link, 2: Telegram link */
				__('Need support or want to report a bug? Email %1$s or find us on Telegram at %2$s.', 'kingmailer-smtp'),
				'<a class="km-about-link" href="mailto:wordpress@kingsmtp.com">wordpress@kingsmtp.com</a>',
				'<a class="km-about-link" href="https://t.me/kingsmtpcom" target="_blank">@KingSMTPcom</a>'
			); ?></p>
		</div>

	</div>
</div>
