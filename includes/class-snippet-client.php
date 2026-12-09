<?php
/**
 * Snippet Client
 *
 * Fetches this site's installation snippet from Consent Studio and keeps the
 * last good copy.
 *
 * 🇳🇱 Built in the Netherlands
 * 🇪🇺 100% European-owned infrastructure
 *
 * Questions? support@consent.studio
 * Documentation: https://learn.consent.studio
 *
 * @package ConsentStudio\CMP
 * @since 2.0.0
 */

namespace ConsentStudio\CMP;

/**
 * Snippet Client Class
 *
 * Why the plugin asks Consent Studio instead of building the snippet itself:
 * 1.x carried its own copy of the loader, which fell behind the dashboard
 * (no IAB TCF stub, no Launcher). The snippet is now whatever the dashboard's
 * installation guide shows for this domain.
 *
 * It is fetched on activation, on update, when settings are saved, from the
 * "Refresh now" button and twice a day by WP-Cron. Never while a visitor's
 * page is being built: a slow or failing request must not slow a page down.
 * A failed fetch keeps the last good copy; with none, Script_Injector prints
 * its built-in loader.
 */
class Snippet_Client {

	/**
	 * Option holding the last good snippet. Autoloaded: read on every page.
	 *
	 * @var string
	 */
	const OPTION = 'consent_studio_cmp_snippet';

	/**
	 * Option holding the outcome of the last attempt (admin display only).
	 *
	 * @var string
	 */
	const STATUS_OPTION = 'consent_studio_cmp_snippet_status';

	/**
	 * WP-Cron hook that refreshes the snippet.
	 *
	 * @var string
	 */
	const CRON_HOOK = 'consent_studio_cmp_refresh_snippet';

	/**
	 * Endpoint, with the domain in place of %s.
	 *
	 * @var string
	 */
	const ENDPOINT = 'https://consent.studio/api/v1/public/site/%s/install.json';

	/**
	 * Response shape version this plugin understands.
	 *
	 * @var int
	 */
	const SUPPORTED_VERSION = 1;

	/**
	 * The domain the snippet is fetched for: the "Consent Studio domain"
	 * setting, or this site's own host.
	 *
	 * @return string
	 */
	public static function domain() {
		$override = Settings_Manager::get( 'domain', '' );

		if ( is_string( $override ) && '' !== $override ) {
			return $override;
		}

		$host = wp_parse_url( home_url(), PHP_URL_HOST );

		return is_string( $host ) ? strtolower( $host ) : '';
	}

	/**
	 * Fetch the snippet and store it when it is valid.
	 *
	 * @return bool Whether a new snippet was stored.
	 */
	public static function refresh() {
		$domain = self::domain();

		if ( '' === $domain ) {
			self::record_status( 'no_domain' );
			return false;
		}

		/**
		 * Filters the URL the installation snippet is fetched from.
		 *
		 * For testing against a local or staging Consent Studio only.
		 *
		 * @since 2.0.0
		 *
		 * @param string $url    Endpoint URL.
		 * @param string $domain Domain the snippet is fetched for.
		 */
		$url = apply_filters( 'consent_studio_cmp_snippet_url', sprintf( self::ENDPOINT, rawurlencode( $domain ) ), $domain );

		$response = wp_remote_get(
			$url,
			array(
				'timeout'    => 5,
				'user-agent' => 'ConsentStudioWordPress/' . CONSENT_STUDIO_CMP_VERSION,
				'headers'    => array( 'Accept' => 'application/json' ),
			)
		);

		if ( is_wp_error( $response ) ) {
			self::record_status( 'request_failed', $response->get_error_message() );
			return false;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );

		if ( 404 === $code ) {
			self::record_status( 'unknown_domain' );
			return false;
		}

		if ( 200 !== $code ) {
			/* translators: %d: HTTP status code */
			self::record_status( 'request_failed', sprintf( __( 'HTTP status %d', 'consent-studio-cmp' ), $code ) );
			return false;
		}

		$data = json_decode( wp_remote_retrieve_body( $response ), true );

		if ( ! self::is_valid( $data ) ) {
			self::record_status( 'invalid_response' );
			return false;
		}

		update_option(
			self::OPTION,
			array(
				'html'       => $data['html'],
				'target'     => $data['target'],
				'domain'     => $domain,
				'fetched_at' => time(),
			),
			'yes'
		);

		self::record_status( 'ok' );

		return true;
	}

	/**
	 * The stored snippet, if there is one for the current domain.
	 *
	 * A copy fetched for another domain (the setting changed, or the site
	 * moved) is ignored rather than printed.
	 *
	 * @return array|null { html, target, domain, fetched_at }
	 */
	public static function stored() {
		$stored = get_option( self::OPTION );

		if ( ! is_array( $stored ) || empty( $stored['html'] ) || ! isset( $stored['domain'] ) ) {
			return null;
		}

		if ( self::domain() !== $stored['domain'] ) {
			return null;
		}

		return $stored;
	}

	/**
	 * The outcome of the last attempt.
	 *
	 * @return array { result, detail, at }
	 */
	public static function status() {
		$status = get_option( self::STATUS_OPTION );

		return is_array( $status ) ? $status : array();
	}

	/**
	 * Run a refresh soon, from WP-Cron rather than the current request.
	 */
	public static function refresh_soon() {
		if ( ! wp_next_scheduled( self::CRON_HOOK . '_once' ) ) {
			wp_schedule_single_event( time(), self::CRON_HOOK . '_once' );
		}
	}

	/**
	 * Make sure the twice-daily refresh is scheduled.
	 */
	public static function ensure_scheduled() {
		if ( ! wp_next_scheduled( self::CRON_HOOK ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'twicedaily', self::CRON_HOOK );
		}
	}

	/**
	 * Remove every scheduled refresh.
	 */
	public static function unschedule() {
		wp_clear_scheduled_hook( self::CRON_HOOK );
		wp_clear_scheduled_hook( self::CRON_HOOK . '_once' );
	}

	/**
	 * Whether a decoded response is one this plugin can print.
	 *
	 * The html is printed as received: it comes from Consent Studio over
	 * HTTPS and is the same code the dashboard shows. The check only refuses
	 * something that is plainly not a snippet (an error page, an unknown
	 * response version).
	 *
	 * @param mixed $data Decoded JSON.
	 * @return bool
	 */
	private static function is_valid( $data ) {
		return is_array( $data )
			&& isset( $data['version'], $data['target'], $data['html'] )
			&& self::SUPPORTED_VERSION === $data['version']
			&& in_array( $data['target'], array( 'web_cmp', 'launcher' ), true )
			&& is_string( $data['html'] )
			&& 0 === strpos( ltrim( $data['html'] ), '<script' );
	}

	/**
	 * Store the outcome of an attempt.
	 *
	 * @param string $result Result code.
	 * @param string $detail Optional detail.
	 */
	private static function record_status( $result, $detail = '' ) {
		update_option(
			self::STATUS_OPTION,
			array(
				'result' => $result,
				'detail' => $detail,
				'at'     => time(),
			),
			'no'
		);
	}
}
