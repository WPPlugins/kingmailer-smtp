<?php
// Blacklist Monitor tab
if (!defined('ABSPATH')) exit;

$options  = get_option('kingmailer-smtp');
$provider = $this->get_provider_slug();

// Determine the sending IP to check
$send_host = '';
if ($provider === 'kingsmtp') {
	$send_host = !empty($options['api_host']) ? $options['api_host'] : 'kingmailer.org';
} elseif ($provider === 'smtp') {
	$send_host = !empty($options['smtp_host']) ? $options['smtp_host'] : '';
} elseif ($provider === 'mailgun') {
	$send_host = 'smtp.mailgun.org';
} elseif ($provider === 'sendgrid') {
	$send_host = 'smtp.sendgrid.net';
} elseif ($provider === 'brevo') {
	$send_host = 'smtp-relay.brevo.com';
}

$resolved_ip = $send_host ? gethostbyname($send_host) : '';
// gethostbyname returns the hostname unchanged if it fails
if ($resolved_ip === $send_host && !filter_var($resolved_ip, FILTER_VALIDATE_IP)) {
	$resolved_ip = '';
}

// Also get the WordPress server's own IP
$server_ip = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '';
?>

<div class="km-padded">

	<p style="font-size:0.82rem;color:var(--km-text-muted);margin-bottom:20px;">
		<?php esc_html_e('Check if your sending IP address is listed on major email blacklists (DNSBLs). Being listed can cause emails to be rejected or marked as spam.', 'kingmailer-smtp'); ?>
	</p>

	<!-- IP cards -->
	<div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:24px;">

<?php if ($server_ip && filter_var($server_ip, FILTER_VALIDATE_IP)) : ?>
		<div style="background:var(--km-off-white);border:1px solid var(--km-border);border-radius:var(--km-radius-lg);padding:16px 20px;min-width:220px;">
			<div style="font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--km-text-muted);margin-bottom:6px;"><?php esc_html_e('This Server', 'kingmailer-smtp'); ?></div>
			<div style="font-size:0.95rem;font-weight:600;color:var(--km-text-primary);"><?php echo esc_html($server_ip); ?></div>
		</div>
		<?php endif; ?>

	</div>

	<!-- Manual IP input + check button -->
	<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:24px;">
		<input type="text" id="km-bl-ip" class="km-field-input"
			value="<?php echo esc_attr($server_ip ?: $resolved_ip); ?>"
			placeholder="e.g. 68.183.82.62 or kingsmtp.com"
			style="max-width:200px;">
		<button type="button" id="km-bl-check" class="km-btn km-btn-primary"><?php esc_html_e('Run Blacklist Check', 'kingmailer-smtp'); ?></button>
		<span id="km-bl-status" style="font-size:0.82rem;color:var(--km-text-muted);display:none;"><?php printf(esc_html__("Checking %d listsâ¦", "kingmailer-smtp"), count(array('zen.spamhaus.org','bl.spamcop.net','dnsbl.sorbs.net','b.barracudacentral.org','dnsbl-1.uceprotect.net','psbl.surriel.com','dnsbl.abuse.ch'))); ?></span>
	</div>

	<!-- Results -->
	<div id="km-bl-results" style="display:none;">
		<div id="km-bl-summary" style="padding:14px 18px;border-radius:var(--km-radius-lg);font-size:0.875rem;font-weight:600;margin-bottom:16px;"></div>
		<table class="km-log-table" id="km-bl-table">
			<thead>
				<tr>
					<th><?php esc_html_e('Blacklist', 'kingmailer-smtp'); ?></th>
					<th><?php esc_html_e('Status', 'kingmailer-smtp'); ?></th>
					<th><?php esc_html_e('Response', 'kingmailer-smtp'); ?></th>
				</tr>
			</thead>
			<tbody id="km-bl-tbody"></tbody>
		</table>
	</div>

</div>

<script>
jQuery(document).ready(function($) {
    var ajax = (typeof kingmailerco_smtp_admin_js_ajax !== 'undefined') ? kingmailerco_smtp_admin_js_ajax : {};

    $('#km-bl-check').on('click', function() {
        var $btn     = $(this);
        var ip       = $('#km-bl-ip').val().trim();
        var $status  = $('#km-bl-status');
        var $results = $('#km-bl-results');
        var $tbody   = $('#km-bl-tbody');
        var $summary = $('#km-bl-summary');

        if (!ip) { alert('Please enter an IP address.'); return; }

        $btn.prop('disabled', true).text('Checking\u2026');
        $status.show();
        $results.hide();
        $tbody.empty();

        $.post(ajax.ajax_url, {
            action:   'kingmailer-blacklist-check',
            _wpnonce: ajax.ajax_nonce,
            ip:       ip
        }, function(response) {
            $btn.prop('disabled', false).text('Run Blacklist Check');
            $status.hide();

            if (!response.success) {
                $summary.css({ background: '#fef2f2', border: '1px solid #fecaca', color: '#dc2626' })
                    .text('\u2715 ' + response.error);
                $results.show();
                return;
            }

            var isDomain = (response.input !== response.ip);
            var ipLabel  = isDomain ? response.input + ' (' + response.ip + ')' : response.ip;

            if (response.listed === 0) {
                $summary.css({ background: '#f0fdf4', border: '1px solid #bbf7d0', color: '#16a34a' })
                    .text('\u2713 Clean \u2014 ' + ipLabel + ' is not listed on any of the ' + response.total + ' checked blacklists.');
            } else {
                $summary.css({ background: '#fef2f2', border: '1px solid #fecaca', color: '#dc2626' })
                    .text('\u26a0 ' + ipLabel + ' is listed on ' + response.listed + ' of ' + response.total + ' blacklists \u2014 action recommended.');
            }

            if (isDomain) {
                $results.find('.km-bl-proxy-notice').remove();
                $results.prepend('<div class="km-bl-proxy-notice" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:12px 16px;font-size:0.82rem;color:#92400e;margin-bottom:14px;">'
                    + '<strong>Note:</strong> The domain <strong>' + response.input + '</strong> resolved to <strong>' + response.ip + '</strong>. '
                    + 'If your domain uses a proxy or CDN like Cloudflare, this may <strong>not</strong> be your actual mail server IP. '
                    + 'For accurate results, enter the real server IP directly (find it in your hosting control panel or DNS settings).'
                    + '</div>');
            }

            $.each(response.results, function(i, r) {
                var badge, res;
                if (r.listed) {
                    badge = '<span class="km-status-badge km-s-failed">\u2715 Listed</span>';
                    res   = '<code style="font-size:0.75rem;">' + r.response + '</code>';
                } else if (r.note === 'query-refused') {
                    badge = '<span class="km-status-badge km-s-pending" title="Spamhaus requires a licensed data feed for high-volume queries.">\u26a0 Query refused</span>';
                    res   = '<span style="font-size:0.75rem;color:var(--km-text-muted);">Use data.spamhaus.org for accurate results</span>';
                } else {
                    badge = '<span class="km-status-badge km-s-delivered">\u2713 Clean</span>';
                    res   = '\u2014';
                }
                $tbody.append('<tr><td style="font-weight:500;">' + r.list + '</td><td>' + badge + '</td><td>' + res + '</td></tr>');
            });

            $results.show();
        }, 'json').fail(function() {
            $btn.prop('disabled', false).text('Run Blacklist Check');
            $status.hide();
            alert('Request failed. Please try again.');
        });
    });
});
</script>
