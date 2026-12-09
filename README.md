# Consent Studio CMP

🇳🇱 Built in the Netherlands | 🇪🇺 100% European-owned infrastructure

WordPress plugin for [Consent Studio](https://consent.studio), a Google Certified CMP Partner. It adds the Consent Studio consent banner (or Launcher) to a WordPress site, exactly as the installation guide in the Consent Studio dashboard sets it up.

## How it works

Since 2.0 the plugin does not build the installation code itself. It fetches the code the dashboard's installation guide shows for the domain, so IAB TCF, Launcher, Google Consent Mode and Google Tag Manager follow the dashboard without a plugin update.

- **Endpoint:** `https://consent.studio/api/v1/public/site/{domain}/install.json` (public, cached at the edge). The response carries `version`, `target` (`web_cmp` or `launcher`) and `html`.
- **When:** on activation, on update, when the settings are saved, from the **Refresh now** button, and twice a day by WP-Cron. Never while a visitor's page is being built.
- **Storage:** the last good copy is kept in the `consent_studio_cmp_snippet` option. A failed fetch keeps it; with none stored yet, the plugin prints a built-in loader so the banner still appears.
- **Output:** printed at `wp_head` priority `-999999`, before Site Kit and nearly all other plugins.
- **Domain:** this site's host by default. The optional **Consent Studio domain** setting covers staging sites and multisite subdomains that run under another domain than the one registered.
- **WP Consent API:** the plugin registers itself with it.

### Upgrading from 1.x

Sites that changed the Google Consent Mode or GTM settings in 1.x keep them (legacy mode) and see a notice asking them to move those settings to the dashboard and then press **Switch to dashboard settings**. Sites on the 1.x defaults switch to the dashboard's code straight away.

## Installation

1. Register the domain at [consent.studio](https://consent.studio) and answer the questions in its installation guide.
2. Upload the `consent-studio-cmp` folder to `/wp-content/plugins/` and activate the plugin.
3. Check **Settings → Consent Studio**: it shows the domain, whether the consent banner or Launcher is loaded, and when the code was last fetched.

## Development

- Requires WordPress 5.2 and PHP 7.2. No typed properties, `match` or other syntax newer than 7.2.
- For a local or staging Consent Studio, point the plugin elsewhere with the `consent_studio_cmp_snippet_url` filter.
- `Version` in `plugin.php`, `CONSENT_STUDIO_CMP_VERSION` and `Stable tag` in `readme.txt` must match.

## Support

- **Live chat** in your [Consent Studio dashboard](https://consent.studio/app)
- **Email:** support@consent.studio (English and Dutch)
- **Documentation:** [learn.consent.studio](https://learn.consent.studio)

## Changelog

See `readme.txt`.

## License

GPL-2.0-or-later. Copyright © 2025 Vallonic B.V. See [LICENSE](LICENSE).

The settings page bundles [Phosphor Icons](https://phosphoricons.com) (MIT).

By using this plugin and the Consent Studio service, you agree to the [Consent Studio Terms and Conditions](https://consent.studio/legal/terms).
