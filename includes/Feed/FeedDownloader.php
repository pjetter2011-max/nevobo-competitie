<?php
/**
 * Downloadt een Nevobo RSS-feed.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

defined('ABSPATH') || exit;

/**
 * Downloadt een RSS-feed.
 */
final class FeedDownloader
{
    /**
     * Timeout voor HTTP-aanvragen.
     */
    private const TIMEOUT = 15;

    /**
     * Accept-header voor RSS/XML.
     */
    private const ACCEPT_HEADER = 'application/rss+xml, application/xml, text/xml';

    /**
     * Downloadt een RSS-feed.
     *
     * @param string $url RSS-feed URL.
     *
     * @return string|\WP_Error
     */
    public function download(string $url)
    {
        $url = trim($url);

        if ($url === '') {
            return new \WP_Error(
                'nvcmp_empty_url',
                __('Geen feed-URL opgegeven.', 'nevobo-competitie')
            );
        }

        if (!wp_http_validate_url($url)) {
            return new \WP_Error(
                'nvcmp_invalid_url',
                __('De opgegeven feed-URL is ongeldig.', 'nevobo-competitie')
            );
        }

        $response = wp_remote_get($url, $this->getRequestArgs());

        if (is_wp_error($response)) {
            return $response;
        }

        $status = wp_remote_retrieve_response_code($response);

        if ($status !== 200) {
            return new \WP_Error(
                'nvcmp_http_error',
                sprintf(
                    __('HTTP-fout %d tijdens het ophalen van de feed.', 'nevobo-competitie'),
                    $status
                )
            );
        }

        $body = wp_remote_retrieve_body($response);

        if ($body === '') {
            return new \WP_Error(
                'nvcmp_empty_feed',
                __('De RSS-feed bevat geen gegevens.', 'nevobo-competitie')
            );
        }

        return $body;
    }

    /**
     * Geeft de HTTP-opties voor een feed-aanvraag terug.
     *
     * @return array<string, mixed>
     */
    private function getRequestArgs(): array
    {
        return [
            'timeout' => self::TIMEOUT,
            'user-agent' => 'Nevobo Competitie/' . NVCMP_VERSION,
            'headers' => [
                'Accept' => self::ACCEPT_HEADER,
            ],
        ];
    }
}