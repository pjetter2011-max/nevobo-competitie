<?php
declare(strict_types=1);

/**
 * FeedService
 *
 * Definitieve vervangende versie voor release 35.
 *
 * Version: 1.3.2
 * Changelog:
 * - Juiste namespace NevoboCompetitie\Feed.
 * - FeedUrlBuilder via Dependency Injection.
 * - getProgrammaItems() en getUitslagenItems().
 * - WordPress Transient-cache van 5 minuten.
 * - WP_Error-afhandeling.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Feed;

use RuntimeException;
use SimpleXMLElement;
use WP_Error;

defined('ABSPATH') || exit;

final class FeedService
{
    private const CACHE_TTL = 300;

    public function __construct(
        private readonly FeedUrlBuilder $feedUrlBuilder
    ) {
    }

    /**
     * @return array<SimpleXMLElement>|WP_Error
     */
    public function getProgrammaItems()
    {
        return $this->getItems(
            $this->feedUrlBuilder->buildProgrammaUrl(),
            'programma'
        );
    }

    /**
     * @return array<SimpleXMLElement>|WP_Error
     */
    public function getUitslagenItems()
    {
        return $this->getItems(
            $this->feedUrlBuilder->buildUitslagenUrl(),
            'uitslagen'
        );
    }

    /**
     * @return array<SimpleXMLElement>|WP_Error
     */
    private function getItems(string $url, string $cacheSuffix)
    {
        if ($url === '') {
            return new WP_Error(
                'nevobo_missing_configuration',
                'Geen geldige Nevobo-verenigingscode ingesteld.'
            );
        }

        try {
            $xml = $this->fetch($url, $cacheSuffix);
        } catch (RuntimeException $exception) {
            return new WP_Error(
                'nevobo_feed_error',
                $exception->getMessage()
            );
        }

        if (!isset($xml->channel->item)) {
            return [];
        }

        $items = [];

        foreach ($xml->channel->item as $item) {
            $items[] = $item;
        }

        return $items;
    }

    /**
     * @throws RuntimeException
     */
    private function fetch(string $url, string $cacheSuffix): SimpleXMLElement
    {
        $cacheKey = 'nevobo_feed_' . md5($cacheSuffix . ':' . $url);
        $cachedBody = get_transient($cacheKey);

        if (is_string($cachedBody) && $cachedBody !== '') {
            $cachedXml = @simplexml_load_string($cachedBody);

            if ($cachedXml instanceof SimpleXMLElement) {
                return $cachedXml;
            }

            delete_transient($cacheKey);
        }

        $response = wp_remote_get(
            $url,
            [
                'timeout' => 20,
                'user-agent' => 'NevoboCompetitie/1.3.2',
            ]
        );

        if (is_wp_error($response)) {
            throw new RuntimeException($response->get_error_message());
        }

        $statusCode = wp_remote_retrieve_response_code($response);

        if ($statusCode !== 200) {
            throw new RuntimeException('HTTP-fout: ' . $statusCode);
        }

        $body = wp_remote_retrieve_body($response);

        if ($body === '') {
            throw new RuntimeException('De Nevobo-feed is leeg.');
        }

        $previousLibxmlSetting = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($body);
        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxmlSetting);

        if (!$xml instanceof SimpleXMLElement) {
            throw new RuntimeException(
                'Ongeldige XML ontvangen van de Nevobo-feed.'
            );
        }

        set_transient($cacheKey, $body, self::CACHE_TTL);

        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('[NevoboCompetitie] Feed opgehaald: ' . $url);
        }

        return $xml;
    }
}