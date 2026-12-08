<?php
/**
 * Consent Studio CMP
 *
 * The official plugin for Consent Studio CMP integration with
 * configurable Google Consent Mode v2 settings and GTM integration.
 *
 * 🇳🇱 Built in the Netherlands
 * 🇪🇺 100% European-owned infrastructure
 *
 * Questions? support@consent.studio
 * Documentation: https://learn.consent.studio
 *
 * @author            Vallonic B.V.
 * @copyright         2025 Vallonic B.V.
 * @license           GPL-2.0-or-later
 *
 * @wordpress-plugin
 * Plugin Name:       Consent Studio CMP
 * Plugin URI:        https://consent.studio
 * Description:       European-owned Consent Management Platform with Google Consent Mode v2 integration. Configure consent banners, cookie categories, and compliance settings.
 * Version:           2.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Vallonic B.V.
 * Author URI:        https://vallonic.com
 * Text Domain:       consent-studio-cmp
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin version constant
 */
define( 'CONSENT_STUDIO_CMP_VERSION', '2.0.0' );

/**
 * Main plugin file
 */
define( 'CONSENT_STUDIO_CMP_FILE', __FILE__ );

/**
 * Plugin directory path
 */
define( 'CONSENT_STUDIO_CMP_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL
 */
define( 'CONSENT_STUDIO_CMP_URL', plugin_dir_url( __FILE__ ) );

/**
 * Autoloader for plugin classes
 *
 * Automatically loads class files based on namespace and class name.
 * Follows PSR-4 autoloading standard.
 *
 * @param string $class Full class name with namespace.
 */
spl_autoload_register(
	function( $class ) {
		// Project namespace prefix.
		$prefix = 'ConsentStudio\\CMP\\';

		// Check if the class uses the namespace prefix.
		$len = strlen( $prefix );
		if ( strncmp( $prefix, $class, $len ) !== 0 ) {
			return;
		}

		// Get the relative class name.
		$relative_class = substr( $class, $len );

		// Replace namespace separators with directory separators.
		$relative_class = str_replace( '\\', '/', $relative_class );

		// Convert class name to file name (class-{name}.php).
		$parts     = explode( '/', $relative_class );
		$class_name = array_pop( $parts );
		$class_file = 'class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';

		// Build the full file path.
		if ( ! empty( $parts ) ) {
			// Class is in a subdirectory.
			$subdir = strtolower( implode( '/', $parts ) );
			$file   = CONSENT_STUDIO_CMP_DIR . $subdir . '/' . $class_file;
		} else {
			// Class is in the includes directory.
			$file = CONSENT_STUDIO_CMP_DIR . 'includes/' . $class_file;
		}

		// Include the file if it exists.
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
);

/**
 * Initialize the plugin
 *
 * Creates and returns the singleton instance of the main plugin class.
 *
 * @return ConsentStudio\CMP\Plugin
 */
function consent_studio_cmp() {
	return ConsentStudio\CMP\Plugin::get_instance();
}

// Initialize the plugin.
consent_studio_cmp();
