<?php
// Email Log tab
if (!defined('ABSPATH')) exit;

global $wpdb;
$table = $wpdb->prefix . 'kingmailer_log';

// Make sure table exists (in case plugin was active before update)
$this->create_log_table();

// Detail view
$action  = isset($_GET['action']) ? sanitize_key($_GET['action']) : '';
$view_id = isset($_GET['log_id']) ? intval($_GET['log_id']) : 0;

if ($action === 'view' && $view_id) {
	$log = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $view_id));
	if ($log) {
		$back_url = '?page=kingmailer-smtp&tab=email-log';

		// Helper to render delivery status badge
		$delivery_badge = '';
		if (!empty($log->delivery_status)) {
			if ($log->delivery_status === 'delivered') {
				$delivery_badge = '<span class="km-status-badge km-s-delivered">✓ Delivered</span>';
			} elseif ($log->delivery_status === 'pending') {
				$delivery_badge = '';
			} elseif ($log->delivery_status === 'bounced') {
				$delivery_badge = '<span class="km-status-badge km-s-bounced">↩ Bounced</span>';
			} elseif ($log->delivery_status === 'failed') {
				$delivery_badge = '<span class="km-status-badge km-s-hardfail">✕ Held/Failed</span>';
			}
		}
		?>
		<div class="km-detail-wrap">
			<p><a href="<?php echo esc_url($back_url); ?>" class="km-btn km-btn-ghost km-btn-sm">← Back to Email Log</a></p>

			<table class="km-detail-table">
				<tbody>
					<tr><th>Date &amp; Time</th><td><?php echo esc_html($log->sent_at); ?></td></tr>
					<tr><th>Status</th><td>
						<?php if ($log->status === 'sent') : ?>
							<span class="km-status-badge km-s-sent">✓ Sent</span>
							<?php echo $delivery_badge; ?>
						<?php elseif ($log->status === 'retrying') : ?>
							<span class="km-status-badge km-s-retrying">⏳ Retrying</span>
							<span style="color:var(--km-text-muted);font-size:0.8rem;margin-left:6px;">(Attempt <?php echo intval($log->retry_count) + 1; ?>/3)</span>
						<?php else : ?>
							<span class="km-status-badge km-s-failed">✕ Failed</span>
						<?php endif; ?>
					</td></tr>
					<tr><th>From</th><td><?php echo esc_html(!empty($log->from_email) ? $log->from_email : '—'); ?></td></tr>
					<tr><th>To</th><td><?php echo esc_html($log->to_email); ?></td></tr>
					<tr><th>Subject</th><td><?php echo esc_html($log->subject); ?></td></tr>
					<?php if (!empty($log->error)) : ?>
					<tr><th>Error</th><td><span style="color:#dc2626;"><?php echo esc_html($log->error); ?></span></td></tr>
					<?php endif; ?>
					<?php if (!empty($log->provider_message_id)) : ?>
					<tr><th>Provider Message ID</th><td><code><?php echo esc_html($log->provider_message_id); ?></code></td></tr>
					<?php endif; ?>
					<?php if (!empty($log->retry_count)) : ?>
					<tr><th>Retry Attempts</th><td><?php echo intval($log->retry_count); ?></td></tr>
					<?php endif; ?>
				</tbody>
			</table>

			<?php if (!empty($log->message)) : ?>
			<h3 style="margin-top:24px;font-family:'Sora',sans-serif;font-size:0.95rem;font-weight:700;color:var(--km-text-primary);">Email Body</h3>
			<div class="km-email-preview-wrap">
				<iframe srcdoc="<?php echo esc_attr($log->message); ?>"></iframe>
			</div>
			<?php endif; ?>

			<div class="km-btn-actions" style="margin-top:20px;">
				<button type="button" class="km-btn km-btn-primary km-resend" data-id="<?php echo intval($log->id); ?>">Resend</button>
				<button type="button" class="km-btn km-btn-danger km-delete-log" data-id="<?php echo intval($log->id); ?>" data-redirect="<?php echo esc_attr($back_url); ?>">Delete</button>
			</div>
		</div>
		<?php
		return;
	}
}

$per_page      = 20;
$current       = max(1, isset($_GET['paged']) ? intval($_GET['paged']) : 1);
$offset        = ($current - 1) * $per_page;
$search        = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
$status_filter = isset($_GET['log_status']) ? sanitize_key($_GET['log_status']) : '';

$where = 'WHERE 1=1';
if (!empty($search)) {
	$where .= $wpdb->prepare(' AND (to_email LIKE %s OR subject LIKE %s)', '%' . $wpdb->esc_like($search) . '%', '%' . $wpdb->esc_like($search) . '%');
}
if (!empty($status_filter)) {
	$where .= $wpdb->prepare(' AND status = %s', $status_filter);
}

$total       = $wpdb->get_var("SELECT COUNT(*) FROM $table $where");
$logs        = $wpdb->get_results("SELECT * FROM $table $where ORDER BY sent_at DESC LIMIT $per_page OFFSET $offset");
$total_pages = ceil($total / $per_page);

$log_enabled = $this->get_option('log-enabled', null, '1');
?>

<div class="km-log-wrap">

	<?php if ($log_enabled !== '1') : ?>
		<div class="km-notice-warning">⚠ Email logging is currently <strong>disabled</strong>. Enable it in the <a href="?page=kingmailer-smtp&tab=settings" style="color:var(--km-orange);font-weight:600;">Settings tab</a>.</div>
	<?php endif; ?>

	<!-- Toolbar -->
	<div class="km-log-toolbar">
		<form method="get" style="display:contents;">
			<input type="hidden" name="page" value="kingmailer-smtp">
			<input type="hidden" name="tab" value="email-log">
			<input class="km-log-search" type="text" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search by email or subject…" />
			<select class="km-log-filter" name="log_status">
				<option value="">All statuses</option>
				<option value="sent" <?php selected($status_filter, 'sent'); ?>>Sent</option>
				<option value="failed" <?php selected($status_filter, 'failed'); ?>>Failed</option>
			</select>
			<button type="submit" class="km-btn km-btn-outline km-btn-sm">Filter</button>
			<?php if ($search || $status_filter) : ?>
				<a href="?page=kingmailer-smtp&tab=email-log" class="km-btn km-btn-ghost km-btn-sm">Clear</a>
			<?php endif; ?>
		</form>
		<button type="button" id="km-clear-log" class="km-btn km-btn-danger km-btn-sm" style="margin-left:auto;">Clear All Logs</button>
	</div>

	<?php if (empty($logs)) : ?>
		<div style="background:var(--km-off-white);border:1px solid var(--km-border);border-radius:var(--km-radius-lg);padding:48px;text-align:center;color:var(--km-text-muted);font-size:0.875rem;">
			<?php echo $search ? 'No emails found matching your search.' : 'No emails logged yet. Emails will appear here after they are sent.'; ?>
		</div>
	<?php else : ?>

		<!-- Desktop table -->
		<div class="km-log-table-wrap">
			<table class="km-log-table">
				<thead>
					<tr>
						<th>Date &amp; Time</th>
						<th>From</th>
						<th>To</th>
						<th>Subject</th>
						<th>Status</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ($logs as $log) : ?>
					<tr>
						<td style="font-size:0.78rem;color:var(--km-text-muted);white-space:nowrap;"><?php echo esc_html(date('Y-m-d H:i', strtotime($log->sent_at))); ?></td>
						<td class="km-from-cell"><?php echo esc_html(!empty($log->from_email) ? $log->from_email : '—'); ?></td>
						<td class="km-to-cell"><?php echo esc_html($log->to_email); ?></td>
						<td class="km-subj-cell">
							<?php echo esc_html($log->subject); ?>
							<?php if ($log->error) : ?>
								<br><small style="color:#dc2626;font-size:0.72rem;"><?php echo esc_html($log->error); ?></small>
							<?php endif; ?>
						</td>
						<td>
							<?php if ($log->status === 'sent') : ?>
								<?php if (!empty($log->delivery_status) && $log->delivery_status === 'delivered') : ?>
									<span class="km-status-badge km-s-delivered">✓ Delivered</span>
								<?php elseif (!empty($log->delivery_status) && $log->delivery_status === 'bounced') : ?>
									<span class="km-status-badge km-s-bounced">↩ Bounced</span>
								<?php elseif (!empty($log->delivery_status) && $log->delivery_status === 'failed') : ?>
									<span class="km-status-badge km-s-hardfail">✕ Held/Failed</span>
								<?php elseif (!empty($log->delivery_status) && $log->delivery_status === 'pending') : ?>
									<span class="km-status-badge km-s-sent">✓ Sent</span>
								<?php else : ?>
									<span class="km-status-badge km-s-sent">✓ Sent</span>
								<?php endif; ?>
							<?php elseif ($log->status === 'retrying') : ?>
								<span class="km-status-badge km-s-retrying">⏳ Retrying</span>
							<?php else : ?>
								<span class="km-status-badge km-s-failed">✕ Failed</span>
							<?php endif; ?>
						</td>
						<td>
							<div class="km-log-actions">
								<a href="?page=kingmailer-smtp&tab=email-log&action=view&log_id=<?php echo intval($log->id); ?>" class="km-action-btn km-action-view">View</a>
								<button type="button" class="km-action-btn km-action-resend km-resend" data-id="<?php echo intval($log->id); ?>">Resend</button>
								<button type="button" class="km-action-btn km-action-delete km-delete-log" data-id="<?php echo intval($log->id); ?>">Delete</button>
							</div>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<!-- Mobile cards -->
		<div class="km-log-cards">
			<?php foreach ($logs as $log) : ?>
			<div class="km-log-card">
				<div class="km-log-card-top">
					<div class="km-log-card-subject"><?php echo esc_html($log->subject); ?></div>
					<?php if ($log->status === 'sent') : ?>
						<span class="km-status-badge km-s-sent">✓ Sent</span>
					<?php elseif ($log->status === 'retrying') : ?>
						<span class="km-status-badge km-s-retrying">⏳ Retrying</span>
					<?php else : ?>
						<span class="km-status-badge km-s-failed">✕ Failed</span>
					<?php endif; ?>
				</div>
				<div class="km-log-card-meta">
					<div>From: <span class="km-from-val"><?php echo esc_html(!empty($log->from_email) ? $log->from_email : '—'); ?></span></div>
					<div>To: <span class="km-to-val"><?php echo esc_html($log->to_email); ?></span></div>
					<div><?php echo esc_html(date('Y-m-d H:i', strtotime($log->sent_at))); ?></div>
				</div>
				<div class="km-log-card-actions">
					<a href="?page=kingmailer-smtp&tab=email-log&action=view&log_id=<?php echo intval($log->id); ?>" class="km-action-btn km-action-view">View</a>
					<button type="button" class="km-action-btn km-action-resend km-resend" data-id="<?php echo intval($log->id); ?>">Resend</button>
					<button type="button" class="km-action-btn km-action-delete km-delete-log" data-id="<?php echo intval($log->id); ?>">Delete</button>
				</div>
			</div>
			<?php endforeach; ?>
		</div>

		<?php if ($total_pages > 1) : ?>
			<div class="km-pagination" style="margin-top:16px;">
				<?php
				$base_url = '?page=kingmailer-smtp&tab=email-log' . ($search ? '&s=' . urlencode($search) : '') . ($status_filter ? '&log_status=' . $status_filter : '');
				echo paginate_links(array(
					'base'    => $base_url . '&paged=%#%',
					'format'  => '',
					'current' => $current,
					'total'   => $total_pages,
				));
				?>
			</div>
		<?php endif; ?>

		<div class="km-log-count"><?php echo number_format($total); ?> email(s) logged total.</div>

	<?php endif; ?>
</div>
