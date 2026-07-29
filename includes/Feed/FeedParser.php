<?php
/**
 * Parse een Nevobo RSS-feed.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Feed;

use SimpleXMLElement;
use WP_Error;

defined('ABSPATH') || exit;

/**
 * Parse een RSS-feed naar een lijst met RssItem-objecten.
 */
final class FeedParser
{
    /**
     * Parse de RSS-feed.
     *
     * @param string $xml RSS XML.
     *
     * @return array<RssItem>|WP_Error
     */
    public function parse(string $xml): array|WP_Error
    {
        $xml = trim($xml);

        if ($xml === '') {
            return $this->error(
                'nvcmp_empty_xml',
                __('De RSS-feed bevat geen gegevens.', 'nevobo-competitie')
            );
        }

        $previous = libxml_use_internal_errors(true);

        try {

            $rss = simplexml_load_string(
                $xml,
                SimpleXMLElement::class,
                LIBXML_NOCDATA
            );

            if ($rss === false) {

                $errors = [];

                foreach (libxml_get_errors() as $error) {
                    $errors[] = trim($error->message);
                }

                return $this->error(
                    'nvcmp_invalid_xml',
                    implode(' ', $errors)
                );
            }

            if ($rss->getName() !== 'rss') {
                return $this->error(
                    'nvcmp_invalid_feed',
                    __('Ongeldig RSS-document.', 'nevobo-competitie')
                );
            }

            if (!isset($rss->channel)) {
                return $this->error(
                    'nvcmp_invalid_feed',
                    __('De RSS-feed bevat geen channel-element.', 'nevobo-competitie')
                );
            }

            if (!isset($rss->channel->item)) {
                return $this->error(
                    'nvcmp_no_items',
                    __('Geen RSS-items gevonden.', 'nevobo-competitie')
                );
            }

            $items = [];

            foreach ($rss->channel->item as $item) {

                $items[] = new RssItem(
                    title: (string) ($item->title ?? ''),
                    description: (string) ($item->description ?? ''),
                    pubDate: (string) ($item->pubDate ?? ''),
                    link: (string) ($item->link ?? ''),
                    guid: (string) ($item->guid ?? '')
                );
            }

            if ($items === []) {
                return $this->error(
                    'nvcmp_no_items',
                    __('Geen RSS-items gevonden.', 'nevobo-competitie')
                );
            }

            return $items;

        } finally {

            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    /**
     * Maak een gestandaardiseerde WP_Error.
     */
    private function error(
        string $code,
        string $message
    ): WP_Error {
        return new WP_Error(
            $code,
            $message
        );
    }
}