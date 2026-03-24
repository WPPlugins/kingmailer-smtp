<?php
namespace Kingmailer\Providers;

if (!defined('ABSPATH')) exit;

abstract class ProviderAbstract {

	protected $options;

	public function __construct() {
		$this->options = get_option('kingmailer-smtp', array());
	}

	/** Return the provider slug, e.g. 'kingsmtp' */
	abstract public function get_slug();

	/** Return the display name, e.g. 'KingSMTP' */
	abstract public function get_name();

	/** Render the settings fields HTML for the General tab */
	abstract public function render_settings();

	/**
	 * Send via this provider.
	 * @param \Kingmailer\MailCatcherInterface $mailer
	 * @return bool
	 */
	abstract public function send( $mailer );

	protected function get_option( $key, $default = '' ) {
		return isset( $this->options[ $key ] ) ? $this->options[ $key ] : $default;
	}
}
