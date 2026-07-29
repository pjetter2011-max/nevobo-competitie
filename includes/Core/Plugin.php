<?php
declare(strict_types=1);

namespace NevoboCompetitie\Core;

defined('ABSPATH') || exit;

use NevoboCompetitie\Admin\Settings;
use NevoboCompetitie\Admin\SettingsPage;
use NevoboCompetitie\Shortcodes\DeveloperShortcode;
use NevoboCompetitie\Shortcodes\DeveloperApiTestShortcode;
use NevoboCompetitie\Shortcodes\ProgrammaShortcode;
use NevoboCompetitie\Shortcodes\StandingsShortcode;
use NevoboCompetitie\Shortcodes\UitslagenShortcode;


/**
 * Centrale plugin bootstrap.
 *
 * Version: 1.3.3
 *
 * Changelog:
 * - Frontend CSS automatisch geladen.
 * - Programma-, Uitslagen- en Standings-shortcodes geregistreerd.
 * - Developer-shortcode alleen in WP_DEBUG.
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
        $this->registerAssets();
        $this->registerShortcodes();
    }

    private function registerAdmin(): void
    {
        if (!is_admin()) {
            return;
        }

        $this->settings->register();
        $this->settingsPage->register();
    }

    private function registerAssets(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueueFrontendAssets']);
    }

    public function enqueueFrontendAssets(): void
    {
        wp_enqueue_style(
            'nevobo-competitie-frontend',
            plugin_dir_url(dirname(__DIR__)) . 'assets/css/frontend.css',
            [],
            defined('NEVOBO_COMPETITIE_VERSION')
                ? NEVOBO_COMPETITIE_VERSION
                : '1.3.3'
        );
    }

    private function registerShortcodes(): void
    {
        (new ProgrammaShortcode())->register();
        (new UitslagenShortcode())->register();
        (new StandingsShortcode())->register();
        (new DeveloperApiTestShortcode())->register();

        if (defined('WP_DEBUG') && WP_DEBUG) {
            (new DeveloperShortcode())->register();
        }
    }
}