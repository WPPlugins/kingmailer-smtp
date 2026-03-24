<?php
// Alerts tab
if (!defined('ABSPATH')) exit;
?>
<form action="options.php" method="post">
	<?php settings_fields('kingmailer-smtp'); ?>

	<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:24px 28px;max-width:600px;">
		<h2 style="margin-top:0;">Failure Alerts</h2>
		<p style="color:#555;">Get notified by email when a delivery fails. Useful for catching configuration issues or delivery problems early.</p>

		<table class="form-table">
			<tr>
				<th scope="row">Enable Alerts</th>
				<td>
					<label>
						<input type="hidden" name="kingmailer-smtp[alert-enabled]" value="0">
						<input type="checkbox" name="kingmailer-smtp[alert-enabled]" value="1" <?php checked('1', $this->get_option('alert-enabled', null, '1')); ?> />
						Send an email alert when delivery fails
					</label>
				</td>
			</tr>
			<tr>
				<th scope="row">Alert Email Address</th>
				<td>
					<input type="email" class="regular-text"
						name="kingmailer-smtp[alert-email]"
						value="<?php esc_attr_e($this->get_option('alert-email', null, get_option('admin_email'))); ?>"
						placeholder="<?php echo esc_attr(get_option('admin_email')); ?>" />
					<p class="description">Where to send delivery failure alerts. Defaults to your site admin email.</p>
				</td>
			</tr>
		</table>
	</div>

	<p class="submit" style="margin-top:16px;">
		<input type="submit" class="button-primary" value="Save Changes" />
	</p>
</form>
