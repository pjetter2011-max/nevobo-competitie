<?php
/**
 * Plugin Name:       Nevobo Competitie
 * Plugin URI:        https://github.com/pjetter2011-max/nevobo-competitie
 * Description:       Toont officiële Nederlandse volleybalcompetitiegegevens binnen WordPress.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      8.1
 * Author:            Nevobo Competitie Contributors
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       nevobo-competitie
 * Domain Path:       /languages
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/*
|--------------------------------------------------------------------------
| Plugin constants
|--------------------------------------------------------------------------
*/

define('NVCMP_VERSION', '1.0.0');
define('NVCMP_PLUGIN_FILE', __FILE__);
define('NVCMP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('NVCMP_PLUGIN_URL', plugin_dir_url(__FILE__));

/*
|--------------------------------------------------------------------------
| Simple PSR-4 Autoloader
|--------------------------------------------------------------------------
*/

spl_autoload_register(
    static function (string $class): void {
        $prefix = 'NevoboCompetitie\\';

        if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
            return;
        }

        $relativeClass = substr(
            $class,
            strlen($prefix)
        );

        $file = NVCMP_PLUGIN_DIR
            . 'includes/'
            . str_replace('\\', '/', $relativeClass)
            . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
);

/*
|--------------------------------------------------------------------------
| Load bootstrap
|--------------------------------------------------------------------------
*/

require_once NVCMP_PLUGIN_DIR . 'includes/Core/Plugin.php';

/*
|--------------------------------------------------------------------------
| Start plugin
|--------------------------------------------------------------------------
*/

function nvcmp_start_plugin(): void
{
    $plugin = new NevoboCompetitie\Core\Plugin();
    $plugin->register();
}

add_action(
    'plugins_loaded',
    'nvcmp_start_plugin'
);

/*
|--------------------------------------------------------------------------
| Plugin activation
|--------------------------------------------------------------------------
*/

function nvcmp_activate_plugin(): void
{
    update_option(
        'nvcmp_version',
        NVCMP_VERSION
    );

    if (
        false === get_option(
            NevoboCompetitie\Admin\Settings::OPTION_NAME,
            false
        )
    ) {
        add_option(
            NevoboCompetitie\Admin\Settings::OPTION_NAME,
            NevoboCompetitie\Admin\Settings::get_defaults(),
            '',
            false
        );
    }
}

register_activation_hook(
    __FILE__,
    'nvcmp_activate_plugin'
);