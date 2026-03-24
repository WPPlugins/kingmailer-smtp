<?php
// Test Email tab
if (!defined('ABSPATH')) exit;
?>
<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:24px 28px;max-width:500px;">
	<h2 style="margin-top:0;">Send a Test Email</h2>
	<p style="color:#555;">Send a test email to verify your configuration is working correctly.</p>

	<table class="form-table">
		<tr>
			<th scope="row">Send To</th>
			<td>
				<input type="email" id="km-test-email" class="regular-text"
					value="<?php echo esc_attr(get_option('admin_email')); ?>"
					placeholder="<?php echo esc_attr(get_option('admin_email')); ?>" />
				<p class="description">Defaults to your admin email address.</p>
			</td>
		</tr>
	</table>

	<p>
		<button id="kingmailer-test" class="button button-primary">Send Test Email</button>
	</p>

	<div id="km-test-result" style="display:none;margin-top:16px;padding:12px 16px;border-radius:4px;"></div>
</div>
