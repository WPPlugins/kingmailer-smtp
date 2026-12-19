<?php
/*
 * KingSMTP - Email Log & Delivery
 * Admin controller with tabbed interface
 */

class KingmailerAdmin extends Kingmailer
{
	private $tabs = array();
	private $plugin_version = '0.5.0';
	public $hook_suffix = '';

	private $defaults = array(
		'domain'        => '',
		'api_host'      => 'kingmailer.org',
		'use_api'       => '1',
		'api_key'       => '',
		'host'          => 'kingmailer.org',
		'username'      => '',
		'password'      => '',
		'secure'        => '1',
		'smtp_port'     => '587',
		'override-from' => '0',
		'from-name'     => '',
		'from-address'  => '',
		'alert-email'    => '',
		'alert-enabled'  => '1',
		'log-enabled'    => '1',
		'log-retention'  => '30',
	);

	public function __construct()
	{
		Kingmailer::__construct();

		register_activation_hook($this->plugin_file, array(&$this, 'on_activate'));

		// Translations may only load on or after init (WordPress 6.7+).
		add_action('init', array(&$this, 'init_i18n'));

		if (!defined('KINGMAILER_USEAPI') || !KINGMAILER_USEAPI) {
			add_action('admin_init', array(&$this, 'admin_init'));
			add_action('admin_menu', array(&$this, 'admin_menu'));
			add_action('wp_ajax_kingmailer-test', array(&$this, 'ajax_send_test'));
			add_action('wp_ajax_kingmailer-log-resend', array(&$this, 'ajax_resend_email'));
			add_action('wp_ajax_kingmailer-log-delete', array(&$this, 'ajax_delete_log'));
			add_action('wp_ajax_kingmailer-blacklist-check', array(&$this, 'ajax_blacklist_check'));
		}

		// Run upgrade routine on every load — safe, only acts when version changes
		$this->maybe_upgrade();
	}

	/**
	 * Load translations and translated tab labels (runs on init).
	 */
	public function init_i18n()
	{
		load_plugin_textdomain('kingmailer-smtp', false, dirname($this->plugin_basename) . '/languages');

		$this->tabs = array(
			'email-log' => __('Email Log', 'kingmailer-smtp'),
			'general'   => __('General', 'kingmailer-smtp'),
			'alerts'    => __('Alerts', 'kingmailer-smtp'),
			'test'      => __('Test Email', 'kingmailer-smtp'),
			'blacklist' => __('Blacklist Monitor', 'kingmailer-smtp'),
			'settings'  => __('Settings', 'kingmailer-smtp'),
			'about'     => __('About', 'kingmailer-smtp'),
		);
	}

	/**
	 * Fresh activation — only runs on new installs, not updates.
	 */
	public function on_activate()
	{
		// Only set defaults if no options exist yet (new install)
		if (!get_option('kingmailer-smtp')) {
			$defaults = $this->defaults;
			$defaults['alert-email'] = get_option('admin_email');
			add_option('kingmailer-smtp', $defaults);
		}
		$this->create_log_table();
	}

	/**
	 * Runs on every admin load. Handles updates safely:
	 * - Creates DB table if missing
	 * - Fills in any new option keys with defaults (never overwrites existing values)
	 */
	public function maybe_upgrade()
	{
		$stored_version = get_option('kingmailer_smtp_version', '0');

		if (version_compare($stored_version, $this->plugin_version, '<')) {
			// Create log table if it doesn't exist yet
			$this->create_log_table();

			// Add any new option keys with their defaults, without touching existing values
			$existing = get_option('kingmailer-smtp', array());
			$defaults  = $this->defaults;
			if (empty($defaults['alert-email'])) {
				$defaults['alert-email'] = get_option('admin_email');
			}
			// array_merge: defaults first, existing second — existing values always win
			$merged = array_merge($defaults, $existing);
			update_option('kingmailer-smtp', $merged);

			update_option('kingmailer_smtp_version', $this->plugin_version);
		}
	}

	// Legacy alias kept for backwards compatibility
	public function init()
	{
		$this->on_activate();
	}

	public function create_log_table()
	{
		global $wpdb;
		$table = $wpdb->prefix . 'kingmailer_log';
		$charset_collate = $wpdb->get_charset_collate();

		if ($wpdb->get_var("SHOW TABLES LIKE '$table'") !== $table) {
			$sql = "CREATE TABLE $table (
				id bigint(20) NOT NULL AUTO_INCREMENT,
				sent_at datetime NOT NULL,
				from_email varchar(255) NOT NULL DEFAULT '',
				to_email varchar(255) NOT NULL,
				subject varchar(500) NOT NULL,
				message longtext,
				headers text,
				status varchar(20) NOT NULL DEFAULT 'sent',
				error text,
				provider_message_id varchar(255) DEFAULT NULL,
				delivery_status varchar(20) DEFAULT NULL,
				retry_count tinyint(3) NOT NULL DEFAULT 0,
				PRIMARY KEY (id),
				KEY sent_at (sent_at),
				KEY status (status),
				KEY delivery_status (delivery_status)
			) $charset_collate;";

			require_once ABSPATH . 'wp-admin/includes/upgrade.php';
			dbDelta($sql);
		} else {
			// Add missing columns for upgrades from older versions
			if (!$wpdb->get_var("SHOW COLUMNS FROM $table LIKE 'from_email'")) {
				$wpdb->query("ALTER TABLE $table ADD COLUMN from_email varchar(255) NOT NULL DEFAULT '' AFTER sent_at");
			}
			if (!$wpdb->get_var("SHOW COLUMNS FROM $table LIKE 'provider_message_id'")) {
				$wpdb->query("ALTER TABLE $table ADD COLUMN provider_message_id varchar(255) DEFAULT NULL");
			}
			if (!$wpdb->get_var("SHOW COLUMNS FROM $table LIKE 'delivery_status'")) {
				$wpdb->query("ALTER TABLE $table ADD COLUMN delivery_status varchar(20) DEFAULT NULL");
			}
			if (!$wpdb->get_var("SHOW COLUMNS FROM $table LIKE 'retry_count'")) {
				$wpdb->query("ALTER TABLE $table ADD COLUMN retry_count tinyint(3) NOT NULL DEFAULT 0");
			}
		}
	}

	public function admin_menu()
	{
		if (current_user_can('manage_options')) {
			$this->hook_suffix = add_options_page(
				__('King SMTP', 'kingmailer-smtp'),
				__('King SMTP', 'kingmailer-smtp'),
				'manage_options',
				'kingmailer-smtp',
				array(&$this, 'options_page')
			);
			add_action("admin_print_scripts-{$this->hook_suffix}", array(&$this, 'admin_js'));
			add_action("admin_print_styles-{$this->hook_suffix}", array(&$this, 'admin_css'));
			add_filter("plugin_action_links_{$this->plugin_basename}", array(&$this, 'filter_plugin_actions'));
		}
	}

	public function admin_css()
	{
		$version = defined('KINGMAILERCO_SMTP_PLUGIN_VER') ? KINGMAILERCO_SMTP_PLUGIN_VER : $this->plugin_version;
		wp_enqueue_style(
			'kingmailerco_smtp_admin_css',
			plugins_url('/css/admin.css', $this->plugin_file),
			array(),
			$version
		);
	}

	public function admin_js()
	{
		$script_version = defined('KINGMAILERCO_SMTP_PLUGIN_VER') ? KINGMAILERCO_SMTP_PLUGIN_VER : '0.4.0';
		wp_enqueue_script(
			'kingmailerco_smtp_admin_js',
			plugins_url('/js/admin.js', $this->plugin_file),
			array('jquery'),
			$script_version,
			false
		);
		wp_localize_script('kingmailerco_smtp_admin_js', 'kingmailerco_smtp_admin_js_ajax', array(
			'ajax_url'   => admin_url('admin-ajax.php'),
			'ajax_nonce' => wp_create_nonce('kingmailer_nonce'),
		));
	}

	public function filter_plugin_actions($links)
	{
		$settings_link = '<a href="' . menu_page_url('kingmailer-smtp', false) . '">' . __('Settings', 'kingmailer-smtp') . '</a>';
		array_unshift($links, $settings_link);
		return $links;
	}

	public function options_page()
	{
		$active_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'email-log';
		if (!array_key_exists($active_tab, $this->tabs)) {
			$active_tab = 'email-log';
		}
		?>
		<div class="wrap km-wrap">
			<h1 class="screen-reader-text"><?php _e('King SMTP', 'kingmailer-smtp'); ?></h1>

			<div class="km-plugin-wrap">
<div class="km-tabs">
					<?php foreach ($this->tabs as $tab_key => $tab_label) : ?>
						<a href="?page=kingmailer-smtp&tab=<?php echo esc_attr($tab_key); ?>"
						   class="km-tab <?php echo $active_tab === $tab_key ? 'active' : ''; ?>">
							<?php echo esc_html($tab_label); ?>
						</a>
					<?php endforeach; ?>
				</div>

				<?php
				$tab_file = dirname(__FILE__) . '/tabs/' . $active_tab . '.php';
				if (file_exists($tab_file)) {
					include $tab_file;
				}
				?>
			</div>
		</div>
		<?php
	}

	public function admin_init()
	{
		$this->register_settings();
		add_action('admin_notices', array(&$this, 'admin_notices'));
	}

	public function register_settings()
	{
		register_setting('kingmailer-smtp', 'kingmailer-smtp', array(&$this, 'validation'));
	}

	public function validation($options)
	{
		if (!is_array($options)) return $options;

		// Merge with existing so saving one tab doesn't wipe other tabs' settings
		$existing = get_option('kingmailer-smtp', array());
		$options = array_merge($existing, $options);

		$api_key = isset($options['api_key']) ? trim($options['api_key']) : '';
		if (!empty($api_key)) {
			if (strpos($api_key, 'api:') === 0) {
				$api_key = substr($api_key, 4);
			}
			$options['api_key'] = $api_key;
		}

		foreach ($options as $key => $value) {
			if (is_string($value)) {
				$options[$key] = trim($value);
			}
		}

		$this->options = $options;
		return $options;
	}

	public function admin_notices()
	{
		$screen = get_current_screen();
		if (!current_user_can('manage_options') || $screen->id == $this->hook_suffix) return;

		$api_key = $this->get_option('api_key');
		if (empty($api_key)) {
			echo '<div id="kingmailer-warning" class="notice notice-warning is-dismissible"><p>';
			printf(
				__('King SMTP is not configured yet. <a href="%s">Set up your email provider</a> to start sending.', 'kingmailer-smtp'),
				menu_page_url('kingmailer-smtp', false)
			);
			echo '</p></div>';
		}
	}

	public function ajax_send_test()
	{
		nocache_headers();
		header('Content-Type: application/json');

		if (!current_user_can('manage_options') || !wp_verify_nonce($_REQUEST['_wpnonce'], 'kingmailer_nonce')) {
			die(json_encode(array('success' => false, 'error' => 'Unauthorized')));
		}

		$to = isset($_POST['to']) ? sanitize_email($_POST['to']) : get_option('admin_email');
		if (empty($to)) $to = get_option('admin_email');

		$result = wp_mail(
			$to,
			'King SMTP Test Email',
			"This is a test email from your King SMTP plugin.\n\nIf you received this, your email delivery is working correctly.",
			array('Content-Type: text/plain')
		);

		die(json_encode(array(
			'success' => $result,
			'message' => $result ? 'Test email sent to ' . esc_html($to) : 'Failed to send test email.',
		)));
	}

	public function ajax_resend_email()
	{
		nocache_headers();
		header('Content-Type: application/json');

		if (!current_user_can('manage_options') || !wp_verify_nonce($_REQUEST['_wpnonce'], 'kingmailer_nonce')) {
			die(json_encode(array('success' => false, 'error' => 'Unauthorized')));
		}

		$id = intval($_POST['id']);
		if (!$id) die(json_encode(array('success' => false, 'error' => 'Invalid ID')));

		global $wpdb;
		$table = $wpdb->prefix . 'kingmailer_log';
		$row = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id));

		if (!$row) die(json_encode(array('success' => false, 'error' => 'Email not found')));

		$result = wp_mail($row->to_email, $row->subject, $row->message);

		die(json_encode(array(
			'success' => $result,
			'message' => $result ? 'Resent successfully.' : 'Resend failed.',
		)));
	}

	public function ajax_delete_log()
	{
		nocache_headers();
		header('Content-Type: application/json');

		if (!current_user_can('manage_options') || !wp_verify_nonce($_REQUEST['_wpnonce'], 'kingmailer_nonce')) {
			die(json_encode(array('success' => false, 'error' => 'Unauthorized')));
		}

		$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

		global $wpdb;
		$table = $wpdb->prefix . 'kingmailer_log';

		if ($id === -1) {
			$wpdb->query("TRUNCATE TABLE $table");
			die(json_encode(array('success' => true, 'message' => 'All logs cleared.')));
		}

		if (!$id) die(json_encode(array('success' => false, 'error' => 'Invalid ID')));
		$wpdb->delete($table, array('id' => $id), array('%d'));
		die(json_encode(array('success' => true)));
	}

	public function ajax_blacklist_check()
	{
		nocache_headers();
		header('Content-Type: application/json');

		if (!current_user_can('manage_options') || !wp_verify_nonce($_REQUEST['_wpnonce'], 'kingmailer_nonce')) {
			die(json_encode(array('success' => false, 'error' => 'Unauthorized')));
		}

		$input = isset($_POST['ip']) ? sanitize_text_field($_POST['ip']) : '';
		if (empty($input)) {
			die(json_encode(array('success' => false, 'error' => 'Please enter an IP address or domain name.')));
		}

		// If it's a domain, resolve it to an IP
		if (!filter_var($input, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
			$resolved = gethostbyname($input);
			if ($resolved === $input || !filter_var($resolved, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
				die(json_encode(array('success' => false, 'error' => 'Could not resolve "' . esc_html($input) . '" to an IP address.')));
			}
			$ip = $resolved;
		} else {
			$ip = $input;
		}

		$dnsbls = array(
			'zen.spamhaus.org'        => 'Spamhaus ZEN',
			'bl.spamcop.net'          => 'SpamCop',
			'dnsbl.sorbs.net'         => 'SORBS',
			'b.barracudacentral.org'  => 'Barracuda',
			'dnsbl-1.uceprotect.net'  => 'UCEProtect L1',
			'psbl.surriel.com'        => 'PSBL',
			'dnsbl.abuse.ch'          => 'abuse.ch',
		);

		$reversed = implode('.', array_reverse(explode('.', $ip)));
		$results  = array();
		$listed   = 0;

		foreach ($dnsbls as $dnsbl => $label) {
			$lookup   = $reversed . '.' . $dnsbl;
			$resolved = gethostbyname($lookup);

			if ($resolved === $lookup) {
				// Did not resolve — not listed
				$is_listed = false;
				$response  = '';
				$note      = '';
			} elseif (substr($resolved, 0, 8) === '127.255.') {
				// Query refused / unlicensed — treat as unknown, not as listed
				$is_listed = false;
				$response  = '';
				$note      = 'query-refused';
			} else {
				$is_listed = true;
				$response  = $resolved;
				$note      = '';
				$listed++;
			}

			$results[] = array(
				'list'     => $label,
				'listed'   => $is_listed,
				'response' => $response,
				'note'     => $note,
			);
		}

		die(json_encode(array(
			'success' => true,
			'ip'      => $ip,
			'input'   => $input,
			'listed'  => $listed,
			'total'   => count($dnsbls),
			'results' => $results,
		)));
	}

}
