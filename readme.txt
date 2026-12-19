King SMTP - Email Log & Delivery
================================

Contributors: kingmailer, chandersbs, krishnamoniz
Tags: bitcoin smtp, email log, wordpress smtp, gmail smtp, sendgrid smtp
Requires at least: 3.3
Tested up to: 7.2
Stable tag: 0.5.0
License: GPLv2 or later

Free SMTP and Email Log plugin for WordPress. Connect any SMTP provider, log every email, get failure alerts. Bitcoin SMTP.

== Description ==

King SMTP is a free WordPress SMTP and Email Log plugin. No Pro version, no paywalls — everything is included for free.

Connect WordPress to any SMTP provider or use the built-in KingSMTP integration. Every email your site sends gets logged, searchable, and can be resent with one click.

**What this plugin does:**

* Connects to any SMTP provider — Gmail, Outlook, SendGrid, Mailgun, or your own server
* Built-in KingSMTP support — send via HTTP API, works even when port 25 is blocked
* Email Log — every sent email is logged with status, recipient, subject and error details
* Search, filter and resend emails directly from your WordPress dashboard
* Failure Alerts — get an email notification when a delivery fails
* Works with WooCommerce, Gravity Forms, Contact Form 7, WPForms, and any plugin that uses wp_mail
* TLS encrypted delivery

**Everything is free. No Pro version.**

Features like Email Log and Failure Alerts are locked behind a paid upgrade in other plugins. In King SMTP they are included for free.

**Optional: KingSMTP provider**

KingSMTP is a transactional email service built and maintained since 2017. It supports both SMTP and HTTP API delivery, so it works even when your hosting provider blocks port 25 (common on shared hosting, DigitalOcean, AWS). [Buy SMTP with Bitcoin](https://kingsmtp.com/). No KYC required.


== Installation ==
Starting with Kingmailer WordPress SMTP consists of just two steps: installing and setting up the plugin. Kingmailer WordPress SMTP is designed to work with the wp_mail functionality and will relay all emails.

### INSTALL KINGMAILER WORDPRESS SMTP FROM WITHIN WORDPRESS

1. Visit the plugins page within your dashboard and select ‘Add New’;
1. Search for ‘Kingmailer WordPress SMTP’;
1. Activate Kingmailer WordPress SMTP from your Plugins page;
1. Go to ‘after activation’ below.

### INSTALL KINGMAILER WORDPRESS SMTP MANUALLY

1. Upload the ‘kingmailer-smtp’ folder to the /wp-content/plugins/ directory;
1. Activate the Kingmailer WordPress SMTP plugin through the ‘Plugins’ menu in WordPress;
1. Go to ‘after activation’ below.

### AFTER ACTIVATION

1. You should see Settings button;
1. Go through the settings page and set up the plugin for your site;
1. You’re done!

== Frequently Asked Questions ==

= Do I need a KingSMTP account? =

No. You can use any SMTP provider (Gmail, Outlook, your own server, etc.). A KingSMTP account is optional.

= Is the Email Log really free? =

Yes. No Pro version needed.

= Which plugins are compatible? =

Any plugin that uses wp_mail — WooCommerce, Gravity Forms, Contact Form 7, WPForms, Elementor Forms, and more.

= Does it work when port 25 is blocked? =

Yes, if you use KingSMTP — it sends via HTTP API instead of SMTP.

= Is the connection encrypted? =

Yes. TLS encrypted delivery.

= How do I get support? =

Email wordpress@kingsmtp.com or reach us on Telegram at @KingSMTPcom.

== Screenshots ==

1. Configuration options for using the Kingmailer HTTP API


== Changelog ==

= 0.5.0 (2026-12-19) =
* Tested with WordPress 7.2.
* Fix: emails sent from WP-CLI (for example WP-Cron run from the command line) were not delivered.
* Fix: removed PHP 8.2+ deprecation notices about dynamic properties.
* Fix: removed the "class-phpmailer.php is deprecated" notice.
* Fix: translations no longer load too early (notice in WordPress 6.7+).

= 0.4.9 (2026-08-03) =
* Fix: Reply-To header was not passed to the API, so replies went to the From address instead. Reply-To is now sent correctly.

= 0.4.3 (2026-03-25) =
* New: View details page per email in Email Log (body preview, error details)
* New: Error reason included in failure alert emails

= 0.4.2 (2026-03-25) =
* New: From column added to Email Log

= 0.4.1 (2026-03-24) =
* Fix: Prevent failure alert email loop when delivery fails
* Fix: API timeout capped at 10s to prevent PHP execution time crash

= 0.4.0 (2026-03-23) =
* New: Tabbed admin interface (General, Email Log, Alerts, Test Email, Settings)
* New: Email Log — all sent emails logged with status, search, filter, resend and delete
* New: Failure Alerts — email notification when delivery fails
* New: Multi-provider support — SMTP and KingSMTP selectable from General tab
* New: Safe upgrade routine — existing settings are never lost on update
* Improved: Test Email tab with custom recipient input

= 0.3.15 =
* Maintenance release

0.3.10 (2022-06-12)
* Tested with new WP version

0.3.09 (2021-07-31)
* Tested with new WP version

0.3.08 (2021-02-06)
* Attachment fix

= 0.3.07 (2020-12-12)::
* Remove SMTP functionality

= 0.3.0 (2020-11-28):
* Add SMTP functionality

= 0.2 (2020-11-22): =
* Updated text

= 0.1 (2020-10-17): =
* Initial Release
