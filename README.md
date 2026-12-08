# Consent Studio CMP

🇳🇱 Built in the Netherlands | 🇪🇺 100% European-owned infrastructure

Professional plugin for [Consent Studio CMP](https://consent.studio) - a Certified CMP Partner with Google.

## Features

### ✅ Complete WordPress Integration
- **Google Consent Mode v2** - Full configuration through WordPress admin
- **Regional Consent Defaults** - Override consent states for specific countries
- **GTM Integration** - Optional auto-injection of Google Tag Manager
- **Clean Admin Interface** - Modern, WordPress-native settings page
- **Early Script Loading** - Loads before Site Kit and most other plugins (priority -999999)
- **Permission-Based Access** - Settings page protected by `manage_options` capability

### ✅ Google Consent Mode Configuration
Configure all Google Consent Mode v2 settings directly in WordPress:
- Enable/disable Google Consent Mode
- Wait for update time (milliseconds)
- Ads data redaction
- URL passthrough
- All 7 consent states:
  - ad_storage
  - ad_user_data
  - ad_personalization
  - analytics_storage
  - functionality_storage
  - personalization_storage
  - security_storage

### ✅ Regional Defaults
Override global consent defaults for specific regions using ISO 3166-1 alpha-2 country codes (e.g., US, CA, GB).

### ✅ Developer Features
- **Cookie Scanner Bypass** - Automatically enabled for `#cs-scan` hash
- **Debug Mode** - Console logging for development and troubleshooting
- **Professional Code Structure** - OOP design with PSR-4 autoloading
- **WordPress Coding Standards** - Clean, maintainable codebase

## Installation

1. Upload the `consent-studio-cmp` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings → Consent Studio to configure

## Configuration

### Getting Started

1. **Subscribe to Consent Studio** - An active subscription is required at [consent.studio](https://consent.studio)
2. **Configure Your Banner** - Manage consent banners and cookie categories at [consent.studio/app](https://consent.studio/app)
3. **Configure WordPress Settings** - Go to Settings → Consent Studio in your WordPress admin

### Settings

#### General Tab
- **Debug Mode** - Enable console logging for development

#### Google Consent Mode Tab
- **Enable/Disable** - Toggle Google Consent Mode v2
- **Wait Time** - Configure update delay (default: 500ms)
- **Ads Data Redaction** - Redact ads data when consent is denied
- **URL Passthrough** - Pass parameters through URLs when cookies unavailable
- **Default Consent States** - Configure all 7 consent signals
- **Regional Defaults** - Override consent states by country

#### GTM Integration Tab
- **Container ID** - Your Google Tag Manager container (GTM-XXXXXXX)
- **Auto-inject** - Automatically load GTM script after Consent Studio

## Subscription Required

An account on [consent.studio](https://consent.studio) is required to use this plugin.

### Pricing
**Only €7/month** with unlimited pages and features

### Highlights
* 🇳🇱 Built in the Netherlands
* 🇪🇺 100% European-owned infrastructure
* 💰 One easy and affordable plan
* 📄 Unlimited pages
* 🔍 Daily cookie scan of your website
* 📚 Extensive database of commonly used cookies with purpose explanations
* 👥 Collaborate with colleagues
* 📊 Statistics and analytics
* 🌍 Geotargeting capabilities
* 📝 Consent log with 1-year retention
* ✅ Google Certified CMP Partner

## Technical Details

### Script Loading Priority
The Consent Studio script loads at `wp_head` priority **-999999**, ensuring it loads:
- Before Google Site Kit
- Before Google Tag Manager (if not using auto-inject)
- Before nearly all other WordPress plugins
- As early as possible in the `<head>` section

### Output Format
The plugin generates the same output as the official Consent Studio snippet, with all settings configurable through the WordPress admin:

```javascript
window.bakery = {
  googleConsentMode: { ... },
  debug: false
}
```

### Domain Detection
The plugin automatically detects your WordPress domain and loads the appropriate `banner.js` script from Consent Studio's CDN.

### Cookie Scanner
The cookie scanner bypass (`#cs-scan`) is always enabled and cannot be disabled - this is required for Consent Studio's daily cookie scanning feature.

## Support

Need help? Contact us through:

* 💬 **Live Chat** - Available in your [Consent Studio dashboard](https://consent.studio/app)
* 📧 **Email** - support@consent.studio
* 📚 **Knowledge Base** - [intercom.help/consent-studio](https://intercom.help/consent-studio/en)

🇳🇱 **Dutch Support Available** - Our support is also available in Dutch (NL).

## Documentation

For more detailed documentation, visit:
* **Plugin Documentation** - [learn.consent.studio](https://learn.consent.studio)
* **Google Consent Mode Guide** - [learn.consent.studio/google-consent-mode](https://learn.consent.studio/google-consent-mode)
* **GTM Template** - [tagmanager.google.com/gallery/#/owners/vallonic/templates/consent-studio-gtm-template](https://tagmanager.google.com/gallery/#/owners/vallonic/templates/consent-studio-gtm-template)

## Changelog

### 1.0.0 - 2025-01-XX
**Major Release - Complete Plugin Rewrite**

* ✨ **New**: Complete admin interface for settings management
* ✨ **New**: Full Google Consent Mode v2 configuration
* ✨ **New**: Regional consent defaults support
* ✨ **New**: GTM integration with auto-injection
* ✨ **New**: Debug mode for developers
* ✨ **New**: Modern, clean admin UI with brand styling
* ✨ **New**: OOP architecture with PSR-4 autoloading
* ✨ **New**: Proper settings validation and sanitization
* ✨ **New**: Uninstall cleanup
* 🔧 **Improved**: Script loads at priority -999999 (before Site Kit)
* 🔧 **Improved**: Professional WordPress coding standards
* 🔧 **Improved**: Security hardening and capability checks
* 🔧 **Changed**: Namespace changed from `Vallonic\ConsentStudio` to `ConsentStudio\CMP`
* 🔧 **Changed**: Text domain changed to `consent-studio-cmp`

### 0.1.0 - 2024-XX-XX
* Initial release
* Basic `banner.js` script injection

## License

This plugin is licensed under the GPL-2.0-or-later license.

Copyright © 2025 Vallonic B.V.

This program is free software; you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation; either version 2 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this program. If not, see [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

## Terms and Conditions

By using this plugin and the Consent Studio service, you agree to the Consent Studio Terms and Conditions, which can be found at [https://consent.studio/legal/terms](https://consent.studio/legal/terms).

## Credits

Developed by [Vallonic B.V.](https://vallonic.com)

🇳🇱 Proudly made in the Netherlands
🇪🇺 100% European infrastructure
