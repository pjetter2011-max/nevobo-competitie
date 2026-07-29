<?php
declare(strict_types=1);

/**
 * TeamService
 *
 * Version: 1.0.1
 *
 * Haalt teams op via de officiële Nevobo Competitie API.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Feed;

use NevoboCompetitie\Admin\Settings;
use RuntimeException;
use WP_Error;

defined('ABSPATH') || exit;

final class TeamService
{
    /**
     * @return array|WP_Error
     */
    public function getTeams()
    {
        $settings = get_option(
            Settings::OPTION_NAME,
            Settings::get_defaults()
        );

        if (!is_array($settings)) {
            return new WP_Error(
                'nevobo_settings_invalid',
                'Ongeldige plugininstellingen.'
            );
        }

        $vereniging = strtoupper(trim((string)($settings['association_code'] ?? '')));

        if ($vereniging === '') {
            return new WP_Error(
                'nevobo_missing_configuration',
                'Geen verenigingscode ingesteld.'
            );
        }

        $cacheMinutes = (int)($settings['cache_duration'] ?? 60);
        $cacheTtl = max(1, $cacheMinutes) * MINUTE_IN_SECONDS;

        $url = sprintf(
            'https://api.nevobo.nl/competitie/teams?vereniging=/relatiebeheer/verenigingen/%s',
            strtolower($vereniging)
        );

        $cacheKey = 'nvcmp_teams_' . md5($url);

        $cached = get_transient($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $response = wp_remote_get(
            $url,
            [
                'timeout'    => 20,
                'user-agent' => 'NevoboCompetitie/1.0.1',
                'headers'    => [
                    'Accept' => 'application/ld+json',
                ],
            ]
        );

        if (is_wp_error($response)) {
            return $response;
        }

        $status = wp_remote_retrieve_response_code($response);

        if ($status !== 200) {
            return new WP_Error(
                'nevobo_http_error',
                'HTTP-fout: ' . $status
            );
        }

        $body = wp_remote_retrieve_body($response);

        if ($body === '') {
            return new WP_Error(
                'nevobo_empty_response',
                'Lege respons ontvangen.'
            );
        }

        $json = json_decode($body, true);

        if (!is_array($json)) {
            return new WP_Error(
                'nevobo_invalid_json',
                'Ongeldige JSON ontvangen.'
            );
        }

        $teams = $json['hydra:member'] ?? [];

        if (!is_array($teams)) {
            $teams = [];
        }

        set_transient($cacheKey, $teams, $cacheTtl);

        if (
            !empty($settings['debug_mode']) &&
            defined('WP_DEBUG') &&
            WP_DEBUG
        ) {
            error_log('[NevoboCompetitie] TeamService: ' . $url);
        }

        return $teams;
    }
}