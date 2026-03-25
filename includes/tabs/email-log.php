<?php
// Email Log tab
if (!defined('ABSPATH')) exit;

global $wpdb;
$table = $wpdb->prefix . 'kingmailer_log';

// Make sure table exists (in case plugin was active before update)
$this->create_log_table();

$per_page   = 20;
$current    = max(1, isset($_GET['paged']) ? intval($_GET['paged']) : 1);
$offset     = ($current - 1) * $per_page;
$search     = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
$status_filter = isset($_GET['log_status']) ? sanitize_key($_GET['log_status']) : '';

$where = 'WHERE 1=1';
if (!empty($search)) {
	$where .= $wpdb->prepare(' AND (to_email LIKE %s OR subject LIKE %s)', '%' . $wpdb->esc_like($search) . '%', '%' . $wpdb->esc_like($search) . '%');
}
if (!empty($status_filter)) {
	$where .= $wpdb->prepare(' AND status = %s', $status_filter);
}

$total = $wpdb->get_var("SELECT COUNT(*) FROM $table $where");
$logs  = $wpdb->get_results("SELECT * FROM $table $where ORDER BY sent_at DESC LIMIT $per_page OFFSET $offset");
$total_pages = ceil($total / $per_page);

$log_enabled = $this->get_option('log-enabled', null, '1');
?>

<div style="max-width:900px;">

	<?php if ($log_enabled !== '1') : ?>
		<div class="notice notice-warning" style="margin:0 0 16px;"><p>Email logging is currently <strong>disabled</strong>. Enable it in the <a href="?page=kingmailer-smtp&tab=settings">Settings tab</a>.</p></div>
	<?php endif; ?>

	<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
		<div>
			<form method="get" style="display:inline-flex;gap:8px;align-items:center;">
				<input type="hidden" name="page" value="kingmailer-smtp">
				<input type="hidden" name="tab" value="email-log">
				<input type="text" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search by email or subject..." class="regular-text" />
				<select name="log_status">
					<option value="">All statuses</option>
					<option value="sent" <?php selected($status_filter, 'sent'); ?>>Sent</option>
					<option value="failed" <?php selected($status_filter, 'failed'); ?>>Failed</option>
				</select>
				<input type="submit" class="button" value="Filter" />
				<?php if ($search || $status_filter) : ?>
					<a href="?page=kingmailer-smtp&tab=email-log" class="button">Clear</a>
				<?php endif; ?>
			</form>
		</div>
		<div>
			<button id="km-clear-log" class="button button-secondary" style="color:#a00;" onclick="return confirm('Delete all log entries? This cannot be undone.')">Clear All Logs</button>
		</div>
	</div>

	<?php if (empty($logs)) : ?>
		<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:40px;text-align:center;color:#888;">
			<?php echo $search ? 'No emails found matching your search.' : 'No emails logged yet. Emails will appear here after they are sent.'; ?>
		</div>
	<?php else : ?>
		<table class="wp-list-table widefat fixed striped" style="border-radius:4px;overflow:hidden;">
			<thead>
				<tr>
					<th style="width:150px;">Date & Time</th>
					<th style="width:180px;">From</th>
					<th style="width:180px;">To</th>
					<th>Subject</th>
					<th style="width:80px;">Status</th>
					<th style="width:120px;">Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($logs as $log) : ?>
					<tr>
						<td style="font-size:12px;color:#555;"><?php echo esc_html(date('Y-m-d H:i', strtotime($log->sent_at))); ?></td>
						<td style="word-break:break-all;font-size:12px;"><?php echo esc_html(!empty($log->from_email) ? $log->from_email : '—'); ?></td>
						<td style="word-break:break-all;font-size:12px;"><?php echo esc_html($log->to_email); ?></td>
						<td>
							<?php echo esc_html($log->subject); ?>
							<?php if ($log->error) : ?>
								<br><small style="color:#a00;"><?php echo esc_html($log->error); ?></small>
							<?php endif; ?>
						</td>
						<td>
							<?php if ($log->status === 'sent') : ?>
								<span style="color:#27ae60;font-weight:600;">✓ Sent</span>
							<?php else : ?>
								<span style="color:#c0392b;font-weight:600;">✗ Failed</span>
							<?php endif; ?>
						</td>
						<td>
							<button class="button button-small km-resend" data-id="<?php echo intval($log->id); ?>">Resend</button>
							<button class="button button-small km-delete-log" data-id="<?php echo intval($log->id); ?>" style="margin-left:4px;">Delete</button>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<?php if ($total_pages > 1) : ?>
			<div style="margin-top:16px;">
				<?php
				$base_url = '?page=kingmailer-smtp&tab=email-log' . ($search ? '&s=' . urlencode($search) : '') . ($status_filter ? '&log_status=' . $status_filter : '');
				echo paginate_links(array(
					'base'      => $base_url . '&paged=%#%',
					'format'    => '',
					'current'   => $current,
					'total'     => $total_pages,
				));
				?>
			</div>
		<?php endif; ?>

		<p style="color:#888;font-size:12px;margin-top:8px;"><?php echo number_format($total); ?> email(s) logged total.</p>
	<?php endif; ?>
</div>
