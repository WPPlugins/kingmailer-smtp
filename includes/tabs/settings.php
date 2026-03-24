<?php
// Settings tab
if (!defined('ABSPATH')) exit;
?>
<form action="options.php" method="post">
	<?php settings_fields('kingmailer-smtp'); ?>

	<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:24px 28px;max-width:600px;">
		<h2 style="margin-top:0;">Plugin Settings</h2>

		<table class="form-table">
			<tr>
				<th scope="row">Email Logging</th>
				<td>
					<label>
						<input type="hidden" name="kingmailer-smtp[log-enabled]" value="0">
						<input type="checkbox" name="kingmailer-smtp[log-enabled]" value="1" <?php checked('1', $this->get_option('log-enabled', null, '1')); ?> />
						Log all sent emails (viewable in the Email Log tab)
					</label>
					<p class="description">Logs to-address, subject, status and errors. Message body is also stored for resend functionality.</p>
				</td>
			</tr>
		</table>
	</div>

	<p class="submit" style="margin-top:16px;">
		<input type="submit" class="button-primary" value="Save Changes" />
	</p>
</form>
