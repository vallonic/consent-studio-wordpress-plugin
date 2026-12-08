/**
 * Consent Studio CMP - Admin Settings JavaScript
 *
 * Handles tab navigation, regional defaults, and form interactions.
 *
 * @package ConsentStudio\CMP
 * @since 1.0.0
 */

(function($) {
	'use strict';

	/**
	 * Settings Page Controller
	 */
	const ConsentStudioSettings = {
		regionalIndex: 0,

		/**
		 * Initialize
		 */
		init: function() {
			this.setupNotifications();
			this.setupTabs();
			this.setupRegionalDefaults();
			this.setupFormValidation();
			this.setupUnsavedChangesWarning();
		},

		/**
		 * Setup notification auto-dismiss
		 */
		setupNotifications: function() {
			const $notification = $('.cs-notification');
			if ($notification.length) {
				setTimeout(function() {
					$notification.addClass('cs-notification-fade-out');
					setTimeout(function() {
						$notification.remove();
					}, 300); // Wait for fade out transition
				}, 3000); // Show for 3 seconds
			}
		},

		/**
		 * Setup tab navigation
		 */
		setupTabs: function() {
			$('.cs-nav-tabs a').on('click', function(e) {
				// If this is a navigation click, don't prevent default
				// (let WordPress handle the URL change)
				return true;
			});

			// Show the correct tab based on URL parameter
			const urlParams = new URLSearchParams(window.location.search);
			const activeTab = urlParams.get('tab') || 'general';

			$('.cs-tab-pane').removeClass('active');
			$('#tab-' + activeTab).addClass('active');
		},

		/**
		 * Setup regional defaults add/remove functionality
		 */
		setupRegionalDefaults: function() {
			const self = this;

			// Set initial index based on existing items
			this.regionalIndex = $('#regional-defaults-container .cs-regional-item').length;

			// Add region button
			$('#add-region').on('click', function(e) {
				e.preventDefault();
				self.addRegionalItem();
			});

			// Remove region button (delegated event for dynamic elements)
			$(document).on('click', '.cs-remove-region', function(e) {
				e.preventDefault();
				self.removeRegionalItem($(this).closest('.cs-regional-item'));
			});
		},

		/**
		 * Add a new regional item
		 */
		addRegionalItem: function() {
			const template = $('#regional-item-template').html();
			const html = template.replace(/__INDEX__/g, this.regionalIndex);

			// Hide empty state if visible
			$('#regional-empty-state').hide();

			// Add the new item
			$('#regional-defaults-container').append(html);

			// Increment index
			this.regionalIndex++;

			// Focus the region input
			$('#regional-defaults-container .cs-regional-item:last-child input[type="text"]').focus();
		},

		/**
		 * Remove a regional item
		 */
		removeRegionalItem: function($item) {
			$item.fadeOut(300, function() {
				$(this).remove();

				// Show empty state if no items left
				if ($('#regional-defaults-container .cs-regional-item').length === 0) {
					$('#regional-empty-state').show();
				}
			});
		},

		/**
		 * Setup form validation
		 */
		setupFormValidation: function() {
			const self = this;

			$('.cs-settings-form').on('submit', function(e) {
				let isValid = true;
				const errors = [];

				// Validate GTM Container ID format if auto-inject is enabled
				const gtmAutoInject = $('#gtm_auto_inject').is(':checked');
				const gtmContainerId = ($('#gtm_container_id').val() || '').trim(); // Absent outside legacy mode.

				if (gtmAutoInject && gtmContainerId) {
					const gtmPattern = /^GTM-[A-Z0-9]+$/i;
					if (!gtmPattern.test(gtmContainerId)) {
						isValid = false;
						errors.push('GTM Container ID must be in format: GTM-XXXXXXX');
						$('#gtm_container_id').css('border-color', '#d63638');
					}
				}

				// Validate regional codes
				$('input[name^="regional_defaults"][name$="[region]"]').each(function() {
					const regionValue = $(this).val().trim();
					if (regionValue) {
						const codes = regionValue.split(',').map(s => s.trim());
						const invalidCodes = codes.filter(code => !/^[A-Z]{2}$/i.test(code));

						if (invalidCodes.length > 0) {
							isValid = false;
							errors.push('Invalid region code(s): ' + invalidCodes.join(', ') + '. Use ISO 3166-1 alpha-2 codes (e.g., US, GB, CA).');
							$(this).css('border-color', '#d63638');
						}
					}
				});

				// Validate wait_for_update range
				const waitTime = parseInt($('#gcm_wait_for_update').val());
				if (waitTime < 0 || waitTime > 10000) {
					isValid = false;
					errors.push('Wait for Update must be between 0 and 10000 milliseconds.');
					$('#gcm_wait_for_update').css('border-color', '#d63638');
				}

				// Show errors if validation failed
				if (!isValid) {
					e.preventDefault();
					alert('Please fix the following errors:\n\n' + errors.join('\n'));
					return false;
				}

				return true;
			});

			// Reset error styling on input
			$('input, select').on('input change', function() {
				$(this).css('border-color', '');
			});
		},

		/**
		 * Setup unsaved changes warning
		 */
		setupUnsavedChangesWarning: function() {
			let formChanged = false;

			$('.cs-settings-form input, .cs-settings-form select').on('change', function() {
				formChanged = true;
			});

			$(window).on('beforeunload', function(e) {
				if (formChanged) {
					const message = 'You have unsaved changes. Are you sure you want to leave?';
					e.returnValue = message;
					return message;
				}
			});

			$('.cs-settings-form').on('submit', function() {
				formChanged = false;
			});
		}
	};

	/**
	 * Initialize when DOM is ready
	 */
	$(document).ready(function() {
		ConsentStudioSettings.init();
	});

})(jQuery);
