<?php
/**
 * Main Plugin Class
 *
 * Orchestrates plugin initialization and component loading.
 *
 * 🇳🇱 Built in the Netherlands
 * 🇪🇺 100% European-owned infrastructure
 *
 * Questions? support@consent.studio
 * Documentation: https://learn.consent.studio
 *
 * @package ConsentStudio\CMP
 * @since 1.0.0
 */

namespace ConsentStudio\CMP;

use ConsentStudio\CMP\Admin\Admin_Settings;

/**
 * Main Plugin Class
 */
class Plugin {

	/**
	 * Plugin version
	 *
	 * @var string
	 */
	const VERSION = '1.0.0';

	/**
	 * Singleton instance
	 *
	 * @var Plugin
	 */
	private static $instance = null;

	/**
	 * Script injector instance
	 *
	 * @var Script_Injector
	 */
	private $script_injector;

	/**
	 * Admin settings instance
	 *
	 * @var Admin_Settings
	 */
	private $admin_settings;

	/**
	 * Get singleton instance
	 *
	 * @return Plugin
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Private constructor to enforce singleton
	 */
	private function __construct() {
		// Initialize components.
		$this->init_components();

		// Register activation/deactivation hooks.
		register_activation_hook( $this->get_plugin_file(), array( $this, 'activate' ) );
		register_deactivation_hook( $this->get_plugin_file(), array( $this, 'deactivate' ) );
	}

	/**
	 * Initialize plugin components
	 */
	private function init_components() {
		// Initialize script injector for frontend.
		$this->script_injector = new Script_Injector();
		$this->script_injector->init();

		// Initialize admin settings if in admin area.
		if ( is_admin() ) {
			$this->admin_settings = new Admin_Settings();
			$this->admin_settings->init();
		}
	}

	/**
	 * Get plugin file path
	 *
	 * @return string
	 */
	private function get_plugin_file() {
		return dirname( __DIR__ ) . '/plugin.php';
	}

	/**
	 * Plugin activation callback
	 */
	public function activate() {
		// Ensure default settings are saved on activation.
		$existing_settings = get_option( Settings_Manager::OPTION_NAME );

		if ( false === $existing_settings ) {
			// No settings exist, save defaults.
			Settings_Manager::update_settings( Settings_Manager::get_defaults() );
		}

		// Flush rewrite rules (if needed in future).
		flush_rewrite_rules();
	}

	/**
	 * Plugin deactivation callback
	 */
	public function deactivate() {
		// Flush rewrite rules.
		flush_rewrite_rules();

		// Note: We don't delete settings on deactivation.
		// Settings are only deleted via uninstall.php.
	}

	/**
	 * Get plugin version
	 *
	 * @return string
	 */
	public static function get_version() {
		return self::VERSION;
	}

	/**
	 * Get plugin directory path
	 *
	 * @return string
	 */
	public static function get_plugin_dir() {
		return dirname( __DIR__ );
	}

	/**
	 * Get plugin directory URL
	 *
	 * @return string
	 */
	public static function get_plugin_url() {
		return plugin_dir_url( dirname( __FILE__ ) );
	}
}
