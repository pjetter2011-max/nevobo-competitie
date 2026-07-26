<?php
/**
 * Plugin Name:       Nevobo Competitie
 * Plugin URI:        https://github.com/pjetter2011-max/nevobo-competitie
 * Description:       Toont officiële Nederlandse volleybalcompetitiegegevens binnen WordPress.
 * Version:           0.1.0-alpha
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Nevobo Competitie Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nevobo-competitie
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'NVCMP_VERSION', '0.1.0-alpha' );
define( 'NVCMP_PLUGIN_FILE', __FILE__ );
define( 'NVCMP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'NVCMP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once NVCMP_PLUGIN_DIR . 'includes/Core/Plugin.php';

/**
 * Start de plugin nadat WordPress alle plugins heeft geladen.
 */
function nvcmp_start_plugin(): void {
	$plugin = new NevoboCompetitie\Core\Plugin();
	$plugin->register();
}

add_action( 'plugins_loaded', 'nvcmp_start_plugin' );

/**
 * Actie bij het activeren van de plugin.
 */
function nvcmp_activate_plugin(): void {
	update_option( 'nvcmp_version', NVCMP_VERSION );
}

register_activation_hook( __FILE__, 'nvcmp_activate_plugin' );