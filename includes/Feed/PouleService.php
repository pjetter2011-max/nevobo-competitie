<?php
declare(strict_types=1);

/**
 * PouleService
 *
 * Version: 1.0.0
 *
 * Haalt de poule-indeling van één Nevobo-team op via de officiële API.
 */

namespace NevoboCompetitie\Feed;

use NevoboCompetitie\Admin\Settings;
use WP_Error;

defined('ABSPATH') || exit;

final class PouleService
{
    /**
     * @param string $teamUri Bijvoorbeeld:
     * /competitie/teams/ckl5f5f/dames/1
     *
     * @return array|WP_Error
     */
    public function getPoule(string $teamUri)
    {
        if ($teamUri === '') {
            return new WP_Error(
                'nevobo_missing_team',
                'Geen team-URI opgegeven.'
            );
        }

        $settings = get_option(
            Settings::OPTION_NAME,
            Settings::get_defaults()
        );

        $cacheMinutes = (int)($settings['cache_duration'] ?? 60);
        $cacheTtl = max(1, $cacheMinutes) * MINUTE_IN_SECONDS;

        $url = 'https://api.nevobo.nl/competitie/pouleindelingen?team=' .
            rawurlencode($teamUri);

        $cacheKey = 'nvcmp_poule_' . md5($url);

        $cached = get_transient($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $response = wp_remote_get(
            $url,
            [
                'timeout' => 20,
                'user-agent' => 'NevoboCompetitie/1.0.0',
                'headers' => [
                    'Accept' => 'application/ld+json',
                ],
            ]
        );

        if (is_wp_error($response)) {
            return $response;
        }

        if (wp_remote_retrieve_response_code($response) !== 200) {
            return new WP_Error(
                'nevobo_http_error',
                'HTTP-fout: ' . wp_remote_retrieve_response_code($response)
            );
        }

        $json = json_decode(
            wp_remote_retrieve_body($response),
            true
        );

        if (!is_array($json)) {
            return new WP_Error(
                'nevobo_invalid_json',
                'Ongeldige JSON ontvangen.'
            );
        }

        $items = $json['hydra:member'] ?? [];

        set_transient($cacheKey, $items, $cacheTtl);

        return $items;
    }
}