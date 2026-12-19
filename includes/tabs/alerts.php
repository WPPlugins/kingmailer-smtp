<?php
// Alerts tab
if (!defined('ABSPATH')) exit;
?>
<form action="options.php" method="post">
	<?php settings_fields('kingmailer-smtp'); ?>

	<div class="km-padded">
		<p style="font-size:0.82rem;color:var(--km-text-muted);margin-bottom:16px;"><?php esc_html_e('Get notified when email delivery fails.', 'kingmailer-smtp'); ?></p>

		<div class="km-alert-grid">

			<!-- Email Alerts -->
			<div class="km-alert-card">
				<div class="km-alert-card-header">
					<div class="km-alert-card-info">
						<h4><?php esc_html_e('Email Alerts', 'kingmailer-smtp'); ?></h4>
						<p><?php esc_html_e('Receive an email when delivery fails.', 'kingmailer-smtp'); ?></p>
					</div>
					<label class="km-toggle">
						<input type="hidden" name="kingmailer-smtp[alert-enabled]" value="0">
						<input type="checkbox" name="kingmailer-smtp[alert-enabled]" value="1" <?php checked('1', $this->get_option('alert-enabled', null, '1')); ?>>
						<div class="km-toggle-track"></div>
						<div class="km-toggle-thumb"></div>
					</label>
				</div>
				<div class="km-alert-card-body">
					<input class="km-field-input-sm" type="email"
						name="kingmailer-smtp[alert-email]"
						value="<?php echo esc_attr($this->get_option('alert-email', null, get_option('admin_email'))); ?>"
						placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
				</div>
			</div>


		</div>

		<div class="km-btn-actions">
			<input type="submit" class="km-btn km-btn-primary" value="<?php esc_attr_e('Save Changes', 'kingmailer-smtp'); ?>">
		</div>
	</div>
</form>
