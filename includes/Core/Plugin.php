<?php
declare(strict_types=1);

namespace NevoboCompetitie\Core;

defined('ABSPATH') || exit;

use NevoboCompetitie\Admin\Settings;
use NevoboCompetitie\Admin\SettingsPage;
use NevoboCompetitie\Shortcodes\DeveloperShortcode;
use NevoboCompetitie\Shortcodes\ProgrammaShortcode;
use NevoboCompetitie\Shortcodes\StandingsShortcode;
use NevoboCompetitie\Shortcodes\UitslagenShortcode;

/**
 * Centrale bootstrap van Nevobo Competitie.
 *
 * @package NevoboCompetitie
 * @version 1.0.0
 */
final class Plugin
{
    private Settings $settings;
    private SettingsPage $settingsPage;

    public function __construct()
    {
        $this->settings = new Settings();
        $this->settingsPage = new SettingsPage(
            $this->settings
        );
    }

    public function register(): void
    {
        $this->registerAdmin();
        $this->registerAssets();
        $this->registerShortcodes();
    }

    /**
     * Beheeromgeving.
     */
    private function registerAdmin(): void
    {
        if (!is_admin()) {
            return;
        }

        $this->settings->register();
        $this->settingsPage->register();
    }

    /**
     * Frontend CSS.
     */
    private function registerAssets(): void
    {
        add_action(
            'wp_enqueue_scripts',
            [$this, 'enqueueFrontendAssets']
        );
    }

    public function enqueueFrontendAssets(): void
    {
        wp_enqueue_style(
            'nevobo-competitie-frontend',
            NVCMP_PLUGIN_URL . 'assets/css/frontend.css',
            [],
            NVCMP_VERSION
        );
    }

    /**
     * Publieke shortcodes.
     */
    private function registerShortcodes(): void
    {
        (new ProgrammaShortcode())->register();
        (new UitslagenShortcode())->register();
        (new StandingsShortcode())->register();

        /*
         * Alleen beschikbaar tijdens ontwikkeling.
         * Niet zichtbaar op een normale productiesite.
         */
        if (
            defined('WP_DEBUG')
            &&
            WP_DEBUG
        ) {
            (new DeveloperShortcode())->register();
        }
    }
}