<?php
// Test Email tab
if (!defined('ABSPATH')) exit;
?>
<div class="km-padded">
	<div class="km-test-card">
		<p><?php esc_html_e('Send a test email to verify your SMTP settings are working correctly.', 'kingmailer-smtp'); ?></p>

		<div class="km-form-row" style="max-width:460px;">
			<div class="km-form-label"><?php esc_html_e('Send To', 'kingmailer-smtp'); ?></div>
			<input class="km-field-input" id="km-test-email" type="email"
				value="<?php echo esc_attr(get_option('admin_email')); ?>"
				placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
		</div>

		<button type="button" id="kingmailer-test" class="km-btn km-btn-primary"><?php esc_html_e('Send Test Email', 'kingmailer-smtp'); ?></button>

		<div id="km-test-result" class="km-test-result" style="display:none;"></div>
	</div>
</div>
