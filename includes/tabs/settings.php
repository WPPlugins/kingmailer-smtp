<?php
// Settings tab
if (!defined('ABSPATH')) exit;
?>
<form action="options.php" method="post">
	<?php settings_fields('kingmailer-smtp'); ?>

	<div class="km-padded">

		<!-- Email Logging -->
		<div class="km-settings-row">
			<div class="km-settings-label">
				<h4><?php esc_html_e('Email Logging', 'kingmailer-smtp'); ?></h4>
				<p><?php esc_html_e('Log all sent emails (viewable in the Email Log tab). Logs to-address, subject, status, errors, and message body for resend functionality.', 'kingmailer-smtp'); ?></p>
			</div>
			<label class="km-toggle">
				<input type="hidden" name="kingmailer-smtp[log-enabled]" value="0">
				<input type="checkbox" name="kingmailer-smtp[log-enabled]" value="1" <?php checked('1', $this->get_option('log-enabled', null, '1')); ?>>
				<div class="km-toggle-track"></div>
				<div class="km-toggle-thumb"></div>
			</label>
		</div>

		<!-- Log Retention -->
		<div class="km-settings-row">
			<div class="km-settings-label">
				<h4><?php esc_html_e('Log Retention', 'kingmailer-smtp'); ?></h4>
				<p><?php esc_html_e('How long to keep email log entries. Emails older than this are automatically deleted.', 'kingmailer-smtp'); ?></p>
			</div>
			<div style="display:flex;align-items:center;gap:8px;">
				<input type="number" class="km-field-input" name="kingmailer-smtp[log-retention]"
					value="<?php echo intval($this->get_option('log-retention', null, 30)); ?>"
					min="1" max="365" style="max-width:90px;">
				<span style="font-size:0.875rem;color:var(--km-muted);"><?php esc_html_e('days', 'kingmailer-smtp'); ?></span>
			</div>
		</div>

		<div class="km-btn-actions">
			<input type="submit" class="km-btn km-btn-primary" value="<?php esc_attr_e('Save Changes', 'kingmailer-smtp'); ?>">
		</div>

	</div>
</form>
