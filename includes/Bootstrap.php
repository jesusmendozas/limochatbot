<?php

namespace IdeoLogix\DLMPluginPro;

use IdeoLogix\DigitalLicenseManagerUpdaterWP\Core\Configuration;
use IdeoLogix\DigitalLicenseManagerUpdaterWP\Main;

/**
 * Class Bootstrap
 * @package IdeoLogix\DLMPluginPro
 */
class Bootstrap
{
	/**
	 * The updater/activator instance
	 * @var Main
	 */
	protected $updater;

	/**
	 * Bootstrap constructor.
	 */
	public function __construct()
	{
		/**
		 * Setup the updater
		 */
		$this->setup_updater();

		/**
		 * Setup the admin menu
		 */
		add_action('admin_menu', array($this, 'setup_admin_menu'), 20);

		/**
		 * Setup plugin update messages
		 */
		add_action('in_plugin_update_message-' . plugin_basename(DLM_PLUGIN_PRO_FILE), [$this, 'show_upgrade_notification'], 10, 2);

		/**
		 * Some other functionality.
		 */
		add_shortcode('dlm_plugin_pro', array($this, 'do_plugin_shortcode'));
	}

	/**
	 * Set up the activator and plugin updater
	 */
	protected function setup_updater()
	{
		try {
			$labels = [
				'activator.no_permissions'                   => __('Sorry, you don\'t have enough permissions to manage these settings.', 'quick-quote'),
				'activator.license_removed'                  => __('License removed.', 'quick-quote'),
				'activator.invalid_action'                   => __('Invalid action.', 'quick-quote'),
				'activator.invalid_license_key'              => __('Please provide a valid product key.', 'quick-quote'),
				'activator.license_activated'                => __('Congratulations! Your key is valid and your product will receive future updates', 'quick-quote'),
				'activator.license_deactivated'              => __('The license key has been deactivated.', 'quick-quote'),
				'activator.activation_permanent'             => __('License :status. Permanent activation.', 'quick-quote'),
				'activator.activation_expires'               => __('License :status. Expires on :expires_at (:days_remaining days remaining).', 'quick-quote'),
				'activator.activation_deactivated_permanent' => __('License :status. Deactivated on :deactivated_at (Valid permanently)', 'quick-quote'),
				'activator.activation_deactivated_expires'   => __('License :status. Deactivated on :deactivated_at (:days_remaining days remaining)', 'quick-quote'),
				'activator.activation_expired_purchase'      => __('Your license is :status. To get regular updates and support, please <purchase_link>purchase the product</purchase_link>.', 'quick-quote'),
				'activator.activation_purchase'              => __('To get regular updates and support, please <purchase_link>purchase the product</purchase_link>.', 'quick-quote'),
				'activator.word_valid'                       => __('valid', 'quick-quote'),
				'activator.word_expired'                     => __('expired', 'quick-quote'),
				'activator.word_expired_or_invalid'          => __('expired or invalid', 'quick-quote'),
				'activator.word_deactivate'                  => __('Deactivate', 'quick-quote'),
				'activator.word_activate'                    => __('Activate', 'quick-quote'),
				'activator.word_reactivate'                  => __('Reactivate', 'quick-quote'),
				'activator.word_purchase'                    => __('Purchase', 'quick-quote'),
				'activator.word_renew'                       => __('Renew', 'quick-quote'),
				'activator.word_remove'                      => __('Remove', 'quick-quote'),
				'activator.word_product_key'                 => __('Product Key', 'quick-quote'),
				'activator.help_remove'                      => __('Remove the license key', 'quick-quote'),
				'activator.help_product_key'                 => __('Enter your product key', 'quick-quote'),
			];

			$this->updater = new Main(array(
				'id'              => DLM_PLUGIN_PRO_ID,
				'name'            => DLM_PLUGIN_PRO_BASENAME,
				'file'            => DLM_PLUGIN_PRO_FILE,
				'basename'        => DLM_PLUGIN_PRO_BASENAME,
				'version'         => DLM_PLUGIN_PRO_VERSION,
				'url_purchase'    => DLM_PLUGIN_PRO_URL,
				'url_settings'    => admin_url('admin.php?page=quick-quote-license'),
				'consumer_key'    => DLM_PLUGIN_PRO_ACTIVATOR_CONSUMER_KEY,
				'consumer_secret' => DLM_PLUGIN_PRO_ACTIVATOR_CONSUMER_SECRET,
				'api_url'         => DLM_PLUGIN_PRO_ACTIVATOR_URL,
				'prefix'          => 'qq',
				'labels'          => $labels,
				'mask_key_input'  => true,
			));
		} catch (\Exception $e) {
			error_log('Limo Luxury Error: ' . $e->getMessage());
			error_log('Limo Luxury Error trace: ' . $e->getTraceAsString());
		}
	}

	/**
	 * Show upgrade notification
	 */
	public function show_upgrade_notification($plugin_data, $response)
	{
		if (!empty($response->upgrade_notice)) {
			printf(
				'<br><span style="display: block; border-top: 1px solid #ccc; padding-top: 8px; margin-top: 8px; color: #646970;">%s</span>',
				sprintf(
					__('Update available! Upgrade now to get the latest features. If you don\'t have a premium license yet, you can get one for free %shere%s.', 'quick-quote'),
					'<a href="' . DLM_PLUGIN_PRO_URL . '" target="_blank">',
					'</a>'
				)
			);
		}
	}

	/**
	 * Setup admin menu
	 */
	public function setup_admin_menu()
	{
		/* License menu hidden
		add_submenu_page(
			'qq-chatbot',
			__('Limo Luxury License', 'quick-quote'),
			__('License', 'quick-quote'),
			'manage_options',
			'quick-quote-license',
			array($this, 'render_license_page')
		);
		*/
	}

	/**
	 * Render license page
	 */
	public function render_license_page()
	{
		if (!current_user_can('manage_options')) {
			wp_die(__('You do not have sufficient permissions to access this page.', 'quick-quote'));
		}

		echo '<div class="wrap">';
		echo '<h1>' . __('Limo Luxury — License', 'quick-quote') . '</h1>';

		echo '<div class="qq-form-group">';
		if ($this->updater && $this->updater->getActivator()) {
			$this->updater->getActivator()->renderActivationForm();
		} else {
			echo '<p>' . __('License system is not properly initialized.', 'quick-quote') . '</p>';
		}
		echo '</div>';

		echo '<style>
            .qq-form-group {
                background-color: #fff;
                padding: 20px;
                max-width: 800px;
                margin-top: 20px;
                border-radius: 4px;
                box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            }
            .qq-form-group input[type="text"] {
                width: 100%;
                max-width: 400px;
            }
            .qq-form-group .button {
                margin-top: 10px;
            }
        </style>';

		echo '</div>';
	}

	/**
	 * Implementa el shortcode del plugin
	 * @return string
	 */
	public function do_plugin_shortcode()
	{
		return 'Hello World.';
	}
}
