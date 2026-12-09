# WordPress.org submission checklist

State as of version 2.0.0.

## Done

- [x] GPL-2.0-or-later in `plugin.php`, `readme.txt` and `LICENSE` (GPL v2 text)
- [x] Text domain `consent-studio-cmp` on every string
- [x] Input sanitized, output escaped, nonces and `manage_options` checked on save
- [x] No remote assets in the admin: Phosphor Icons (MIT) and images are bundled
- [x] `readme.txt`: External services section (what is requested from consent.studio, when, terms and privacy links), Third-party code section, changelog and upgrade notice for 2.0.0
- [x] `Version`, `CONSENT_STUDIO_CMP_VERSION` and `Stable tag` all 2.0.0
- [x] `php -l` clean on PHP 7.2 and 8.4; PHPCompatibilityWP clean for 7.2 and up
- [x] WordPress Coding Standards: no security findings (escaping, sanitizing, globals). Remaining findings are whitespace and alignment only
- [x] Tested on WordPress 7.1 (fresh install and upgrade from 1.x)
- [x] Uninstall removes every option and scheduled event, also on multisite

## Before submitting

- [ ] Release only after `api/v1/public/site/{domain}/install.json` is live on consent.studio
- [ ] Run the official [Plugin Check](https://wordpress.org/plugins/plugin-check/) plugin on a test site and fix what it reports
- [ ] Test on the latest WordPress release and raise `Tested up to` in `readme.txt`
- [ ] Confirm the wordpress.org account `vallonic` (the `Contributors` line) exists
- [ ] Create the listing assets in `.wordpress-org/` (see its README): `icon-128x128.png`, `icon-256x256.png`, `banner-772x250.png`, `banner-1544x500.png`
- [ ] Optional: screenshots of the settings page, then add a `== Screenshots ==` section to `readme.txt`

## Submitting

The folder in the ZIP must be named after the slug, `consent-studio-cmp`, not the repository name:

```bash
git archive --format=zip --prefix=consent-studio-cmp/ HEAD \
  -- plugin.php uninstall.php readme.txt LICENSE includes admin \
  -o consent-studio-cmp.zip
```

Upload it at https://wordpress.org/plugins/developers/add/ and answer review feedback within the time the reviewers give.

## After approval

You receive SVN access to `https://plugins.svn.wordpress.org/consent-studio-cmp`:

1. Copy the files from the ZIP into `trunk/` and the `.wordpress-org/` images into `assets/`.
2. `svn cp trunk tags/2.0.0`, then commit. `Stable tag` in `readme.txt` decides which tag sites update to.

## Links

- [Detailed plugin guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)
- [Plugin assets](https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/)
- [Using Subversion](https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/)
