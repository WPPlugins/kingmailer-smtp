jQuery(document).ready(function ($) {
    var ajax = (typeof kingmailerco_smtp_admin_js_ajax !== 'undefined') ? kingmailerco_smtp_admin_js_ajax : {};

    // Test email
    $('#kingmailer-test').on('click', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var $result = $('#km-test-result');
        var to = $('#km-test-email').val() || '';

        $btn.prop('disabled', true).text('Sending...');
        $result.hide();

        $.post(ajax.ajax_url, {
            action: 'kingmailer-test',
            _wpnonce: ajax.ajax_nonce,
            to: to
        }, function (response) {
            $btn.prop('disabled', false).text('Send Test Email');
            var ok = response.success;
            $result
                .css({
                    background: ok ? '#eafaf1' : '#fdf2f2',
                    border: '1px solid ' + (ok ? '#27ae60' : '#c0392b'),
                    color: ok ? '#1e8449' : '#922b21'
                })
                .text(response.message)
                .show();
        }, 'json').fail(function () {
            $btn.prop('disabled', false).text('Send Test Email');
            $result.css({ background: '#fdf2f2', border: '1px solid #c0392b', color: '#922b21' })
                .text('Request failed. Check your browser console.').show();
        });
    });

    // Resend email from log
    $(document).on('click', '.km-resend', function () {
        var $btn = $(this);
        var id = $btn.data('id');
        $btn.prop('disabled', true).text('Sending...');

        $.post(ajax.ajax_url, {
            action: 'kingmailer-log-resend',
            _wpnonce: ajax.ajax_nonce,
            id: id
        }, function (response) {
            $btn.prop('disabled', false).text('Resend');
            alert(response.message || (response.success ? 'Resent!' : 'Failed.'));
        }, 'json');
    });

    // Delete single log entry
    $(document).on('click', '.km-delete-log', function () {
        if (!confirm('Delete this log entry?')) return;
        var $btn = $(this);
        var id = $btn.data('id');
        var $row = $btn.closest('tr');

        $.post(ajax.ajax_url, {
            action: 'kingmailer-log-delete',
            _wpnonce: ajax.ajax_nonce,
            id: id
        }, function (response) {
            if (response.success) $row.fadeOut(200, function () { $(this).remove(); });
        }, 'json');
    });

    // SMTP presets
    $(document).on('click', '.km-smtp-preset', function () {
        var $btn = $(this);
        $('#km-smtp-host').val($btn.data('host'));
        $('#km-smtp-port').val($btn.data('port'));
        $('#km-smtp-encryption').val($btn.data('encryption'));
    });

    // Clear all logs
    $('#km-clear-log').on('click', function (e) {
        e.preventDefault();
        if (!confirm('Delete all log entries? This cannot be undone.')) return;

        $.post(ajax.ajax_url, {
            action: 'kingmailer-log-delete',
            _wpnonce: ajax.ajax_nonce,
            id: -1
        }, function (response) {
            if (response.success) location.reload();
        }, 'json');
    });
});
