<?php
/**
 * Controller van de instellingenpagina.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Toont de instellingenpagina.
 */
final class SettingsPage {

	/**
	 * Instellingenservice.
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 * Maakt de instellingenpagina aan.
	 *
	 * @param Settings $settings Instellingenservice.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Toont de instellingenpagina.
	 */
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__(
					'Je hebt onvoldoende rechten om deze pagina te bekijken.',
					'nevobo-competitie'
				)
			);
		}

		$data = array(
			'option_group'  => Settings::OPTION_GROUP,
			'option_name'   => Settings::OPTION_NAME,
			'page_slug'     => Settings::PAGE_SLUG,
			'settings'      => $this->settings->get_settings( true ),
			'dashboard_url' => admin_url( 'admin.php?page=nevobo-competitie' ),
		);

		include NVCMP_PLUGIN_DIR . 'templates/admin-settings.php';
	}
}