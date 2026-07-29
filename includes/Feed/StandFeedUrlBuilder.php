<?php
declare(strict_types=1);

/**
 * Bouwt de officiële Nevobo stand-RSS URL op basis van regio en poule.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Feed;

defined('ABSPATH') || exit;

final class StandFeedUrlBuilder
{
    private const BASE_URL = 'https://api.nevobo.nl/export/poule/';

    /**
     * Bouw de URL naar de officiële stand.rss van een poule.
     *
     * Voorbeeld:
     * https://api.nevobo.nl/export/poule/nationale-competitie/nationale-competitie-2ad-12/stand.rss
     */
    public function build(string $regio, string $poule): string
    {
        $regio = trim($regio);
        $poule = trim($poule);

        if ($regio === '' || $poule === '') {
            return '';
        }

        return self::BASE_URL
            . rawurlencode($regio)
            . '/'
            . rawurlencode($poule)
            . '/stand.rss';
    }

    /**
     * Bouw een URL vanuit een volledig poulepad.
     *
     * Ondersteunt o.a.:
     * /competitie/poules/nationale-competitie/nationale-competitie-2ad-12
     */
    public function buildFromPoulePath(string $poulePath): string
    {
        $path = trim($poulePath);

        if ($path === '') {
            return '';
        }

        $path = trim($path, '/');
        $parts = explode('/', $path);

        $index = array_search('poules', $parts, true);

        if ($index === false || !isset($parts[$index + 1], $parts[$index + 2])) {
            return '';
        }

        return $this->build(
            $parts[$index + 1],
            $parts[$index + 2]
        );
    }
}