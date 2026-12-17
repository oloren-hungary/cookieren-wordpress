<?php
/**
 * Plugin Name: Cookieren by Oloren
 * Plugin URI: https://cookieren.com
 * Description: Cookieren cookie banner, Google Consent Mode v2 and the WP Consent API. Loads the banner first on every page, passes every decision on to the WP Consent API, adds the [cookieren] shortcode for the cookie declaration.
 * Version: 1.1.0
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Author: Oloren Kft.
 * Author URI: https://oloren.hu
 * License: GPLv2 or later
 * Text Domain: cookieren
 */

if (!defined('ABSPATH')) {
    exit;
}

define('COOKIEREN_SERVER', 'https://cookieren.com');
define('COOKIEREN_DEFAULT_SITE', '');
define('COOKIEREN_VERSION', '1.1.0');

/** The site ID set on the settings page, or the one this copy of the plugin was downloaded with. */
function cookieren_site_id()
{
    $id = get_option('cookieren_site_id', COOKIEREN_DEFAULT_SITE);
    return preg_match('/^[a-z0-9]{6,20}$/', (string) $id) ? $id : '';
}

function cookieren_text($key)
{
    $lang = substr(function_exists('get_user_locale') ? get_user_locale() : get_locale(), 0, 2);
    $t = array(
        'hu' => array(
            'menu' => 'Cookieren',
            'title' => 'Cookieren süti banner',
            'site' => 'Webhely azonosító',
            'help' => 'A Cookieren adminban, a webhely Telepítés fülén találod. Ha ezt a bővítményt onnan töltötted le, már ki van töltve.',
            'on' => 'A banner minden oldalon betöltődik, minden más script előtt.',
            'off' => 'Adj meg egy webhely azonosítót, különben a banner nem jelenik meg.',
            'gtm' => 'Ha a Cookierent Google Tag Managerrel is betöltöd, ezt a bővítményt kapcsold ki: egy oldalon csak egyszer szabad betölteni.',
            'short' => 'Süti nyilatkozat az adatkezelési oldalra: írd be ezt a rövid kódot egy oldalba vagy bejegyzésbe:',
            'link' => 'Link a süti beállítások újranyitásához (például a láblécbe):',
            'admin' => 'Banner beállításai a Cookieren adminban',
            'save' => 'Mentés',
            'bad' => 'A webhely azonosító csak kisbetűket és számokat tartalmazhat (6 és 20 karakter között).',
            'api' => 'A döntések a WP Consent API-n keresztül a többi bővítményhez is eljutnak (Site Kit, WooCommerce és mások).',
            'api_missing' => 'Telepítsd a WP Consent API bővítményt is, hogy a többi bővítmény (például a Site Kit) a látogató döntését kövesse.',
            'api_install' => 'WP Consent API telepítése',
        ),
        'de' => array(
            'menu' => 'Cookieren',
            'title' => 'Cookieren Cookie-Banner',
            'site' => 'Website-ID',
            'help' => 'Du findest sie im Cookieren-Admin auf dem Tab Installation der Website. Wenn du dieses Plugin dort heruntergeladen hast, ist sie bereits eingetragen.',
            'on' => 'Das Banner wird auf jeder Seite vor allen anderen Skripten geladen.',
            'off' => 'Gib eine Website-ID ein, sonst erscheint das Banner nicht.',
            'gtm' => 'Wenn du Cookieren auch über den Google Tag Manager lädst, deaktiviere dieses Plugin: Es darf pro Seite nur einmal geladen werden.',
            'short' => 'Cookie-Erklärung für die Datenschutzseite: füge diesen Shortcode in eine Seite oder einen Beitrag ein:',
            'link' => 'Link zum erneuten Öffnen der Cookie-Einstellungen (zum Beispiel im Footer):',
            'admin' => 'Banner-Einstellungen im Cookieren-Admin',
            'save' => 'Speichern',
            'bad' => 'Die Website-ID darf nur Kleinbuchstaben und Ziffern enthalten (6 bis 20 Zeichen).',
            'api' => 'Die Entscheidungen gehen über die WP Consent API auch an andere Plugins (Site Kit, WooCommerce und andere).',
            'api_missing' => 'Installiere auch das Plugin WP Consent API, damit andere Plugins (zum Beispiel Site Kit) der Entscheidung des Besuchers folgen.',
            'api_install' => 'WP Consent API installieren',
        ),
        'en' => array(
            'menu' => 'Cookieren',
            'title' => 'Cookieren cookie banner',
            'site' => 'Site ID',
            'help' => 'You find it in the Cookieren admin, on the Installation tab of the website. If you downloaded this plugin there, it is already filled in.',
            'on' => 'The banner loads on every page, before every other script.',
            'off' => 'Enter a site ID, otherwise the banner does not appear.',
            'gtm' => 'If you also load Cookieren through Google Tag Manager, deactivate this plugin: it must be loaded only once on a page.',
            'short' => 'Cookie declaration for your privacy page: put this shortcode into a page or post:',
            'link' => 'Link that reopens the cookie settings (for example in the footer):',
            'admin' => 'Banner settings in the Cookieren admin',
            'save' => 'Save',
            'bad' => 'The site ID may only contain lowercase letters and digits (6 to 20 characters).',
            'api' => 'Every decision is passed on to other plugins (Site Kit, WooCommerce and others) through the WP Consent API.',
            'api_missing' => 'Install the WP Consent API plugin as well, so other plugins (for example Site Kit) follow the visitor\'s choice.',
            'api_install' => 'Install WP Consent API',
        ),
    );
    $set = isset($t[$lang]) ? $t[$lang] : $t['en'];
    return $set[$key];
}

/* The banner script, first thing in <head>. The data attributes keep caching and optimizer plugins from delaying it. */
add_action('wp_head', function () {
    $id = cookieren_site_id();
    if ($id === '' || is_admin()) {
        return;
    }
    $skip = 'data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" data-pagespeed-no-defer nowprocket';
    // tells the banner that it runs on WordPress: it sets the WP Consent API consent type and passes on every decision
    echo '<script ' . $skip . '>window.CookierenWP=' . wp_json_encode(array('plugin' => COOKIEREN_VERSION, 'consentApi' => cookieren_consent_api_active())) . ';</script>' . "\n";
    echo '<script src="' . esc_url(COOKIEREN_SERVER . '/s/' . $id . '.js') . '" ' . $skip . '></script>' . "\n";
}, -1000);

/* ---------- WP Consent API (https://wordpress.org/plugins/wp-consent-api/) ---------- */

function cookieren_consent_api_active()
{
    return function_exists('wp_has_consent');
}

/* Registers Cookieren as a consent management plugin that sets consent through the WP Consent API. */
add_filter('wp_consent_api_registered_' . plugin_basename(__FILE__), '__return_true');

/*
 * The consent type before the banner script decides it per visitor region: opt-in (nothing is allowed until the visitor
 * agrees). The banner overwrites window.wp_consent_type in the browser (optin, or optout where the site's rules allow).
 */
add_filter('wp_get_consent_type', function ($type) {
    return cookieren_site_id() !== '' ? 'optin' : $type;
}, 20);

/* Cookieren's own cookie in the WP Consent API cookie list */
add_action('init', function () {
    if (function_exists('wp_add_cookie_info')) {
        wp_add_cookie_info('cookieren_consent', 'Cookieren', 'functional', '180 days', 'Stores the visitor\'s cookie choice and its consent ID.', 'Consent ID, choice, date');
    }
});

/* [cookieren] or [cookieren type="services" toggles="1"]: the always up to date cookie declaration */
add_shortcode('cookieren', function ($atts) {
    $a = shortcode_atts(array('type' => '', 'toggles' => '', 'service' => '', 'layout' => ''), $atts, 'cookieren');
    $id = cookieren_site_id();
    if ($id === '') {
        return '';
    }
    $attr = '';
    foreach (array('type', 'toggles', 'service', 'layout') as $k) {
        if ($a[$k] !== '') {
            $attr .= ' data-' . $k . '="' . esc_attr($a[$k]) . '"';
        }
    }
    return '<div id="cookieren-declaration"></div><script src="' . esc_url(COOKIEREN_SERVER . '/d/' . $id . '.js') . '"' . $attr . ' data-cfasync="false" data-no-optimize="1"></script>';
});

/* [cookieren_settings]Cookie settings[/cookieren_settings]: a link that reopens the banner */
add_shortcode('cookieren_settings', function ($atts, $content = '') {
    $text = $content !== '' ? $content : cookieren_text('title');
    return '<a href="#cookie-settings">' . esc_html($text) . '</a>';
});

add_action('admin_init', function () {
    register_setting('cookieren', 'cookieren_site_id', array(
        'type' => 'string',
        'default' => COOKIEREN_DEFAULT_SITE,
        'sanitize_callback' => function ($v) {
            $v = strtolower(trim((string) $v));
            if ($v !== '' && !preg_match('/^[a-z0-9]{6,20}$/', $v)) {
                add_settings_error('cookieren_site_id', 'cookieren_bad', cookieren_text('bad'));
                return get_option('cookieren_site_id', COOKIEREN_DEFAULT_SITE);
            }
            return $v;
        },
    ));
});

add_action('admin_menu', function () {
    add_options_page(cookieren_text('title'), cookieren_text('menu'), 'manage_options', 'cookieren', 'cookieren_settings_page');
});

add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=cookieren')) . '">' . esc_html(cookieren_text('menu')) . '</a>');
    return $links;
});

function cookieren_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $id = cookieren_site_id();
    echo '<div class="wrap"><h1>' . esc_html(cookieren_text('title')) . '</h1>';
    settings_errors('cookieren_site_id');
    echo '<div class="notice ' . ($id !== '' ? 'notice-success' : 'notice-warning') . ' inline"><p>' . esc_html(cookieren_text($id !== '' ? 'on' : 'off')) . '</p></div>';
    echo '<form method="post" action="options.php">';
    settings_fields('cookieren');
    echo '<table class="form-table" role="presentation"><tr><th scope="row"><label for="cookieren_site_id">' . esc_html(cookieren_text('site')) . '</label></th><td>';
    echo '<input name="cookieren_site_id" id="cookieren_site_id" type="text" class="regular-text code" value="' . esc_attr($id) . '" pattern="[a-z0-9]{6,20}">';
    echo '<p class="description">' . esc_html(cookieren_text('help')) . '</p></td></tr></table>';
    submit_button(cookieren_text('save'));
    echo '</form>';
    if (cookieren_consent_api_active()) {
        echo '<div class="notice notice-success inline"><p>WP Consent API: ' . esc_html(cookieren_text('api')) . '</p></div>';
    } else {
        $install = admin_url('plugin-install.php?s=wp-consent-api&tab=search&type=term');
        echo '<div class="notice notice-warning inline"><p>' . esc_html(cookieren_text('api_missing')) . ' <a href="' . esc_url($install) . '">' . esc_html(cookieren_text('api_install')) . '</a></p></div>';
    }
    echo '<p>' . esc_html(cookieren_text('short')) . ' <code>[cookieren]</code></p>';
    echo '<p>' . esc_html(cookieren_text('link')) . ' <code>[cookieren_settings]</code></p>';
    echo '<p><em>' . esc_html(cookieren_text('gtm')) . '</em></p>';
    echo '<p><a class="button" href="' . esc_url(COOKIEREN_SERVER . '/app') . '" target="_blank" rel="noopener">' . esc_html(cookieren_text('admin')) . '</a></p>';
    echo '</div>';
}

register_uninstall_hook(__FILE__, 'cookieren_uninstall');
function cookieren_uninstall()
{
    delete_option('cookieren_site_id');
}
