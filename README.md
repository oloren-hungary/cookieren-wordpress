# Cookieren for WordPress

The WordPress plugin of [Cookieren](https://cookieren.com), a consent management platform with Google Consent Mode v2.

## What it does

- Loads the Cookieren banner as the first script in `<head>`, before any Google tag. The banner sets the Consent Mode v2 defaults (all denied) and sends an update on every choice.
- Integrates with the [WP Consent API](https://wordpress.org/plugins/wp-consent-api/):
  - registers as a consent management plugin (`wp_consent_api_registered_{plugin}`),
  - sets the consent type (`optin`, or `optout` where the site's regional rules allow it) through the `wp_get_consent_type` filter and `window.wp_consent_type`,
  - passes every decision on with `wp_set_consent()`.
- Adds the `[cookieren]` shortcode (cookie declaration) and `[cookieren_settings]` (a link that reopens the banner).

## Category mapping

| WP Consent API category | Cookieren category |
|---|---|
| functional | always allowed (strictly necessary) |
| preferences | Functional |
| statistics, statistics-anonymous | Statistics |
| marketing | Marketing |

Plugins that read the WP Consent API, such as Site Kit by Google and WooCommerce, follow the visitor's choice.

## Installation

1. Install and activate the WP Consent API plugin.
2. In the Cookieren admin open the website, Installation, WordPress, and download `cookieren.zip` (the site ID is already filled in). Or upload this plugin and enter the site ID under Settings, Cookieren.
3. Activate the plugin. The settings page shows whether the WP Consent API connection is active.

Load Cookieren only once per page: if it already runs through Google Tag Manager, do not activate this plugin.

## Test site

https://cmpwp.devoren.hu

## License

GPLv2 or later.
