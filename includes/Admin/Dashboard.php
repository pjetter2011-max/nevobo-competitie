<?php
/**
 * Dashboardcontroller.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Admin;

defined('ABSPATH') || exit;

/**
 * Verzamelt gegevens en toont het beheerdashboard.
 */
final class Dashboard
{
    /**
     * GitHub repository.
     */
    private const GITHUB_URL = 'https://github.com/pjetter2011-max/nevobo-competitie';

    /**
     * Toont het dashboard.
     */
    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(
                esc_html__(
                    'Je hebt onvoldoende rechten om deze pagina te bekijken.',
                    'nevobo-competitie'
                )
            );
        }

        $theme = wp_get_theme();

        $settingsService = new Settings();

        $settings = $settingsService->get_settings(true);

        $associationCode = trim((string)($settings['association_code'] ?? ''));

        $associationName = trim((string)($settings['association_name'] ?? ''));

        $data = $this->buildDashboardData(
            $theme,
            $associationCode,
            $associationName
        );

        include NVCMP_PLUGIN_DIR . 'templates/admin-dashboard.php';
    }

    /**
     * Bouw alle dashboardgegevens op.
     *
     * @param \WP_Theme $theme Theme.
     * @param string    $associationCode Verenigingscode.
     * @param string    $associationName Verenigingsnaam.
     *
     * @return array<string,mixed>
     */
    private function buildDashboardData(
        \WP_Theme $theme,
        string $associationCode,
        string $associationName
    ): array {

        return [
            'plugin_version'   => NVCMP_VERSION,
            'plugin_status'    => __('Actief', 'nevobo-competitie'),
            'php_version'      => PHP_VERSION,
            'wp_version'       => get_bloginfo('version'),
            'theme'            => $theme->get('Name'),
            'timezone'         => wp_timezone_string(),

            'simplexml' => extension_loaded('simplexml')
                ? __('Beschikbaar', 'nevobo-competitie')
                : __('Niet beschikbaar', 'nevobo-competitie'),

            'cron_status' => defined('DISABLE_WP_CRON') && DISABLE_WP_CRON
                ? __('Uitgeschakeld', 'nevobo-competitie')
                : __('Beschikbaar', 'nevobo-competitie'),

            'feed_status' => $this->getFeedStatus($associationCode),

            'cache_status' => __('Nog niet beschikbaar', 'nevobo-competitie'),

            'association_name' => $associationName,
            'association_code' => $associationCode,

            'github_url' => self::GITHUB_URL,

            'settings_url' => admin_url(
                'admin.php?page=' . Settings::PAGE_SLUG
            ),

            'documentation' => __(
                'De instellingenmodule is beschikbaar. De officiële feedkoppeling wordt in een volgende sprint toegevoegd.',
                'nevobo-competitie'
            ),
        ];
    }

    /**
     * Bepaal de feedstatus.
     *
     * @param string $associationCode Verenigingscode.
     *
     * @return string
     */
    private function getFeedStatus(string $associationCode): string
    {
        if ($associationCode === '') {
            return __('Verenigingscode ontbreekt', 'nevobo-competitie');
        }

        return __('Klaar voor feedkoppeling', 'nevobo-competitie');
    }
}