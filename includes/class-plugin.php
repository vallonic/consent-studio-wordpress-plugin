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
	const VERSION = '2.0.0';

	/**
	 * Option holding the version whose upgrade step last ran
	 *
	 * @var string
	 */
	const VERSION_OPTION = 'consent_studio_cmp_version';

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
		// Load text domain for translations.
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

		// Initialize script injector for frontend.
		$this->script_injector = new Script_Injector();
		$this->script_injector->init();

		// Keep the installation snippet current (Snippet_Client).
		add_action( Snippet_Client::CRON_HOOK, array( Snippet_Client::class, 'refresh' ) );
		add_action( Snippet_Client::CRON_HOOK . '_once', array( Snippet_Client::class, 'refresh' ) );
		add_action( 'init', array( $this, 'maybe_upgrade' ) );
		add_action( 'init', array( Snippet_Client::class, 'ensure_scheduled' ) );

		/*
		 * Tell the WP Consent API that this plugin works with it, so it is
		 * not listed as an unregistered plugin. The integration itself
		 * (passing the visitor's choice to the API) is switched on in the
		 * Consent Studio dashboard, under Integrations.
		 */
		add_filter( 'wp_consent_api_registered_' . plugin_basename( CONSENT_STUDIO_CMP_FILE ), '__return_true' );

		// Initialize admin settings if in admin area.
		if ( is_admin() ) {
			$this->admin_settings = new Admin_Settings();
			$this->admin_settings->init();
		}
	}

	/**
	 * Load plugin text domain for translations
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'consent-studio-cmp',
			false,
			dirname( plugin_basename( $this->get_plugin_file() ) ) . '/languages'
		);
	}

	/**
	 * Run the upgrade step once per new version
	 *
	 * An update by upload (how 1.x was distributed) does not run the
	 * activation hook, so this runs on the first request after the files
	 * change. It only writes options and schedules a refresh: the fetch
	 * itself runs from WP-Cron, never inside this request.
	 */
	public function maybe_upgrade() {
		if ( get_option( self::VERSION_OPTION ) === self::VERSION ) {
			return;
		}

		$stored = get_option( Settings_Manager::OPTION_NAME );

		if ( is_array( $stored ) && ! isset( $stored['mode'] ) ) {
			// Stores the mode Settings_Manager::get_settings() decided for 1.x settings.
			Settings_Manager::update_settings( Settings_Manager::get_settings() );
		}

		update_option( self::VERSION_OPTION, self::VERSION );
		Snippet_Client::refresh_soon();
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

		Snippet_Client::ensure_scheduled();
		Snippet_Client::refresh_soon();
	}

	/**
	 * Plugin deactivation callback
	 */
	public function deactivate() {
		Snippet_Client::unschedule();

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
