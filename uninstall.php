<?php
/**
 * Uninstall Script
 *
 * Runs when the plugin is deleted via the WordPress admin.
 * Removes all plugin data from the database.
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

// Prevent direct access.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Delete plugin options
 */
delete_option( 'consent_studio_cmp_settings' );
delete_option( 'consent_studio_cmp_snippet' );
delete_option( 'consent_studio_cmp_snippet_status' );
delete_option( 'consent_studio_cmp_version' );
wp_clear_scheduled_hook( 'consent_studio_cmp_refresh_snippet' );
wp_clear_scheduled_hook( 'consent_studio_cmp_refresh_snippet_once' );

/**
 * Clean up any transients or cached data
 */
delete_transient( 'consent_studio_cmp_cache' );

/**
 * For multisite installations, delete options from all sites
 */
if ( is_multisite() ) {
	global $wpdb;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Uninstall routine, acceptable for cleanup.
	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );

	foreach ( $blog_ids as $consent_studio_blog_id ) {
		switch_to_blog( $consent_studio_blog_id );

		delete_option( 'consent_studio_cmp_settings' );
		delete_option( 'consent_studio_cmp_snippet' );
		delete_option( 'consent_studio_cmp_snippet_status' );
		delete_option( 'consent_studio_cmp_version' );
		wp_clear_scheduled_hook( 'consent_studio_cmp_refresh_snippet' );
		wp_clear_scheduled_hook( 'consent_studio_cmp_refresh_snippet_once' );
		delete_transient( 'consent_studio_cmp_cache' );

		restore_current_blog();
	}
}
