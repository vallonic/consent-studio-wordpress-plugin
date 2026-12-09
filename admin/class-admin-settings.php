<?php
/**
 * Admin Settings
 *
 * Handles the admin settings page for Consent Studio CMP.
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

namespace ConsentStudio\CMP\Admin;

use ConsentStudio\CMP\Settings_Manager;
use ConsentStudio\CMP\Snippet_Client;

/**
 * Admin Settings Class
 */
class Admin_Settings {

	/**
	 * Settings page slug
	 *
	 * @var string
	 */
	const PAGE_SLUG = 'consent-studio-cmp';

	/**
	 * Initialize admin settings
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'handle_form_submission' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'admin_notices', array( $this, 'legacy_mode_notice' ) );
		add_filter( 'plugin_action_links_consent-studio-cmp/plugin.php', array( $this, 'add_settings_link' ) );
	}

	/**
	 * Add settings page to WordPress admin menu
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'Consent Studio CMP', 'consent-studio-cmp' ),
			__( 'Consent Studio', 'consent-studio-cmp' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Notice for sites that still print their 1.x settings
	 *
	 * Shown on the Plugins screen only (the settings page carries its own
	 * explanation), to administrators.
	 */
	public function legacy_mode_notice() {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

		if ( ! $screen || 'plugins' !== $screen->id || ! current_user_can( 'manage_options' ) || Settings_Manager::uses_dashboard() ) {
			return;
		}

		printf(
			'<div class="notice notice-warning"><p>%s <a href="%s">%s</a></p></div>',
			esc_html__( 'Consent Studio CMP still uses the Google Consent Mode and Google Tag Manager settings from this plugin. Move them to your Consent Studio dashboard, then switch to the dashboard settings to get IAB TCF and Launcher support.', 'consent-studio-cmp' ),
			esc_url( admin_url( 'options-general.php?page=' . self::PAGE_SLUG ) ),
			esc_html__( 'Open settings', 'consent-studio-cmp' )
		);
	}

	/**
	 * Add settings link to plugins page
	 *
	 * @param array $links Existing plugin action links.
	 * @return array Modified links
	 */
	public function add_settings_link( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=' . self::PAGE_SLUG ) ),
			__( 'Settings', 'consent-studio-cmp' )
		);

		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Enqueue admin assets
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_assets( $hook ) {
		// Only load on our settings page.
		if ( 'settings_page_' . self::PAGE_SLUG !== $hook ) {
			return;
		}

		$plugin_url = plugin_dir_url( dirname( __FILE__ ) );
		$version = CONSENT_STUDIO_CMP_VERSION;

		// Enqueue Phosphor Icons (bundled locally).
		wp_enqueue_style(
			'phosphor-icons-regular',
			$plugin_url . 'admin/assets/fonts/phosphor/phosphor-regular.css',
			array(),
			'2.1.1'
		);

		wp_enqueue_style(
			'phosphor-icons-fill',
			$plugin_url . 'admin/assets/fonts/phosphor/phosphor-fill.css',
			array(),
			'2.1.1'
		);

		wp_enqueue_style(
			'consent-studio-cmp-admin',
			$plugin_url . 'admin/assets/css/admin-settings.css',
			array( 'phosphor-icons-regular', 'phosphor-icons-fill' ),
			$version
		);

		wp_enqueue_script(
			'consent-studio-cmp-admin',
			$plugin_url . 'admin/assets/js/admin-settings.js',
			array( 'jquery' ),
			$version,
			true
		);

		// Pass data to JavaScript.
		wp_localize_script(
			'consent-studio-cmp-admin',
			'consentStudioCMP',
			array(
				'nonce' => wp_create_nonce( 'consent_studio_cmp_save_settings' ),
			)
		);
	}

	/**
	 * Handle form submission
	 *
	 * One form, three buttons: save, "Refresh now" and "Switch to dashboard
	 * settings". The Google Consent Mode and GTM fields are only on the form
	 * in legacy mode, so they are only read from it then; otherwise the
	 * stored values are kept as they are.
	 */
	public function handle_form_submission() {
		$actions = array( 'consent_studio_cmp_save', 'consent_studio_cmp_refresh', 'consent_studio_cmp_use_dashboard' );
		$action  = null;

		foreach ( $actions as $candidate ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only detects which button was pressed; the nonce is verified below before anything is done.
			if ( isset( $_POST[ $candidate ] ) ) {
				$action = $candidate;
				break;
			}
		}

		if ( null === $action ) {
			return;
		}

		// Verify capability.
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'consent-studio-cmp' ) );
		}

		// Verify nonce.
		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'consent_studio_cmp_save_settings' ) ) {
			wp_die( esc_html__( 'Security check failed.', 'consent-studio-cmp' ) );
		}

		$settings = Settings_Manager::get_settings();
		$result   = true;

		if ( 'consent_studio_cmp_save' === $action ) {
			$settings['domain'] = isset( $_POST['domain'] ) ? Settings_Manager::sanitize_domain( sanitize_text_field( wp_unslash( $_POST['domain'] ) ) ) : '';

			if ( 'legacy' === $settings['mode'] ) {
				$settings = array_merge( $settings, $this->legacy_settings_from_post() );
			}

			$result = Settings_Manager::update_settings( $settings );
		}

		if ( 'consent_studio_cmp_use_dashboard' === $action ) {
			$settings['mode'] = 'dashboard';
			$result           = Settings_Manager::update_settings( $settings );
		}

		// Fetch now, so the page that follows shows the outcome.
		if ( Settings_Manager::uses_dashboard() ) {
			Snippet_Client::refresh();
		}

		// Get current tab to preserve it after redirect.
		$current_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';

		// Redirect with success/error message.
		$redirect_url = add_query_arg(
			array(
				'page'    => self::PAGE_SLUG,
				'tab'     => $current_tab,
				'updated' => $result ? 'true' : 'false',
			),
			admin_url( 'options-general.php' )
		);

		wp_safe_redirect( $redirect_url );
		exit;
	}

	/**
	 * Read the 1.x Google Consent Mode, GTM and debug fields from the form
	 *
	 * Nonce is verified in handle_form_submission() before this is called.
	 *
	 * @return array
	 */
	private function legacy_settings_from_post() {
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		return array(
			'debug'               => isset( $_POST['debug'] ),
			'google_consent_mode' => array(
				'enabled'            => isset( $_POST['gcm_enabled'] ),
				'wait_for_update'    => isset( $_POST['gcm_wait_for_update'] ) ? intval( $_POST['gcm_wait_for_update'] ) : 500,
				'ads_data_redaction' => isset( $_POST['gcm_ads_data_redaction'] ),
				'url_passthrough'    => isset( $_POST['gcm_url_passthrough'] ),
				'defaults'           => array(
					'ad_storage'              => isset( $_POST['gcm_ad_storage'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_ad_storage'] ) ) : 'denied',
					'ad_user_data'            => isset( $_POST['gcm_ad_user_data'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_ad_user_data'] ) ) : 'denied',
					'ad_personalization'      => isset( $_POST['gcm_ad_personalization'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_ad_personalization'] ) ) : 'denied',
					'analytics_storage'       => isset( $_POST['gcm_analytics_storage'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_analytics_storage'] ) ) : 'denied',
					'functionality_storage'   => isset( $_POST['gcm_functionality_storage'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_functionality_storage'] ) ) : 'granted',
					'personalization_storage' => isset( $_POST['gcm_personalization_storage'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_personalization_storage'] ) ) : 'granted',
					'security_storage'        => isset( $_POST['gcm_security_storage'] ) ? sanitize_text_field( wp_unslash( $_POST['gcm_security_storage'] ) ) : 'granted',
				),
				'regional_defaults'  => $this->parse_regional_defaults(),
			),
			'gtm'                 => array(
				'container_id' => isset( $_POST['gtm_container_id'] ) ? sanitize_text_field( wp_unslash( $_POST['gtm_container_id'] ) ) : '',
				'auto_inject'  => isset( $_POST['gtm_auto_inject'] ),
			),
		);
		// phpcs:enable WordPress.Security.NonceVerification.Missing
	}

	/**
	 * Parse regional defaults from POST data
	 *
	 * @return array Regional defaults
	 */
	private function parse_regional_defaults() {
		// Nonce is already verified in handle_settings_save(), so this is safe.
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! isset( $_POST['regional_defaults'] ) || ! is_array( $_POST['regional_defaults'] ) ) {
			return array();
		}

		$regional = array();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Each field is sanitized below.
		$regional_defaults_raw = wp_unslash( $_POST['regional_defaults'] );

		foreach ( $regional_defaults_raw as $index => $region_data ) {
			if ( empty( $region_data['region'] ) ) {
				continue;
			}

			// Parse region codes (comma-separated).
			$region_codes = array_map( 'trim', explode( ',', sanitize_text_field( $region_data['region'] ) ) );
			$region_codes = array_filter( $region_codes, function( $code ) {
				return ! empty( $code );
			} );

			if ( empty( $region_codes ) ) {
				continue;
			}

			$regional[] = array(
				'region'                  => $region_codes,
				'ad_storage'              => isset( $region_data['ad_storage'] ) ? sanitize_text_field( $region_data['ad_storage'] ) : 'denied',
				'ad_user_data'            => isset( $region_data['ad_user_data'] ) ? sanitize_text_field( $region_data['ad_user_data'] ) : 'denied',
				'ad_personalization'      => isset( $region_data['ad_personalization'] ) ? sanitize_text_field( $region_data['ad_personalization'] ) : 'denied',
				'analytics_storage'       => isset( $region_data['analytics_storage'] ) ? sanitize_text_field( $region_data['analytics_storage'] ) : 'denied',
				'functionality_storage'   => isset( $region_data['functionality_storage'] ) ? sanitize_text_field( $region_data['functionality_storage'] ) : 'granted',
				'personalization_storage' => isset( $region_data['personalization_storage'] ) ? sanitize_text_field( $region_data['personalization_storage'] ) : 'granted',
				'security_storage'        => isset( $region_data['security_storage'] ) ? sanitize_text_field( $region_data['security_storage'] ) : 'granted',
			);
		}

		return $regional;
	}

	/**
	 * Render settings page
	 */
	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You do not have permission to access this page.', 'consent-studio-cmp' ) );
		}

		$settings = Settings_Manager::get_settings();

		// Include the view template.
		include dirname( __FILE__ ) . '/views/settings-page.php';
	}
}
