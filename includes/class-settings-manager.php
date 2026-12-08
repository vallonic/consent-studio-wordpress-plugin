<?php
/**
 * Settings Manager
 *
 * Handles all plugin settings storage, retrieval, and sanitization.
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

/**
 * Settings Manager Class
 */
class Settings_Manager {

	/**
	 * Option name in WordPress options table
	 *
	 * @var string
	 */
	const OPTION_NAME = 'consent_studio_cmp_settings';

	/**
	 * Default settings
	 *
	 * @var array
	 */
	private static $defaults = array(
		'mode'                 => 'dashboard',
		'domain'               => '',
		'debug'                => true,
		'google_consent_mode'  => array(
			'enabled'            => true,
			'wait_for_update'    => 500,
			'ads_data_redaction' => true,
			'url_passthrough'    => false,
			'defaults'           => array(
				'ad_storage'              => 'denied',
				'ad_user_data'            => 'denied',
				'ad_personalization'      => 'denied',
				'analytics_storage'       => 'denied',
				'functionality_storage'   => 'granted',
				'personalization_storage' => 'granted',
				'security_storage'        => 'granted',
			),
			'regional_defaults'  => array(),
		),
		'gtm'                  => array(
			'container_id' => '',
			'auto_inject'  => false,
		),
	);

	/**
	 * Get all settings
	 *
	 * @return array Settings array with defaults merged
	 */
	public static function get_settings() {
		$settings = get_option( self::OPTION_NAME, array() );

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		/*
		 * Settings saved by 1.x carry no mode. Decide it here, on every read,
		 * until Plugin::maybe_upgrade() stores it, so a site that was updated
		 * by upload and has not opened wp-admin since still gets the right
		 * output on its very first page view.
		 */
		if ( ! empty( $settings ) && ! isset( $settings['mode'] ) ) {
			$settings['mode'] = self::is_customised_1x( $settings ) ? 'legacy' : 'dashboard';
		}

		return wp_parse_args( $settings, self::$defaults );
	}

	/**
	 * Whether settings saved by 1.x differ from the 1.x defaults in anything
	 * the dashboard now decides (Google Consent Mode, GTM).
	 *
	 * Such a site keeps printing its own 1.x output ("legacy" mode) until an
	 * administrator switches over, so regional defaults or a GTM container
	 * set in the plugin never disappear on update. Debug mode is left out on
	 * purpose: it is not worth keeping a site on a copy of the snippet for.
	 *
	 * @param array $settings Stored settings.
	 * @return bool
	 */
	public static function is_customised_1x( $settings ) {
		foreach ( array( 'google_consent_mode', 'gtm' ) as $key ) {
			if ( isset( $settings[ $key ] ) && $settings[ $key ] != self::$defaults[ $key ] ) { // phpcs:ignore Universal.Operators.StrictComparisons.LooseNotEqual -- key order may differ, values may not.
				return true;
			}
		}

		return false;
	}

	/**
	 * Whether the plugin prints the snippet fetched from Consent Studio
	 * (dashboard mode) rather than its own 1.x output (legacy mode).
	 *
	 * @return bool
	 */
	public static function uses_dashboard() {
		$settings = self::get_settings();
		return 'legacy' !== $settings['mode'];
	}

	/**
	 * Get a specific setting value
	 *
	 * @param string $key Setting key (supports dot notation for nested values).
	 * @param mixed  $default Default value if setting doesn't exist.
	 * @return mixed Setting value
	 */
	public static function get( $key, $default = null ) {
		$settings = self::get_settings();
		$keys     = explode( '.', $key );
		$value    = $settings;

		foreach ( $keys as $k ) {
			if ( ! isset( $value[ $k ] ) ) {
				return $default;
			}
			$value = $value[ $k ];
		}

		return $value;
	}

	/**
	 * Update settings
	 *
	 * @param array $new_settings New settings to save.
	 * @return bool True on success, false on failure
	 */
	public static function update_settings( $new_settings ) {
		$sanitized = self::sanitize_settings( $new_settings );
		$result = update_option( self::OPTION_NAME, $sanitized );

		// update_option returns false if the value is unchanged, but that's still a success
		// Always return true if update_option succeeded or if the data is already correct
		if ( ! $result ) {
			// Check if option exists - if it does, the data was already identical (success)
			$current = get_option( self::OPTION_NAME, false );
			if ( false !== $current ) {
				// Option exists, so update_option returned false because data is unchanged
				return true;
			}
			// Option doesn't exist and update failed - this is an error
			return false;
		}

		return true;
	}

	/**
	 * Delete all settings
	 *
	 * @return bool True on success, false on failure
	 */
	public static function delete_settings() {
		return delete_option( self::OPTION_NAME );
	}

	/**
	 * Sanitize settings array
	 *
	 * @param array $settings Raw settings input.
	 * @return array Sanitized settings
	 */
	private static function sanitize_settings( $settings ) {
		$clean = array();

		$clean['mode']   = ( isset( $settings['mode'] ) && 'legacy' === $settings['mode'] ) ? 'legacy' : 'dashboard';
		$clean['domain'] = self::sanitize_domain( $settings['domain'] ?? '' );

		// Sanitize debug mode.
		$clean['debug'] = isset( $settings['debug'] ) ? rest_sanitize_boolean( $settings['debug'] ) : false;

		// Sanitize Google Consent Mode settings.
		$gcm = isset( $settings['google_consent_mode'] ) ? $settings['google_consent_mode'] : array();

		$clean['google_consent_mode'] = array(
			'enabled'            => isset( $gcm['enabled'] ) ? rest_sanitize_boolean( $gcm['enabled'] ) : true,
			'wait_for_update'    => self::sanitize_wait_time( $gcm['wait_for_update'] ?? 500 ),
			'ads_data_redaction' => isset( $gcm['ads_data_redaction'] ) ? rest_sanitize_boolean( $gcm['ads_data_redaction'] ) : true,
			'url_passthrough'    => isset( $gcm['url_passthrough'] ) ? rest_sanitize_boolean( $gcm['url_passthrough'] ) : false,
			'defaults'           => self::sanitize_consent_states( $gcm['defaults'] ?? array() ),
			'regional_defaults'  => self::sanitize_regional_defaults( $gcm['regional_defaults'] ?? array() ),
		);

		// Sanitize GTM settings.
		$gtm = isset( $settings['gtm'] ) ? $settings['gtm'] : array();

		$clean['gtm'] = array(
			'container_id' => self::sanitize_gtm_id( $gtm['container_id'] ?? '' ),
			'auto_inject'  => isset( $gtm['auto_inject'] ) ? rest_sanitize_boolean( $gtm['auto_inject'] ) : false,
		);

		return $clean;
	}

	/**
	 * Sanitize wait_for_update time
	 *
	 * @param mixed $value Input value.
	 * @return int Sanitized value between 0 and 10000
	 */
	private static function sanitize_wait_time( $value ) {
		$int = absint( $value );
		return min( max( $int, 0 ), 10000 );
	}

	/**
	 * Sanitize consent states
	 *
	 * @param array $states Consent states.
	 * @return array Sanitized consent states
	 */
	private static function sanitize_consent_states( $states ) {
		$valid_states = array(
			'ad_storage',
			'ad_user_data',
			'ad_personalization',
			'analytics_storage',
			'functionality_storage',
			'personalization_storage',
			'security_storage',
		);

		$clean = array();

		foreach ( $valid_states as $state ) {
			$value = isset( $states[ $state ] ) ? $states[ $state ] : '';
			$clean[ $state ] = self::sanitize_consent_value( $value );
		}

		return $clean;
	}

	/**
	 * Sanitize a single consent value
	 *
	 * @param mixed $value Input value.
	 * @return string 'granted' or 'denied'
	 */
	private static function sanitize_consent_value( $value ) {
		return in_array( $value, array( 'granted', 'denied' ), true ) ? $value : 'denied';
	}

	/**
	 * Sanitize regional defaults
	 *
	 * @param array $regions Regional defaults array.
	 * @return array Sanitized regional defaults
	 */
	private static function sanitize_regional_defaults( $regions ) {
		if ( ! is_array( $regions ) ) {
			return array();
		}

		$clean = array();

		foreach ( $regions as $region ) {
			if ( ! is_array( $region ) || empty( $region['region'] ) ) {
				continue;
			}

			$region_codes = array();
			if ( is_array( $region['region'] ) ) {
				foreach ( $region['region'] as $code ) {
					$sanitized = self::sanitize_region_code( $code );
					if ( $sanitized ) {
						$region_codes[] = $sanitized;
					}
				}
			} else {
				$sanitized = self::sanitize_region_code( $region['region'] );
				if ( $sanitized ) {
					$region_codes[] = $sanitized;
				}
			}

			if ( empty( $region_codes ) ) {
				continue;
			}

			$clean[] = array(
				'region'                  => $region_codes,
				'ad_storage'              => self::sanitize_consent_value( $region['ad_storage'] ?? '' ),
				'ad_user_data'            => self::sanitize_consent_value( $region['ad_user_data'] ?? '' ),
				'ad_personalization'      => self::sanitize_consent_value( $region['ad_personalization'] ?? '' ),
				'analytics_storage'       => self::sanitize_consent_value( $region['analytics_storage'] ?? '' ),
				'functionality_storage'   => self::sanitize_consent_value( $region['functionality_storage'] ?? '' ),
				'personalization_storage' => self::sanitize_consent_value( $region['personalization_storage'] ?? '' ),
				'security_storage'        => self::sanitize_consent_value( $region['security_storage'] ?? '' ),
			);
		}

		return $clean;
	}

	/**
	 * Sanitize region code (ISO 3166-1 alpha-2)
	 *
	 * @param string $code Region code.
	 * @return string|false Sanitized code or false if invalid
	 */
	private static function sanitize_region_code( $code ) {
		$code = strtoupper( sanitize_text_field( $code ) );

		// Must be exactly 2 uppercase letters.
		if ( preg_match( '/^[A-Z]{2}$/', $code ) ) {
			return $code;
		}

		return false;
	}

	/**
	 * Sanitize the Consent Studio domain override
	 *
	 * Accepts a bare host or a URL and keeps only the lowercase host. Empty
	 * means "this site's own host" (home_url()).
	 *
	 * @param string $domain Domain or URL.
	 * @return string Host or empty string
	 */
	public static function sanitize_domain( $domain ) {
		$domain = strtolower( trim( sanitize_text_field( (string) $domain ) ) );

		if ( '' === $domain ) {
			return '';
		}

		if ( false === strpos( $domain, '://' ) ) {
			$domain = 'https://' . $domain;
		}

		$host = wp_parse_url( $domain, PHP_URL_HOST );

		if ( ! is_string( $host ) || ! preg_match( '/^[a-z0-9]([a-z0-9-]*[a-z0-9])?(\.[a-z0-9]([a-z0-9-]*[a-z0-9])?)+$/', $host ) ) {
			return '';
		}

		return $host;
	}

	/**
	 * Sanitize GTM container ID
	 *
	 * @param string $id GTM container ID.
	 * @return string Sanitized ID or empty string
	 */
	private static function sanitize_gtm_id( $id ) {
		$id = sanitize_text_field( $id );

		// Must match GTM-XXXXXXX format.
		if ( preg_match( '/^GTM-[A-Z0-9]+$/i', $id ) ) {
			return strtoupper( $id );
		}

		return '';
	}

	/**
	 * Get default settings
	 *
	 * @return array Default settings
	 */
	public static function get_defaults() {
		return self::$defaults;
	}
}
