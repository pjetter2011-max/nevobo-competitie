<?php
/**
 * Registreert het beheermenu van de plugin.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Beheert het WordPress-adminmenu.
 */
final class Menu {

	/**
	 * Dashboardcontroller.
	 *
	 * @var Dashboard
	 */
	private $dashboard;

	/**
	 * Controller van de instellingenpagina.
	 *
	 * @var SettingsPage
	 */
	private $settings_page;

	/**
	 * Maakt de menuclass aan.
	 *
	 * @param Dashboard    $dashboard     Dashboardcontroller.
	 * @param SettingsPage $settings_page Controller van de instellingenpagina.
	 */
	public function __construct( Dashboard $dashboard, SettingsPage $settings_page ) {
		$this->dashboard     = $dashboard;
		$this->settings_page = $settings_page;
	}

	/**
	 * Registreert de WordPress-hooks.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
	}

	/**
	 * Registreert het hoofdmenu en de submenu's.
	 */
	public function register_menu(): void {
		add_menu_page(
			__( 'Nevobo Competitie', 'nevobo-competitie' ),
			__( 'Nevobo Competitie', 'nevobo-competitie' ),
			'manage_options',
			'nevobo-competitie',
			array( $this->dashboard, 'render' ),
			'dashicons-list-view',
			58
		);

		add_submenu_page(
			'nevobo-competitie',
			__( 'Dashboard', 'nevobo-competitie' ),
			__( 'Dashboard', 'nevobo-competitie' ),
			'manage_options',
			'nevobo-competitie',
			array( $this->dashboard, 'render' )
		);

		add_submenu_page(
			'nevobo-competitie',
			__( 'Instellingen', 'nevobo-competitie' ),
			__( 'Instellingen', 'nevobo-competitie' ),
			'manage_options',
			Settings::PAGE_SLUG,
			array( $this->settings_page, 'render' )
		);
	}
}