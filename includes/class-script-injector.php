<?php
/**
 * Script Injector
 *
 * Handles injection of Consent Studio scripts in the website head.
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
 * Script Injector Class
 */
class Script_Injector {

	/**
	 * Initialize the script injector
	 */
	public function init() {
		// Use extremely early priority to load before Site Kit and other plugins.
		add_action( 'wp_head', array( $this, 'inject_consent_script' ), -999999 );
	}

	/**
	 * Inject Consent Studio script in the head
	 */
	public function inject_consent_script() {
		$settings = Settings_Manager::get_settings();

		/*
		 * Dashboard mode: print the snippet the dashboard's installation
		 * guide shows for this domain, as fetched by Snippet_Client. It
		 * carries the IAB TCF stub on a TCF domain and loads Launcher
		 * instead of the banner when the guide is set to Launcher.
		 */
		if ( 'legacy' !== $settings['mode'] ) {
			$stored = Snippet_Client::stored();

			if ( null !== $stored ) {
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Installation snippet from Consent Studio, printed as the dashboard shows it.
				echo "\n" . $stored['html'] . "\n";
				return;
			}

			/*
			 * Nothing fetched yet (just installed or updated, or Consent
			 * Studio unreachable since). Print the built-in loader with
			 * the standard Google consent defaults, which is what 1.x
			 * printed by default, so no page goes without a banner or
			 * without consent defaults in the meantime.
			 */
			$settings = wp_parse_args(
				array(
					'debug'  => false,
					'domain' => $settings['domain'],
				),
				Settings_Manager::get_defaults()
			);
		}

		// Build window.bakery configuration.
		$config = $this->build_config( $settings );

		// Output the script.
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- generate_script() returns pre-escaped HTML/JS block.
		echo $this->generate_script( $config, $settings );
	}

	/**
	 * Build window.bakery configuration object
	 *
	 * @param array $settings Plugin settings.
	 * @return array Configuration object
	 */
	private function build_config( $settings ) {
		$config = array(
			'debug'        => $settings['debug'],
			'force_domain' => '' !== $settings['domain'] ? $settings['domain'] : null,
		);

		// Add Google Consent Mode configuration.
		if ( $settings['google_consent_mode']['enabled'] ) {
			$gcm = $settings['google_consent_mode'];

			// Build defaults array.
			$defaults = array();

			// Add global default.
			$default_entry = $gcm['defaults'];
			$defaults[] = $default_entry;

			// Add regional defaults.
			if ( ! empty( $gcm['regional_defaults'] ) ) {
				foreach ( $gcm['regional_defaults'] as $region ) {
					$defaults[] = $region;
				}
			}

			// If we only have one default with no region, use object instead of array.
			if ( count( $defaults ) === 1 && ! isset( $defaults[0]['region'] ) ) {
				$defaults = $defaults[0];
			}

			$config['googleConsentMode'] = array(
				'enabled'            => true,
				'wait_for_update'    => $gcm['wait_for_update'],
				'ads_data_redaction' => $gcm['ads_data_redaction'],
				'url_passthrough'    => $gcm['url_passthrough'],
				'defaults'           => $defaults,
			);
		}

		return $config;
	}

	/**
	 * Generate the complete script HTML
	 *
	 * @param array $config Configuration object.
	 * @param array $settings Plugin settings.
	 * @return string Script HTML
	 */
	private function generate_script( $config, $settings ) {
		ob_start();
		?>
<script type="text/javascript">
   /***********************************************
    * Consent Studio - European CMP
    * 🇳🇱 Built in the Netherlands
    * 🇪🇺 100% European-owned infrastructure
    *
    * Questions? support@consent.studio
    * Documentation: https://learn.consent.studio
    ***********************************************/

   /** Configuration */
   window.bakery = window.bakery || <?php echo $this->json_encode_config( $config ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON from wp_json_encode() with JSON_HEX_TAG, safe inside a script element. ?>;

   /** Consent Studio Implementation */
   (function(m,a,r,t,i,n){var g=window.bakery.googleConsentMode;
r=location;if(g&&g.enabled){window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}
m="granted";a="denied";i=g.defaults||{ad_storage:a,ad_user_data:a,ad_personalization:a,analytics_storage:a,functionality_storage:m,personalization_storage:m,security_storage:m};
if(r.hash.substr(1,7)=="cs-scan"){gtag("consent","default",{ad_storage:m,ad_user_data:m,ad_personalization:m,analytics_storage:m,functionality_storage:m,personalization_storage:m,security_storage:m,wait_for_update:g.wait_for_update})}else{if(Array.isArray(i)){for(t=0;t<i.length;t++){n=Object.assign({},i[t],{wait_for_update:g.wait_for_update});gtag("consent","default",n)}}else{gtag("consent","default",Object.assign({},i,{wait_for_update:g.wait_for_update}))}}
if(g.ads_data_redaction)gtag("set","ads_data_redaction",true);if(g.url_passthrough)gtag("set","url_passthrough",true);gtag("set","developer_id.dZTlmZj",true)}
if(window.bakery._loaded)return;window.bakery._loaded=1;n=document.createElement('script');n.src='https://consent.studio/'+(window.bakery.force_domain||r.hostname)+'/banner.js';document.head.appendChild(n)})();
</script>
<?php
		// Add GTM script if configured.
		if ( $settings['gtm']['auto_inject'] && ! empty( $settings['gtm']['container_id'] ) ) {
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- generate_gtm_script() returns pre-escaped HTML/JS block.
			echo $this->generate_gtm_script( $settings['gtm']['container_id'] );
		}

		return ob_get_clean();
	}

	/**
	 * JSON encode configuration with proper formatting
	 *
	 * @param array $config Configuration object.
	 * @return string JSON string
	 */
	private function json_encode_config( $config ) {
		// JSON_HEX_TAG keeps a "</script>" in a setting from closing the script element.
		$json = wp_json_encode(
			$config,
			JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
		);

		// Indent the JSON to match the script indentation (3 spaces).
		$lines = explode( "\n", $json );
		$indented = array();

		foreach ( $lines as $index => $line ) {
			// First line doesn't need extra indent.
			if ( 0 === $index ) {
				$indented[] = $line;
			} else {
				$indented[] = '   ' . $line;
			}
		}

		return implode( "\n", $indented );
	}

	/**
	 * Generate GTM script
	 *
	 * @param string $container_id GTM container ID.
	 * @return string GTM script HTML
	 */
	private function generate_gtm_script( $container_id ) {
		$container_id = esc_js( $container_id );

		ob_start();
		?>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js( $container_id ); ?>');</script>
<!-- End Google Tag Manager -->
<?php
		return ob_get_clean();
	}
}
