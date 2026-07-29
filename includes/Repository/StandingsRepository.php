<?php
declare(strict_types=1);

/**
 * StandingsRepository
 *
 * Eerste implementatie voor het ophalen van Nevobo-standen via de
 * officiële JSON API.
 *
 * @package NevoboCompetitie
 * @since 1.2.0
 */

namespace NevoboCompetitie\Repository;

defined('ABSPATH') || exit;

use WP_Error;

final class StandingsRepository
{
    /**
     * Basis-URL van de Nevobo API.
     */
    private const API_BASE = 'https://api.nevobo.nl/competitie/pouleindelingen';

    /**
     * Haal de poule-indeling op voor een team.
     *
     * Voorbeeld:
     * /competitie/teams/ckl5f5f/dames/1
     *
     * @param string $teamPath
     * @return array|WP_Error
     */
    public function findByTeam(string $teamPath)
    {
        $url = self::API_BASE . '?team=' . rawurlencode($teamPath);

        $response = wp_remote_get($url, [
            'timeout' => 15,
            'headers' => [
                'Accept' => 'application/ld+json, application/json',
            ],
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        if (wp_remote_retrieve_response_code($response) !== 200) {
            return new WP_Error(
                'nevobo_api_error',
                'Kon de poulegegevens niet ophalen.'
            );
        }

        $json = json_decode(
            wp_remote_retrieve_body($response),
            true
        );

        if (!is_array($json)) {
            return new WP_Error(
                'nevobo_invalid_json',
                'Ongeldige JSON ontvangen van de Nevobo API.'
            );
        }

        return $json;
    }

    /**
     * Haal de volledige stand van een poule op.
     *
     * Voorbeeld:
     * /competitie/poules/nationale-competitie/...
     *
     * @param string $poolPath
     * @return array|WP_Error
     */
    public function findByPool(string $poolPath)
    {
        $url = self::API_BASE . '?poule=' . rawurlencode($poolPath);

        $response = wp_remote_get($url, [
            'timeout' => 15,
            'headers' => [
                'Accept' => 'application/ld+json, application/json',
            ],
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        if (wp_remote_retrieve_response_code($response) !== 200) {
            return new WP_Error(
                'nevobo_api_error',
                'Kon de standen niet ophalen.'
            );
        }

        $json = json_decode(
            wp_remote_retrieve_body($response),
            true
        );

        if (!is_array($json)) {
            return new WP_Error(
                'nevobo_invalid_json',
                'Ongeldige JSON ontvangen van de Nevobo API.'
            );
        }

        return $json;
    }
}