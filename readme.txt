=== Consent Studio CMP ===
Contributors: vallonic
Tags: consent, gdpr, cookie, privacy, compliance
Requires at least: 5.2
Tested up to: 6.7
Requires PHP: 7.2
Stable tag: 2.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

European-owned Consent Management Platform with Google Consent Mode v2 integration. Configure consent banners, cookie categories, and compliance settings.

== Description ==

Consent Studio CMP is a professional WordPress plugin for integrating your website with the Consent Studio Consent Management Platform. Built in the Netherlands with 100% European-owned infrastructure, ensuring full GDPR compliance.

= Key Features =

* **Follows your dashboard** - Loads exactly the installation code your Consent Studio dashboard shows for this domain, including IAB TCF and Launcher
* **Google Consent Mode v2** - Full support for Google's latest consent framework
* **GTM Integration** - Seamless Google Tag Manager integration
* **European Infrastructure** - All data stored and processed within the EU
* **Debug Mode** - Easy troubleshooting with browser console logging
* **Regional Defaults** - Configure different consent defaults by region
* **Professional Support** - Dedicated European team
* **Cookie scanner** - Automatically check your website for cookies and similar tracking technologies, without spikes in GA4

= Why Consent Studio? =

* 🇪🇺 100% European-owned infrastructure
* 🇳🇱 Built in the Netherlands
* 🔒 GDPR compliant by design
* 💰 Transparent pricing
* 📊 Unlimited views, pages, and sessions
* 🎨 Fully customizable consent banners
* 🌍 Geotargeting support
* 📈 Detailed consent statistics

= Requirements =

An active Consent Studio subscription is required to use this plugin. Visit [consent.studio](https://consent.studio) to get started.

= Getting Started =

1. Sign up at [consent.studio](https://consent.studio)
2. Register the domain for which the use of Consent Studio is intended
2. Install and activate this WordPress plugin
3. Answer the questions in the installation guide in your dashboard; the plugin picks up the result by itself
4. Customize your consent banner behaviour, styling and more in the Consent Studio dashboard

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/consent-studio-wordpress-plugin` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Navigate to Settings > Consent Studio to configure the plugin.
4. Visit [consent.studio](https://consent.studio) to customize your consent banner and manage your settings.

== Frequently Asked Questions ==

= Do I need a Consent Studio account? =

Yes, an active Consent Studio subscription is required. The plugin integrates with the Consent Studio platform to provide consent management functionality.

= Where is my data stored? =

All data is stored and processed within the European Union on European-owned infrastructure, ensuring full GDPR compliance.

= Is Google Consent Mode v2 supported? =

Yes! The plugin includes full support for Google Consent Mode v2, including regional defaults and advanced configuration options.

= Can I customize the consent banner? =

Yes, you can fully customize your consent banner appearance, behavior, and translations through your Consent Studio dashboard at [consent.studio/app](https://consent.studio/app).

= Does this work with Google Tag Manager? =

Yes, the plugin includes built-in GTM integration. You can configure your GTM container ID in the plugin settings.

= How do I get support? =

Contact our support team at support@consent.studio or visit [learn.consent.studio](https://learn.consent.studio) for documentation.

= Does the plugin follow the settings in my dashboard? =

Yes, from version 2.0. The plugin loads the installation code that the installation guide in your Consent Studio dashboard shows for this domain: the consent banner or Launcher, Google Consent Mode defaults, and the IAB TCF script when IAB TCF is on. It checks for changes twice a day, and the Refresh now button under Settings > Consent Studio checks at once.

= I used the Google Consent Mode or GTM settings in version 1. What happens on update? =

Nothing changes on your site. If you changed those settings, the plugin keeps using them until you switch to the dashboard settings under Settings > Consent Studio. Set the same Google Tag Manager container and consent settings in the installation guide in your dashboard first.

== External services ==

This plugin relies on the Consent Studio service, operated by Vallonic B.V. in the Netherlands.

* **Installation code.** On activation, on update, when you save the settings, when you press Refresh now, and twice a day, your WordPress server requests `https://consent.studio/api/v1/public/site/{your-domain}/install.json`. The request contains only your domain. The answer is the installation code for that domain, which the plugin stores and prints in your pages' head.
* **Consent banner.** The installation code loads the consent banner (or Launcher) from consent.studio in your visitors' browsers. Visitors' consent choices are sent to Consent Studio to keep a record of consent for you.

Terms: [consent.studio/terms](https://consent.studio/terms). Privacy policy: [consent.studio/privacy](https://consent.studio/privacy).

== Screenshots ==

1. General settings page with debug mode options
2. Google Consent Mode v2 configuration
3. GTM integration settings
4. Consent banner example

== Changelog ==

= 2.0.0 =
* The plugin now loads the installation code from your Consent Studio dashboard, so it always matches the installation guide there
* IAB TCF: the IAB script is placed first on IAB TCF domains
* Launcher: domains whose installation guide is set to Launcher load Launcher instead of the consent banner
* New Consent Studio domain setting, for sites that run under another domain than the one registered (such as staging)
* Sites with their own Google Consent Mode or GTM settings from version 1 keep them until they switch
* Fixed the consent banner not loading when Google Consent Mode was switched off in the plugin
* Registers with the WP Consent API
* Admin images are now bundled with the plugin

= 1.0.0 =
* Initial release
* Google Consent Mode v2 support
* GTM integration
* Regional consent defaults
* Debug mode for development
* European infrastructure

== Upgrade Notice ==

= 2.0.0 =
Loads the installation code from your Consent Studio dashboard, with IAB TCF and Launcher support. Sites with their own Google Consent Mode or GTM settings keep them until they switch.

= 1.0.0 =
Initial release of Consent Studio CMP plugin.

== Privacy Policy ==

This plugin connects to the Consent Studio service (consent.studio) to load and display consent banners. When users interact with the consent banner, their consent choices are stored locally in their browser and may be transmitted to the Consent Studio service for statistics and compliance purposes.

For more information, please review our privacy policy at [consent.studio/privacy](https://consent.studio/privacy).
