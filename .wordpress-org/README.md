# WordPress.org Assets

This directory contains assets for the WordPress.org plugin directory listing.

## Required Assets

### Icon (Plugin Tile)
- `icon-128x128.png` - Small icon (128x128 pixels)
- `icon-256x256.png` - Large icon (256x256 pixels)

### Banner (Plugin Header)
- `banner-772x250.png` - Low-resolution banner
- `banner-1544x500.png` - High-resolution banner (recommended)

### Screenshots
Place screenshots in the root plugin directory with filenames:
- `screenshot-1.png` - General settings page
- `screenshot-2.png` - Google Consent Mode configuration
- `screenshot-3.png` - GTM integration
- `screenshot-4.png` - Consent banner example

## Image Specifications

### Icons
- Format: PNG with transparency
- Dimensions: 128x128 and 256x256 pixels
- Use your Consent Studio logo

### Banners
- Format: PNG or JPG
- Dimensions: 772x250 (low-res) and 1544x500 (high-res)
- Should represent your brand and plugin functionality

### Screenshots
- Format: PNG or JPG
- Recommended width: 1280px or wider
- Will be displayed in the WordPress.org plugin page

## Deployment

When deploying to WordPress.org SVN:
1. Upload icons and banners to the `/assets/` directory in your SVN trunk
2. Screenshots are referenced from readme.txt and should be in the plugin root or assets folder
3. These assets will be displayed on your plugin's WordPress.org page

## Tips

- Use high-quality images that represent your brand
- Ensure icons are clear at small sizes
- Banners should include your logo and key value proposition
- Screenshots should show actual plugin interfaces
