# WordPress.org Submission Checklist

## ✅ Completed

- [x] GPL-2.0-or-later license applied
- [x] Text domain fixed (`consent-studio-cmp`)
- [x] Security issues fixed (wp_unslash, sanitization, nonce verification)
- [x] Translator comments added
- [x] readme.txt created with all required sections
- [x] External CDN resources removed
- [x] .wordpress-org directory created for assets

## 📋 Before Submission

### 1. Bundle External Resources

#### Phosphor Icons
Currently removed. You have two options:

**Option A: Bundle Phosphor Icons (Recommended)**
1. Download Phosphor Icons from https://github.com/phosphor-icons/web
2. Create directory: `admin/assets/fonts/phosphor/`
3. Copy font files and CSS to this directory
4. Update `admin/class-admin-settings.php` line 91 to enqueue local fonts:
```php
wp_enqueue_style(
    'phosphor-icons',
    $plugin_url . 'admin/assets/fonts/phosphor/phosphor.css',
    array(),
    '2.1.1'
);
```

**Option B: Use WordPress Dashicons (Simpler)**
1. Replace Phosphor icon classes in CSS/HTML with Dashicons
2. Update `admin/assets/css/admin-settings.css` to use Dashicons
3. Enqueue Dashicons instead (built into WordPress)

### 2. Verify Plugin Slug

When uploading to WordPress.org, ensure the folder structure is:
```
consent-studio-cmp/
  ├── plugin.php
  ├── readme.txt
  ├── includes/
  ├── admin/
  └── ...
```

NOT:
```
consent-studio-wordpress-plugin/  ❌
```

### 3. Create Visual Assets

Place these in `.wordpress-org/` directory:

#### Required:
- `icon-128x128.png` - Plugin icon (128x128px)
- `icon-256x256.png` - Plugin icon retina (256x256px)
- `banner-772x250.png` - Header banner (772x250px)
- `banner-1544x500.png` - Header banner retina (1544x500px)

#### Recommended:
- `screenshot-1.png` - General settings page
- `screenshot-2.png` - Google Consent Mode configuration
- `screenshot-3.png` - GTM integration settings
- `screenshot-4.png` - Example consent banner

### 4. Test Plugin Thoroughly

Run these tests before submission:

```bash
# Install WordPress Coding Standards
composer require --dev wp-coding-standards/wpcs

# Run PHP CodeSniffer
phpcs --standard=WordPress .

# Test on fresh WordPress install
# - Install on clean WP 5.2+ and latest version
# - Test all features
# - Check for PHP errors
# - Verify no console errors
```

### 5. Final Code Review

- [ ] No PHP errors or warnings
- [ ] All strings use `consent-studio-cmp` text domain
- [ ] All external resources bundled locally
- [ ] No hardcoded URLs (except API endpoints)
- [ ] Proper escaping on all output
- [ ] Proper sanitization on all input
- [ ] No security vulnerabilities

### 6. Update readme.txt

Before submission, update:
- `Tested up to:` field (current WP version)
- `Stable tag:` matches plugin version
- Screenshots section references correct files
- FAQ section is complete
- Changelog is up to date

### 7. Submit to WordPress.org

1. Create ZIP file:
```bash
cd /Users/thierrymaasdam/Local
zip -r consent-studio-cmp.zip consent-studio-wordpress-plugin/ \
  -x "*/node_modules/*" \
  -x "*/.git/*" \
  -x "*/.DS_Store" \
  -x "*/vendor/*"
```

2. Visit: https://wordpress.org/plugins/developers/add/
3. Upload ZIP file
4. Wait for review (typically 2-14 days)
5. Address any feedback from reviewers

### 8. After Approval

You'll receive SVN credentials. Then:

1. Checkout SVN repository:
```bash
svn co https://plugins.svn.wordpress.org/consent-studio-cmp
cd consent-studio-cmp
```

2. Add your plugin files to `/trunk/`
3. Add visual assets to `/assets/`
4. Commit:
```bash
svn add trunk/* assets/*
svn ci -m "Initial commit v1.0.0"
```

5. Tag the release:
```bash
svn cp trunk tags/1.0.0
svn ci -m "Tagging version 1.0.0"
```

## 🎯 Quick Fixes Needed

### High Priority
1. **Bundle or replace Phosphor Icons** - Required for approval
2. **Create plugin assets** (icon, banner) - Improves listing
3. **Test on clean WordPress install** - Verify functionality

### Medium Priority
4. **Add more screenshots** - Better documentation
5. **Expand FAQ section** - Answer common questions
6. **Add .pot translation file** - For internationalization

### Low Priority (Can do after initial release)
7. **Add automated tests** - PHPUnit tests
8. **Create GitHub Actions** - Automated deployment to WordPress.org
9. **Add WP-CLI support** - Command-line management

## 📞 Support

If reviewers request changes:
- Respond within their timeframe (usually 7 days)
- Address all concerns completely
- Test changes thoroughly
- Resubmit

## 🔗 Useful Links

- WordPress.org Plugin Guidelines: https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/
- Plugin Handbook: https://developer.wordpress.org/plugins/
- SVN Guide: https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/
- Plugin Assets: https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/
