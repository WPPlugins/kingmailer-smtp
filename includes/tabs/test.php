<?php
// Test Email tab
if (!defined('ABSPATH')) exit;
?>
<div class="km-padded">
	<div class="km-test-card">
		<p>Send a test email to verify your SMTP settings are working correctly.</p>

		<div class="km-form-row" style="max-width:460px;">
			<div class="km-form-label">Send To</div>
			<input class="km-field-input" id="km-test-email" type="email"
				value="<?php echo esc_attr(get_option('admin_email')); ?>"
				placeholder="<?php echo esc_attr(get_option('admin_email')); ?>">
		</div>

		<button type="button" id="kingmailer-test" class="km-btn km-btn-primary">Send Test Email</button>

		<div id="km-test-result" class="km-test-result" style="display:none;"></div>
	</div>
</div>
