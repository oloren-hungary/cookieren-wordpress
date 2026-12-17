=== Cookieren by Oloren ===
Contributors: oloren
Tags: cookie banner, consent, gdpr, consent mode, wp consent api
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.0
Stable tag: 1.1.0
License: GPLv2 or later

Cookieren cookie banner with Google Consent Mode v2 and WP Consent API support.

== Description ==

Loads the Cookieren cookie banner as the first script on every page. The banner texts, colours, services and rules are set in the Cookieren admin (https://cookieren.com/app).

WP Consent API: Cookieren registers as a consent management plugin of the WP Consent API (https://wordpress.org/plugins/wp-consent-api/). It sets the consent type (opt-in, or opt-out where the site's regional rules allow it) and passes every decision on: functional is always allowed, preferences follows the Functional category, statistics and statistics-anonymous follow Statistics, marketing follows Marketing. Plugins that read the WP Consent API, such as Site Kit by Google and WooCommerce, follow the visitor's choice. Google Consent Mode v2 defaults are set by the banner itself, as the first script on the page, before any Google tag.

Shortcodes:

* [cookieren] the cookie declaration, always up to date, in the language of the page
* [cookieren type="services" toggles="1"] the services with switches
* [cookieren_settings]Cookie settings[/cookieren_settings] a link that reopens the banner

== Installation ==

1. Plugins, Add New, Upload Plugin: choose the downloaded cookieren.zip, Install Now, Activate.
2. The site ID is already filled in. You can check it under Settings, Cookieren.

Recommended: install and activate the WP Consent API plugin as well.

Load Cookieren only once: if it already runs through Google Tag Manager, do not activate this plugin.

== Changelog ==

= 1.1.0 =
* WP Consent API: registration, consent type and every decision passed on to other plugins.
* The settings page shows whether the WP Consent API is active.

= 1.0.0 =
* First version.
