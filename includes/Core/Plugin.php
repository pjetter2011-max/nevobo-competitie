<?php
declare(strict_types=1);

namespace NevoboCompetitie\Core;

defined('ABSPATH') || exit;

use NevoboCompetitie\Admin\Settings;
use NevoboCompetitie\Admin\SettingsPage;
use NevoboCompetitie\Shortcodes\DeveloperShortcode;
use NevoboCompetitie\Shortcodes\ProgrammaShortcode;
use NevoboCompetitie\Shortcodes\StandingsShortcode;

/**
 * Centrale plugin bootstrap.
 *
 * Version: 1.3.2
 *
 * Changelog:
 * - ProgrammaShortcode geregistreerd.
 * - StandingsShortcode registreert nu ook de shortcode.
 * - DeveloperShortcode alleen bij WP_DEBUG.
 * - Settings en SettingsPage blijven ongewijzigd.
 */
final class Plugin
{
    private Settings $settings;
    private SettingsPage $settingsPage;

    public function __construct()
    {
        $this->settings = new Settings();
        $this->settingsPage = new SettingsPage($this->settings);
    }

    public function register(): void
    {
        $this->registerAdmin();
        $this->registerShortcodes();
    }

    private function registerAdmin(): void
    {
        if (! is_admin()) {
            return;
        }

        $this->settings->register();
        $this->settingsPage->register();
    }

    private function registerShortcodes(): void
    {
        (new ProgrammaShortcode())->register();

        new StandingsShortcode();
        
        if (defined('WP_DEBUG') && WP_DEBUG) {
            (new DeveloperShortcode())->register();
        }
    }
}