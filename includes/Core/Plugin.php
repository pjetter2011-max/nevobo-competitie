<?php
/**
 * Centrale pluginclass.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Core;

use NevoboCompetitie\Admin\Assets;
use NevoboCompetitie\Admin\Dashboard;
use NevoboCompetitie\Admin\Menu;
use NevoboCompetitie\Admin\Settings;
use NevoboCompetitie\Admin\SettingsPage;

defined( 'ABSPATH' ) || exit;

/**
 * Start en verbindt de onderdelen van de plugin.
 */
final class Plugin {

	/**
	 * Registreert alle pluginonderdelen.
	 */
	public function register(): void {
		$assets        = new Assets();
		$settings      = new Settings();
		$dashboard     = new Dashboard();
		$settings_page = new SettingsPage( $settings );
		$menu          = new Menu( $dashboard, $settings_page );

		$assets->register();
		$settings->register();
		$menu->register();
	}
}