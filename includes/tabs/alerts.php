<?php
// Alerts tab
if (!defined('ABSPATH')) exit;
?>
<form action="options.php" method="post">
	<?php settings_fields('kingmailer-smtp'); ?>

	<div class="km-padded">
		<p style="font-size:0.82rem;color:var(--km-text-muted);margin-bottom:16px;">Get notified when email delivery fails.</p>

		<div class="km-alert-grid">

			<!-- Email Alerts -->
			<div class="km-alert-card">
				<div class="km-alert-card-header">
					<div class="km-alert-card-info">
						<h4>Email Alerts</h4>
						<p>Receive an email when delivery fails.</p>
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

			<!-- Slack (coming soon) -->
			<div class="km-alert-card" style="opacity:0.55;">
				<div class="km-alert-card-header">
					<div class="km-alert-card-info">
						<h4>Slack <span style="font-size:0.68rem;color:var(--km-text-muted);font-weight:400;background:var(--km-off-white);border:1px solid var(--km-border);padding:1px 6px;border-radius:4px;margin-left:4px;">Coming soon</span></h4>
						<p>Post to a Slack channel when delivery fails.</p>
					</div>
					<label class="km-toggle">
						<input type="checkbox" disabled>
						<div class="km-toggle-track"></div>
						<div class="km-toggle-thumb"></div>
					</label>
				</div>
			</div>

			<!-- Discord (coming soon) -->
			<div class="km-alert-card" style="opacity:0.55;">
				<div class="km-alert-card-header">
					<div class="km-alert-card-info">
						<h4>Discord <span style="font-size:0.68rem;color:var(--km-text-muted);font-weight:400;background:var(--km-off-white);border:1px solid var(--km-border);padding:1px 6px;border-radius:4px;margin-left:4px;">Coming soon</span></h4>
						<p>Send a Discord message when delivery fails.</p>
					</div>
					<label class="km-toggle">
						<input type="checkbox" disabled>
						<div class="km-toggle-track"></div>
						<div class="km-toggle-thumb"></div>
					</label>
				</div>
			</div>

			<!-- Webhook (coming soon) -->
			<div class="km-alert-card" style="opacity:0.55;">
				<div class="km-alert-card-header">
					<div class="km-alert-card-info">
						<h4>Webhook <span style="font-size:0.68rem;color:var(--km-text-muted);font-weight:400;background:var(--km-off-white);border:1px solid var(--km-border);padding:1px 6px;border-radius:4px;margin-left:4px;">Coming soon</span></h4>
						<p>POST failure data to any custom endpoint.</p>
					</div>
					<label class="km-toggle">
						<input type="checkbox" disabled>
						<div class="km-toggle-track"></div>
						<div class="km-toggle-thumb"></div>
					</label>
				</div>
			</div>

		</div>

		<div class="km-btn-actions">
			<input type="submit" class="km-btn km-btn-primary" value="Save Changes">
		</div>
	</div>
</form>
