<?php
if (!defined('ABSPATH')) exit;

// Load provider classes
require_once dirname(__FILE__) . '/../providers/KingSMTP.php';
require_once dirname(__FILE__) . '/../providers/SMTP.php';
require_once dirname(__FILE__) . '/../providers/Mailgun.php';
require_once dirname(__FILE__) . '/../providers/SendGrid.php';
require_once dirname(__FILE__) . '/../providers/Brevo.php';
require_once dirname(__FILE__) . '/../providers/Gmail.php';
require_once dirname(__FILE__) . '/../providers/AmazonSES.php';

$providers = array(
	new \Kingmailer\Providers\SMTP(),
	new \Kingmailer\Providers\Mailgun(),
	new \Kingmailer\Providers\SendGrid(),
	new \Kingmailer\Providers\Brevo(),
	new \Kingmailer\Providers\Gmail(),
	new \Kingmailer\Providers\AmazonSES(),
	new \Kingmailer\Providers\KingSMTP(),
);

$active_provider = $this->get_provider_slug();
?>
<form id="kingmailer-form" action="options.php" method="post">
	<?php settings_fields('kingmailer-smtp'); ?>

	<div style="background:#fff;border:1px solid #e0e0e0;border-radius:4px;padding:24px 28px;max-width:700px;">
		<h2 style="margin-top:0;"><?php esc_html_e('Email Provider', 'kingmailer-smtp'); ?></h2>

		<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
			<?php foreach ($providers as $provider) : ?>
				<?php $is_active = ($active_provider === $provider->get_slug()); ?>
				<label style="
					display:flex;align-items:center;gap:8px;
					padding:12px 20px;border-radius:6px;cursor:pointer;
					border:2px solid <?php echo $is_active ? '#27ae60' : '#ddd'; ?>;
					background:<?php echo $is_active ? '#f0faf4' : '#fafafa'; ?>;
					font-weight:<?php echo $is_active ? '600' : 'normal'; ?>;
				">
					<input type="radio" name="kingmailer-smtp[provider]"
						value="<?php echo esc_attr($provider->get_slug()); ?>"
						<?php checked($active_provider, $provider->get_slug()); ?>
						onchange="kmSwitchProvider(this.value)"
					/>
					<?php echo esc_html($provider->get_name()); ?>
				</label>
			<?php endforeach; ?>
		</div>

		<?php foreach ($providers as $provider) : ?>
			<div class="km-provider-block" id="km-block-<?php echo esc_attr($provider->get_slug()); ?>"
				style="<?php echo ($active_provider !== $provider->get_slug()) ? 'display:none;' : ''; ?>">
				<?php $provider->render_settings(); ?>
			</div>
		<?php endforeach; ?>

		<h2 style="margin-top:28px;padding-top:20px;border-top:1px solid #eee;"><?php esc_html_e('Sender Details', 'kingmailer-smtp'); ?></h2>
		<table class="form-table">
			<tr>
				<th scope="row"><?php esc_html_e('From Name', 'kingmailer-smtp'); ?></th>
				<td>
					<input type="text" class="regular-text"
						name="kingmailer-smtp[from-name]"
						value="<?php esc_attr_e($this->get_option('from-name')); ?>"
						placeholder="<?php esc_attr_e('Your Site Name', 'kingmailer-smtp'); ?>" />
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e('From Address', 'kingmailer-smtp'); ?></th>
				<td>
					<input type="text" class="regular-text"
						name="kingmailer-smtp[from-address]"
						value="<?php esc_attr_e($this->get_option('from-address')); ?>"
						placeholder="info@example.com" />
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e('Override "From" Details', 'kingmailer-smtp'); ?></th>
				<td>
					<select name="kingmailer-smtp[override-from]">
						<option value="1" <?php selected('1', $this->get_option('override-from', null, '1')); ?>><?php esc_html_e('Yes — always use the above From Name & Address', 'kingmailer-smtp'); ?></option>
						<option value="0" <?php selected('0', $this->get_option('override-from', null, '0')); ?>><?php esc_html_e('No — use whatever the plugin/theme sets', 'kingmailer-smtp'); ?></option>
					</select>
				</td>
			</tr>
		</table>
	</div>

	<p class="submit" style="margin-top:16px;">
		<input type="submit" class="button-primary" value="<?php esc_attr_e('Save Changes', 'kingmailer-smtp'); ?>" />
	</p>
</form>

<script>
function kmSwitchProvider(slug) {
	document.querySelectorAll('.km-provider-block').forEach(function(el) {
		el.style.display = 'none';
	});
	var block = document.getElementById('km-block-' + slug);
	if (block) block.style.display = '';

	// Update label styles
	document.querySelectorAll('label[style*="border"]').forEach(function(label) {
		var radio = label.querySelector('input[type=radio]');
		if (!radio) return;
		var active = (radio.value === slug);
		label.style.borderColor = active ? '#27ae60' : '#ddd';
		label.style.background  = active ? '#f0faf4' : '#fafafa';
		label.style.fontWeight  = active ? '600' : 'normal';
	});
}
</script>
