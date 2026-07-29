<?php
declare(strict_types=1);

/**
 * PouleService
 *
 * Version: 1.0.0
 *
 * Haalt de poule-indelingen op via de officiële Nevobo API.
 */

namespace NevoboCompetitie\Feed;

use RuntimeException;
use WP_Error;

defined('ABSPATH') || exit;

final class PouleService
{
    private const CACHE_TTL = 300;

    private const API_BASE = 'https://api.nevobo.nl/competitie/pouleindelingen';

    /**
     * Haalt alle poule-indelingen op voor een team.
     *
     * @return array|WP_Error
     */
    public function getByTeam(string $teamPath)
    {
        if ($teamPath === '') {
            return new WP_Error(
                'nevobo_missing_team',
                'Geen teampad opgegeven.'
            );
        }

        $url = self::API_BASE . '?team=' . rawurlencode($teamPath);

        try {
            return $this->fetch($url);
        } catch (RuntimeException $exception) {
            return new WP_Error(
                'nevobo_poule_error',
                $exception->getMessage()
            );
        }
    }

    /**
     * @throws RuntimeException
     */
    private function fetch(string $url): array
    {
        $cacheKey = 'nevobo_poules_' . md5($url);

        $cached = get_transient($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $response = wp_remote_get($url, [
            'timeout' => 20,
            'user-agent' => 'NevoboCompetitie/1.0.0',
            'headers' => [
                'Accept' => 'application/ld+json',
            ],
        ]);

        if (is_wp_error($response)) {
            throw new RuntimeException($response->get_error_message());
        }

        $status = wp_remote_retrieve_response_code($response);
        if ($status !== 200) {
            throw new RuntimeException('HTTP-fout: ' . $status);
        }

        $body = wp_remote_retrieve_body($response);
        if ($body === '') {
            throw new RuntimeException('Lege respons ontvangen.');
        }

        $json = json_decode($body, true);

        if (!is_array($json)) {
            throw new RuntimeException('Ongeldige JSON ontvangen.');
        }

        $members = $json['hydra:member'] ?? [];

        if (!is_array($members)) {
            $members = [];
        }

        set_transient($cacheKey, $members, self::CACHE_TTL);

        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('[NevoboCompetitie] Poules opgehaald: ' . $url);
        }

        return $members;
    }
}