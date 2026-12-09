=== Consent Studio CMP ===
Contributors: vallonic
Tags: consent, gdpr, cookie, privacy, compliance
Requires at least: 5.2
Tested up to: 7.1
Requires PHP: 7.2
Stable tag: 2.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds the Consent Studio consent banner (or Launcher) to your WordPress site, exactly as the installation guide in your dashboard sets it up.

== Description ==

Consent Studio CMP is a professional WordPress plugin for integrating your website with the Consent Studio Consent Management Platform. Built in the Netherlands with 100% European-owned infrastructure, ensuring full GDPR compliance.

= Key Features =

* **Follows your dashboard** - Loads exactly the installation code your Consent Studio dashboard shows for this domain, including IAB TCF and Launcher. Change a setting in the dashboard and the plugin picks it up, no plugin update needed
* **Loads first** - The installation code is placed at the top of the head, before Site Kit and most other plugins
* **Google Consent Mode v2** - The installation code sets the Google Consent Mode defaults before your Google tags load, and can load your Google Tag Manager container
* **WP Consent API** - Registers with the WP Consent API
* **European Infrastructure** - All data stored and processed within the EU
* **Professional Support** - Dedicated European team
* **Monitoring** - Scan the pages you choose for cookies and similar tracking technologies, without spikes in GA4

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
3. Install and activate this WordPress plugin
4. Answer the questions in the installation guide in your dashboard; the plugin picks up the result by itself
5. Customize your consent banner behaviour, styling and more in the Consent Studio dashboard

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/consent-studio-cmp` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Navigate to Settings > Consent Studio to check that the installation code was loaded. Use the Consent Studio domain setting only when this site runs under another domain than the one registered (such as staging).
4. Visit [consent.studio](https://consent.studio) to customize your consent banner and manage your settings.

== Frequently Asked Questions ==

= Do I need a Consent Studio account? =

Yes, an active Consent Studio subscription is required. The plugin integrates with the Consent Studio platform to provide consent management functionality.

= Where is my data stored? =

All data is stored and processed within the European Union on European-owned infrastructure, ensuring full GDPR compliance.

= Is Google Consent Mode v2 supported? =

Yes. The installation code from your dashboard sets the Google Consent Mode v2 defaults before your Google tags load.

= Can I customize the consent banner? =

Yes, you can fully customize your consent banner appearance, behavior, and translations through your Consent Studio dashboard at [consent.studio/app](https://consent.studio/app).

= Does this work with Google Tag Manager? =

Yes. Add your Google Tag Manager container in the installation guide in your dashboard and the plugin loads it with the installation code.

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

Terms: [consent.studio/legal/terms](https://consent.studio/legal/terms). Privacy policy: [consent.studio/legal/privacy](https://consent.studio/legal/privacy).

== Changelog ==

= 2.0.0 =
* The plugin now loads the installation code from your Consent Studio dashboard, so it always matches the installation guide there
* IAB TCF: the IAB script is placed first on IAB TCF domains
* Launcher: domains whose installation guide is set to Launcher load Launcher instead of the consent banner
* New Consent Studio domain setting, for sites that run under another domain than the one registered (such as staging)
* Sites with their own Google Consent Mode or GTM settings from version 1 keep them until they switch
* Fixed the consent banner not loading when Google Consent Mode was switched off in the plugin
* Registers with the WP Consent API
* Admin images and icons are now bundled with the plugin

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

== Third-party code ==

The settings page uses Phosphor Icons (https://phosphoricons.com), MIT licence, bundled with the plugin.

== Privacy Policy ==

This plugin connects to the Consent Studio service (consent.studio) to load and display consent banners. When users interact with the consent banner, their consent choices are stored locally in their browser and may be transmitted to the Consent Studio service for statistics and compliance purposes.

For more information, please review our privacy policy at [consent.studio/legal/privacy](https://consent.studio/legal/privacy).
