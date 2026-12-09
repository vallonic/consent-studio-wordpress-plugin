<?php
/**
 * Settings Page Template
 *
 * 🇳🇱 Built in the Netherlands
 * 🇪🇺 100% European-owned infrastructure
 *
 * Questions? support@consent.studio
 * Documentation: https://learn.consent.studio
 *
 * @package ConsentStudio\CMP
 * @since 1.0.0
 *
 * @var array $settings Current plugin settings
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// phpcs:disable WordPress.WP.GlobalVariablesOverride.Prohibited -- Included from Admin_Settings::render_settings_page(), so these variables are local to that method.

// Get current tab.
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display logic, no actions performed.
$current_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';

$legacy         = 'legacy' === $settings['mode'];
$snippet        = \ConsentStudio\CMP\Snippet_Client::stored();
$snippet_status = \ConsentStudio\CMP\Snippet_Client::status();
$domain         = \ConsentStudio\CMP\Snippet_Client::domain();

if ( ! $legacy ) {
	$current_tab = 'general';
}

// Display admin notices.
// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only display of success/error message.
if ( isset( $_GET['updated'] ) ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'true' === $_GET['updated'] ) {
		?>
		<div class="cs-notification cs-notification-success">
			<p><?php esc_html_e( 'Settings saved successfully.', 'consent-studio-cmp' ); ?></p>
		</div>
		<?php
	} else {
		?>
		<div class="cs-notification cs-notification-error">
			<p><?php esc_html_e( 'Failed to save settings. Please try again.', 'consent-studio-cmp' ); ?></p>
		</div>
		<?php
	}
}
?>

<div class="wrap consent-studio-cmp-settings">
	<div class="cs-settings-header">
		<div class="cs-title-section">
			<h1><?php esc_html_e( 'Consent Studio CMP', 'consent-studio-cmp' ); ?></h1>
		</div>

		<!-- Tabs Navigation -->
		<nav class="cs-tabs-wrapper" aria-label="Settings navigation">
			<a href="?page=<?php echo esc_attr( \ConsentStudio\CMP\Admin\Admin_Settings::PAGE_SLUG ); ?>&tab=general"
			   class="cs-tab <?php echo 'general' === $current_tab ? 'active' : ''; ?>"
			   <?php echo 'general' === $current_tab ? 'aria-current="true"' : ''; ?>>
				<?php esc_html_e( 'General', 'consent-studio-cmp' ); ?>
			</a>
			<?php if ( $legacy ) : ?>
			<a href="?page=<?php echo esc_attr( \ConsentStudio\CMP\Admin\Admin_Settings::PAGE_SLUG ); ?>&tab=google-consent-mode"
			   class="cs-tab <?php echo 'google-consent-mode' === $current_tab ? 'active' : ''; ?>"
			   <?php echo 'google-consent-mode' === $current_tab ? 'aria-current="true"' : ''; ?>>
				<?php esc_html_e( 'Google Consent Mode', 'consent-studio-cmp' ); ?>
			</a>
			<a href="?page=<?php echo esc_attr( \ConsentStudio\CMP\Admin\Admin_Settings::PAGE_SLUG ); ?>&tab=gtm"
			   class="cs-tab <?php echo 'gtm' === $current_tab ? 'active' : ''; ?>"
			   <?php echo 'gtm' === $current_tab ? 'aria-current="true"' : ''; ?>>
				<?php esc_html_e( 'GTM Integration', 'consent-studio-cmp' ); ?>
			</a>
			<?php endif; ?>
			<a href="https://consent.studio/app" target="_blank" rel="noopener noreferrer" class="cs-tab cs-tab-external">
				<?php esc_html_e( 'Open Dashboard', 'consent-studio-cmp' ); ?>
				<i class="ph ph-arrow-square-out" style="margin-left: 4px; font-size: 14px; vertical-align: middle;"></i>
			</a>
		</nav>
	</div>

	<form method="post" action="" class="cs-settings-form">
		<?php wp_nonce_field( 'consent_studio_cmp_save_settings' ); ?>

		<!-- Tab Content -->
		<div class="cs-tab-content">

			<!-- General Tab -->
			<div class="cs-tab-pane <?php echo 'general' === $current_tab ? 'active' : ''; ?>" id="tab-general">

				<!-- Subscription Info Card -->
				<div class="cs-info-card cs-subscription-notice">
					<i class="ph ph-info" style="font-size: 20px; color: #37b79f; flex-shrink: 0; margin-top: 2px;"></i>
					<div>
						<p>
							<?php
							printf(
								/* translators: %s: link to Consent Studio website */
								esc_html__( 'An active subscription is required to use Consent Studio CMP. Visit %s to subscribe.', 'consent-studio-cmp' ),
								'<a href="https://consent.studio" target="_blank" rel="noopener noreferrer"><strong>https://consent.studio</strong></a>'
							);
							?>
						</p>
					</div>
				</div>

				<!-- Installation Card -->
				<div class="cs-card">
					<h2><?php esc_html_e( 'Installation', 'consent-studio-cmp' ); ?></h2>

					<?php if ( $legacy ) : ?>
						<div class="cs-info-card">
							<i class="ph ph-warning" style="font-size: 20px; color: #d97706; flex-shrink: 0; margin-top: 2px;"></i>
							<div>
								<p><?php esc_html_e( 'This site still uses the Google Consent Mode and Google Tag Manager settings from this plugin (the Google Consent Mode and GTM Integration tabs). With the dashboard settings, the plugin loads exactly what the installation guide in your Consent Studio dashboard shows for this domain, including IAB TCF and Launcher.', 'consent-studio-cmp' ); ?></p>
								<p><?php esc_html_e( 'Before you switch: set the same Google Tag Manager container and consent settings in the installation guide in your dashboard. Settings that exist only in this plugin stop applying.', 'consent-studio-cmp' ); ?></p>
								<p><?php submit_button( __( 'Switch to dashboard settings', 'consent-studio-cmp' ), 'secondary', 'consent_studio_cmp_use_dashboard', false ); ?></p>
							</div>
						</div>
					<?php endif; ?>

					<table class="form-table" role="presentation">
						<?php if ( ! $legacy ) : ?>
							<tr>
								<th scope="row"><?php esc_html_e( 'Status', 'consent-studio-cmp' ); ?></th>
								<td>
									<?php if ( $snippet ) : ?>
										<p>
											<?php
											if ( 'launcher' === $snippet['target'] ) {
												esc_html_e( 'Loads Launcher (consent banner and tags).', 'consent-studio-cmp' );
											} else {
												esc_html_e( 'Loads the consent banner.', 'consent-studio-cmp' );
											}
											echo ' ';
											if ( false !== strpos( $snippet['html'], '__tcfapi' ) ) {
												esc_html_e( 'IAB TCF is on: the IAB script runs first.', 'consent-studio-cmp' );
											}
											?>
										</p>
										<p class="description">
											<?php
											printf(
												/* translators: %s: time since the last update, e.g. "5 mins" */
												esc_html__( 'Installation code from your dashboard, updated %s ago. It updates by itself twice a day.', 'consent-studio-cmp' ),
												esc_html( human_time_diff( (int) $snippet['fetched_at'] ) )
											);
											?>
										</p>
									<?php else : ?>
										<p><?php esc_html_e( 'Not loaded from your dashboard yet. Until then the plugin loads the consent banner with the standard Google Consent Mode defaults.', 'consent-studio-cmp' ); ?></p>
									<?php endif; ?>

									<?php
									$status_result = isset( $snippet_status['result'] ) ? $snippet_status['result'] : '';
									$status_text   = '';

									if ( 'unknown_domain' === $status_result ) {
										/* translators: %s: domain name */
										$status_text = sprintf( __( 'Consent Studio does not know %s. Add this domain in your dashboard, or enter the domain you registered below.', 'consent-studio-cmp' ), $domain );
									} elseif ( 'request_failed' === $status_result || 'invalid_response' === $status_result ) {
										$status_text = __( 'The last update from Consent Studio failed. The plugin keeps using the code it had and tries again later.', 'consent-studio-cmp' );
									} elseif ( 'no_domain' === $status_result ) {
										$status_text = __( 'This site has no domain to look up. Enter the domain you registered below.', 'consent-studio-cmp' );
									}

									if ( '' !== $status_text ) :
										?>
										<p class="description" style="color: #b32d2e;"><?php echo esc_html( $status_text ); ?></p>
									<?php endif; ?>

									<p>
										<?php submit_button( __( 'Refresh now', 'consent-studio-cmp' ), 'secondary', 'consent_studio_cmp_refresh', false ); ?>
										<a href="https://consent.studio/app" target="_blank" rel="noopener noreferrer" class="button button-link">
											<?php esc_html_e( 'Change it in the installation guide in your dashboard', 'consent-studio-cmp' ); ?>
										</a>
									</p>
								</td>
							</tr>
						<?php endif; ?>

						<tr>
							<th scope="row">
								<label for="domain">
									<?php esc_html_e( 'Consent Studio domain', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<?php esc_html_e( 'Leave empty to use this site\'s own domain. Fill it in when this site runs under another domain than the one registered in Consent Studio, such as a staging site.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<input type="text" name="domain" id="domain" class="regular-text"
								       value="<?php echo esc_attr( $settings['domain'] ); ?>"
								       placeholder="<?php echo esc_attr( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ); ?>">
							</td>
						</tr>

						<?php if ( $legacy ) : ?>
							<tr>
								<th scope="row">
									<label for="debug"><?php esc_html_e( 'Debug Mode', 'consent-studio-cmp' ); ?></label>
								</th>
								<td>
									<label class="cs-toggle">
										<input type="checkbox" name="debug" id="debug" value="1" <?php checked( $settings['debug'] ); ?>>
										<span class="cs-toggle-slider"></span>
									</label>
									<p class="description">
										<?php esc_html_e( 'Enable debug mode to log consent events to the browser console. Useful for development and troubleshooting.', 'consent-studio-cmp' ); ?>
									</p>
								</td>
							</tr>
						<?php endif; ?>
					</table>
				</div>

				<!-- Info Cards Grid -->
				<div class="cs-info-cards-grid">
					<!-- Dashboard Features Card -->
					<div class="cs-info-card-box">
						<h3><?php esc_html_e( 'Open Dashboard', 'consent-studio-cmp' ); ?></h3>
						<div class="cs-card-content">
							<p><?php esc_html_e( 'Configure advanced features in your Consent Studio dashboard:', 'consent-studio-cmp' ); ?></p>
							<ul class="cs-features-list">
								<li><i class="ph-fill ph-check-circle"></i><?php esc_html_e( 'View consent statistics', 'consent-studio-cmp' ); ?></li>
								<li><i class="ph-fill ph-check-circle"></i><?php esc_html_e( 'Configure geotargeting', 'consent-studio-cmp' ); ?></li>
								<li><i class="ph-fill ph-check-circle"></i><?php esc_html_e( 'Customize banner behaviour', 'consent-studio-cmp' ); ?></li>
								<li><i class="ph-fill ph-check-circle"></i><?php esc_html_e( 'Manage translations', 'consent-studio-cmp' ); ?></li>
								<li><i class="ph-fill ph-check-circle"></i><?php esc_html_e( 'Manage integrations', 'consent-studio-cmp' ); ?></li>
							</ul>
						</div>
						<a href="https://consent.studio/app" target="_blank" rel="noopener noreferrer" class="button button-primary">
							<?php esc_html_e( 'Open Dashboard', 'consent-studio-cmp' ); ?>
						</a>
					</div>

					<!-- European Infrastructure & Pricing Card -->
					<div class="cs-info-card-box cs-badge-card">
						<div class="cs-badge-card-header">
							<h3><?php esc_html_e( '100% European Infrastructure', 'consent-studio-cmp' ); ?></h3>
						</div>
						<p><?php esc_html_e( 'All data is stored and processed within the European Union, ensuring full GDPR compliance.', 'consent-studio-cmp' ); ?></p>

						<h3><?php esc_html_e( 'Transparent Pricing', 'consent-studio-cmp' ); ?></h3>
						<p><?php esc_html_e( 'Choose between Essential and Professional plans. Both include unlimited views, pages, sessions and no hidden costs.', 'consent-studio-cmp' ); ?></p>
						<a href="https://consent.studio/pricing" target="_blank" rel="noopener noreferrer" class="button button-secondary">
							<?php esc_html_e( 'View Pricing', 'consent-studio-cmp' ); ?>
						</a>
					</div>

					<!-- Combined Column: Team Card + WP Consent API -->
					<div class="cs-combined-column">
						<!-- Team Card -->
						<div class="cs-info-card-box cs-team-card">
							<div class="cs-team-background"></div>
							<div class="cs-team-content">
								<h3><?php esc_html_e( 'Built in the Netherlands', 'consent-studio-cmp' ); ?></h3>
								<p><?php esc_html_e( 'Our dedicated team is committed to building the best consent management platform for European businesses of all sizes. Our experienced team is located in Tilburg, the Netherlands.', 'consent-studio-cmp' ); ?></p>
							</div>
						</div>

						<!-- WP Consent API & Integrations Card -->
						<div class="cs-info-card-box">
							<h3><?php esc_html_e( 'WP Consent API & Other Integrations', 'consent-studio-cmp' ); ?></h3>
							<p><?php esc_html_e( 'The WP Consent API and other integrations can be enabled through your Consent Studio dashboard. The WordPress Consent API will already be enabled for you when our platform recognizes your site to be WordPress-backed when you register with us.', 'consent-studio-cmp' ); ?></p>
							<a href="https://consent.studio/app" target="_blank" rel="noopener noreferrer" class="button button-secondary">
								<?php esc_html_e( 'Open Dashboard', 'consent-studio-cmp' ); ?>
							</a>
						</div>
					</div>
				</div>

			</div>

			<?php if ( $legacy ) : ?>
			<!-- Google Consent Mode Tab -->
			<div class="cs-tab-pane <?php echo 'google-consent-mode' === $current_tab ? 'active' : ''; ?>" id="tab-google-consent-mode">
				<div class="cs-card">
					<h2><?php esc_html_e( 'Google Consent Mode v2', 'consent-studio-cmp' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="gcm_enabled">
									<?php esc_html_e( 'Enable Google Consent Mode', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<strong><?php esc_html_e( 'Recommended: Enabled', 'consent-studio-cmp' ); ?></strong><br>
											<?php esc_html_e( 'Google Consent Mode v2 allows Google tags to adjust their behavior based on user consent. This ensures compliance while still providing valuable insights through cookieless pings.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<label class="cs-toggle">
									<input type="checkbox" name="gcm_enabled" id="gcm_enabled" value="1" <?php checked( $settings['google_consent_mode']['enabled'] ); ?>>
									<span class="cs-toggle-slider"></span>
								</label>
								<p class="description">
									<?php esc_html_e( 'Enable Google Consent Mode v2 integration for enhanced privacy controls with Google services.', 'consent-studio-cmp' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="gcm_wait_for_update">
									<?php esc_html_e( 'Wait for Update', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<strong><?php esc_html_e( 'Recommended: 500ms', 'consent-studio-cmp' ); ?></strong><br>
											<?php esc_html_e( 'Delays Google tags from firing to wait for user consent. 500ms balances user experience with consent collection. Increase if your banner needs more time to load.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<input type="number" name="gcm_wait_for_update" id="gcm_wait_for_update"
								       value="<?php echo esc_attr( $settings['google_consent_mode']['wait_for_update'] ); ?>"
								       min="0" max="10000" step="100" class="small-text">
								<span><?php esc_html_e( 'milliseconds', 'consent-studio-cmp' ); ?></span>
								<p class="description">
									<?php esc_html_e( 'Time in milliseconds to wait for consent update before sending initial page view. Default: 500ms.', 'consent-studio-cmp' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="gcm_ads_data_redaction">
									<?php esc_html_e( 'Ads Data Redaction', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<strong><?php esc_html_e( 'Recommended: Enabled', 'consent-studio-cmp' ); ?></strong><br>
											<?php esc_html_e( 'Redacts ads-related URL parameters when ad_storage is denied. Helps ensure compliance with privacy regulations by removing advertising identifiers from network requests.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<label class="cs-toggle">
									<input type="checkbox" name="gcm_ads_data_redaction" id="gcm_ads_data_redaction" value="1" <?php checked( $settings['google_consent_mode']['ads_data_redaction'] ); ?>>
									<span class="cs-toggle-slider"></span>
								</label>
								<p class="description">
									<?php esc_html_e( 'Redact ads-related data when ad storage consent is denied.', 'consent-studio-cmp' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="gcm_url_passthrough">
									<?php esc_html_e( 'URL Passthrough', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<strong><?php esc_html_e( 'Recommended: Disabled', 'consent-studio-cmp' ); ?></strong><br>
											<?php esc_html_e( 'Passes ad click and client information through URL parameters when cookies are unavailable. Only enable if required for specific campaigns. May expose identifiers in URLs.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<label class="cs-toggle">
									<input type="checkbox" name="gcm_url_passthrough" id="gcm_url_passthrough" value="1" <?php checked( $settings['google_consent_mode']['url_passthrough'] ); ?>>
									<span class="cs-toggle-slider"></span>
								</label>
								<p class="description">
									<?php esc_html_e( 'Pass ad click, client ID, and session ID information through URLs when cookies are not available.', 'consent-studio-cmp' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>

				<div class="cs-card">
					<h3><?php esc_html_e( 'Default Consent States', 'consent-studio-cmp' ); ?></h3>
					<p class="description" style="margin-bottom: 20px;">
						<?php esc_html_e( 'Configure the default consent states before user interaction. These will be applied globally unless overridden by regional settings.', 'consent-studio-cmp' ); ?>
					</p>

					<div class="cs-consent-groups-grid">
					<?php
					$consent_groups = array(
						'functional' => array(
							'title' => __('"Functional"', 'consent-studio-cmp'),
							'types' => array(
								'functionality_storage'   => __( 'Functionality Storage', 'consent-studio-cmp' ),
								'personalization_storage' => __( 'Personalization Storage', 'consent-studio-cmp' ),
								'security_storage'        => __( 'Security Storage', 'consent-studio-cmp' ),
							),
						),
						'analytics' => array(
							'title' => __('"Analytics"', 'consent-studio-cmp'),
							'types' => array(
								'analytics_storage'  => __( 'Analytics Storage', 'consent-studio-cmp' ),
							),
						),
						'marketing' => array(
							'title' => __('"Marketing & Social Media"', 'consent-studio-cmp'),
							'types' => array(
								'ad_storage'         => __( 'Ad Storage', 'consent-studio-cmp' ),
								'ad_user_data'       => __( 'Ad User Data', 'consent-studio-cmp' ),
								'ad_personalization' => __( 'Ad Personalization', 'consent-studio-cmp' ),
							),
						),
					);

					$consent_tooltips = array(
						'ad_storage'              => array(
							'recommendation' => __( 'Denied', 'consent-studio-cmp' ),
							'description'    => __( 'Controls cookies used for advertising purposes. Set to denied by default for GDPR compliance. Users can grant consent through the banner.', 'consent-studio-cmp' ),
						),
						'ad_user_data'            => array(
							'recommendation' => __( 'Denied', 'consent-studio-cmp' ),
							'description'    => __( 'Controls sending user data to Google for advertising. Must be denied by default to comply with GDPR requirements for user consent.', 'consent-studio-cmp' ),
						),
						'ad_personalization'      => array(
							'recommendation' => __( 'Denied', 'consent-studio-cmp' ),
							'description'    => __( 'Controls personalized advertising. Requires explicit user consent under GDPR. Set to denied to ensure compliance.', 'consent-studio-cmp' ),
						),
						'analytics_storage'       => array(
							'recommendation' => __( 'Denied', 'consent-studio-cmp' ),
							'description'    => __( 'Controls cookies for analytics like Google Analytics. While some argue legitimate interest, best practice is to require consent for analytics cookies.', 'consent-studio-cmp' ),
						),
						'functionality_storage'   => array(
							'recommendation' => __( 'Granted', 'consent-studio-cmp' ),
							'description'    => __( 'Controls cookies essential for website functionality (login, preferences, cart). Can be granted by default as strictly necessary for the service requested by the user.', 'consent-studio-cmp' ),
						),
						'personalization_storage' => array(
							'recommendation' => __( 'Granted', 'consent-studio-cmp' ),
							'description'    => __( 'Controls cookies for personalizing content (language, region). Generally considered essential for good UX and can be granted by default.', 'consent-studio-cmp' ),
						),
						'security_storage'        => array(
							'recommendation' => __( 'Granted', 'consent-studio-cmp' ),
							'description'    => __( 'Controls cookies for security features (CSRF tokens, fraud prevention). Essential for protecting users and can be granted by default.', 'consent-studio-cmp' ),
						),
					);

					foreach ( $consent_groups as $group_key => $group ) :
						?>
						<fieldset class="cs-consent-fieldset">
							<legend><?php echo esc_html( $group['title'] ); ?></legend>
							<table class="form-table" role="presentation">
								<?php
								foreach ( $group['types'] as $type => $label ) :
									$field_name = 'gcm_' . $type;
									$value = $settings['google_consent_mode']['defaults'][ $type ];
									$tooltip = $consent_tooltips[ $type ];
									?>
									<tr>
										<th scope="row">
											<label for="<?php echo esc_attr( $field_name ); ?>">
												<?php echo esc_html( $label ); ?>
												<span class="cs-tooltip">?
													<span class="cs-tooltip-content">
														<strong><?php
															/* translators: %s: recommended default value for the consent setting */
															printf( esc_html__( 'Recommended: %s', 'consent-studio-cmp' ), esc_html( $tooltip['recommendation'] ) );
														?></strong><br>
														<?php echo esc_html( $tooltip['description'] ); ?>
													</span>
												</span>
											</label>
										</th>
										<td>
											<select name="<?php echo esc_attr( $field_name ); ?>" id="<?php echo esc_attr( $field_name ); ?>">
												<option value="denied" <?php selected( $value, 'denied' ); ?>><?php esc_html_e( 'Denied', 'consent-studio-cmp' ); ?></option>
												<option value="granted" <?php selected( $value, 'granted' ); ?>><?php esc_html_e( 'Granted', 'consent-studio-cmp' ); ?></option>
											</select>
										</td>
									</tr>
								<?php endforeach; ?>
							</table>
						</fieldset>
					<?php endforeach; ?>
					</div>
				</div>

				<div class="cs-card">
					<h3><?php esc_html_e( 'Regional Consent Defaults', 'consent-studio-cmp' ); ?></h3>
					<p class="description" style="margin-bottom: 20px;">
						<?php esc_html_e( 'Override default consent states for specific regions. Use ISO 3166-1 alpha-2 country codes (e.g., US, CA, GB). Separate multiple codes with commas.', 'consent-studio-cmp' ); ?>
					</p>

					<div id="regional-defaults-container">
						<?php
						// Define all consent types for regional defaults
						$consent_types = array(
							'ad_storage'              => __( 'Ad Storage', 'consent-studio-cmp' ),
							'ad_user_data'            => __( 'Ad User Data', 'consent-studio-cmp' ),
							'ad_personalization'      => __( 'Ad Personalization', 'consent-studio-cmp' ),
							'analytics_storage'       => __( 'Analytics Storage', 'consent-studio-cmp' ),
							'functionality_storage'   => __( 'Functionality Storage', 'consent-studio-cmp' ),
							'personalization_storage' => __( 'Personalization Storage', 'consent-studio-cmp' ),
							'security_storage'        => __( 'Security Storage', 'consent-studio-cmp' ),
						);

						$regional_defaults = $settings['google_consent_mode']['regional_defaults'];
						if ( empty( $regional_defaults ) ) {
							?>
							<p class="cs-empty-state" id="regional-empty-state">
								<?php esc_html_e( 'No regional defaults configured. Click "Add Region" to create one.', 'consent-studio-cmp' ); ?>
							</p>
							<?php
						} else {
							foreach ( $regional_defaults as $index => $region ) :
								$region_codes = is_array( $region['region'] ) ? implode( ', ', $region['region'] ) : $region['region'];
								?>
								<div class="cs-regional-item">
									<div class="cs-regional-header">
										<label><?php esc_html_e( 'Region Codes', 'consent-studio-cmp' ); ?></label>
										<input type="text" name="regional_defaults[<?php echo esc_attr( $index ); ?>][region]"
										       value="<?php echo esc_attr( $region_codes ); ?>"
										       placeholder="US, CA, GB" class="regular-text">
										<button type="button" class="button cs-remove-region"><?php esc_html_e( 'Remove', 'consent-studio-cmp' ); ?></button>
									</div>
									<div class="cs-regional-consents">
										<?php foreach ( $consent_types as $type => $label ) : ?>
											<div class="cs-consent-field">
												<label><?php echo esc_html( $label ); ?></label>
												<select name="regional_defaults[<?php echo esc_attr( $index ); ?>][<?php echo esc_attr( $type ); ?>]">
													<option value="denied" <?php selected( $region[ $type ] ?? 'denied', 'denied' ); ?>><?php esc_html_e( 'Denied', 'consent-studio-cmp' ); ?></option>
													<option value="granted" <?php selected( $region[ $type ] ?? 'denied', 'granted' ); ?>><?php esc_html_e( 'Granted', 'consent-studio-cmp' ); ?></option>
												</select>
											</div>
										<?php endforeach; ?>
									</div>
								</div>
							<?php
							endforeach;
						}
						?>
					</div>

					<button type="button" id="add-region" class="button button-secondary">
						<i class="ph ph-plus" style="font-size: 18px; vertical-align: middle; margin-right: 4px;"></i>
						<?php esc_html_e( 'Add Region', 'consent-studio-cmp' ); ?>
					</button>
				</div>
			</div>

			<!-- GTM Integration Tab -->
			<div class="cs-tab-pane <?php echo 'gtm' === $current_tab ? 'active' : ''; ?>" id="tab-gtm">

				<!-- Info Notice -->
				<div class="cs-info-card">
					<i class="ph ph-info" style="font-size: 20px; color: #37b79f; flex-shrink: 0; margin-top: 2px;"></i>
					<div>
						<p>
							<?php esc_html_e( 'If you already use another plugin to load Google Tag Manager, you can skip this tab. Examples of plugins that can load GTM include Google Site Kit.', 'consent-studio-cmp' ); ?>
						</p>
					</div>
				</div>

				<div class="cs-card">
					<h2><?php esc_html_e( 'Google Tag Manager Integration', 'consent-studio-cmp' ); ?></h2>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="gtm_container_id">
									<?php esc_html_e( 'GTM Container ID', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<?php esc_html_e( 'Find your GTM container ID in your Google Tag Manager account. Format: GTM-XXXXXXX. Leave empty if you\'re adding GTM manually or through another plugin.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<input type="text" name="gtm_container_id" id="gtm_container_id"
								       value="<?php echo esc_attr( $settings['gtm']['container_id'] ); ?>"
								       placeholder="GTM-XXXXXXX" class="regular-text">
								<p class="description">
									<?php esc_html_e( 'Enter your Google Tag Manager container ID (format: GTM-XXXXXXX).', 'consent-studio-cmp' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="gtm_auto_inject">
									<?php esc_html_e( 'Auto-inject GTM Script', 'consent-studio-cmp' ); ?>
									<span class="cs-tooltip">?
										<span class="cs-tooltip-content">
											<strong><?php esc_html_e( 'Recommended: Only if not already installed', 'consent-studio-cmp' ); ?></strong><br>
											<?php esc_html_e( 'Enable this if you don\'t have GTM installed yet. The script will load after Consent Studio, ensuring consent is captured correctly. Don\'t enable if GTM is already installed by another method to avoid duplicate tags.', 'consent-studio-cmp' ); ?>
										</span>
									</span>
								</label>
							</th>
							<td>
								<label class="cs-toggle">
									<input type="checkbox" name="gtm_auto_inject" id="gtm_auto_inject" value="1" <?php checked( $settings['gtm']['auto_inject'] ); ?>>
									<span class="cs-toggle-slider"></span>
								</label>
								<p class="description">
									<?php esc_html_e( 'Automatically inject the Google Tag Manager script after the Consent Studio script. Requires a valid container ID.', 'consent-studio-cmp' ); ?>
								</p>
							</td>
						</tr>
					</table>
				</div>
			</div>

			<?php endif; ?>

		</div>

		<!-- Save Button -->
		<div class="cs-save-bar">
			<?php submit_button( __( 'Save Changes', 'consent-studio-cmp' ), 'primary', 'consent_studio_cmp_save', false ); ?>
		</div>
	</form>
</div>

<?php if ( $legacy ) : ?>
<!-- Regional Item Template (hidden) -->
<template id="regional-item-template">
	<div class="cs-regional-item">
		<div class="cs-regional-header">
			<label><?php esc_html_e( 'Region Codes', 'consent-studio-cmp' ); ?></label>
			<input type="text" name="regional_defaults[__INDEX__][region]"
			       value=""
			       placeholder="US, CA, GB" class="regular-text">
			<button type="button" class="button cs-remove-region"><?php esc_html_e( 'Remove', 'consent-studio-cmp' ); ?></button>
		</div>
		<div class="cs-regional-consents">
			<?php foreach ( $consent_types as $type => $label ) : ?>
				<div class="cs-consent-field">
					<label><?php echo esc_html( $label ); ?></label>
					<select name="regional_defaults[__INDEX__][<?php echo esc_attr( $type ); ?>]">
						<option value="denied"><?php esc_html_e( 'Denied', 'consent-studio-cmp' ); ?></option>
						<option value="granted"><?php esc_html_e( 'Granted', 'consent-studio-cmp' ); ?></option>
					</select>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</template>
<?php endif; ?>
