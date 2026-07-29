<?php
declare(strict_types=1);

/**
 * Algemene JSON API client.
 *
 * @package NevoboCompetitie
 * @since   1.2.0
 */

namespace NevoboCompetitie\Api;

defined('ABSPATH') || exit;

use WP_Error;

final class ApiClient
{
    /**
     * Timeout voor API-aanroepen.
     */
    private const TIMEOUT = 15;

    /**
     * Haalt JSON op vanaf een endpoint.
     *
     * @param string $url Volledige URL.
     *
     * @return array|WP_Error
     */
    public function get(string $url)
    {
        $response = wp_remote_get(
            esc_url_raw($url),
            [
                'timeout' => self::TIMEOUT,
                'headers' => [
                    'Accept' => 'application/ld+json, application/json',
                ],
            ]
        );

        if (is_wp_error($response)) {
            return $response;
        }

        $status = wp_remote_retrieve_response_code($response);

        if ($status !== 200) {
            return new WP_Error(
                'nevobo_api_http_error',
                sprintf(
                    'Nevobo API gaf HTTP-status %d terug.',
                    $status
                )
            );
        }

        $body = wp_remote_retrieve_body($response);

        if ($body === '') {
            return new WP_Error(
                'nevobo_api_empty_response',
                'Nevobo API gaf een lege response terug.'
            );
        }

        $json = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return new WP_Error(
                'nevobo_api_invalid_json',
                'Nevobo API retourneerde ongeldige JSON.'
            );
        }

        return $json;
    }
}