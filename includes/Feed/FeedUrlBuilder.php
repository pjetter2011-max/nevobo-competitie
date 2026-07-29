<?php
declare(strict_types=1);

/**
 * Bouwt de URL's voor de openbare Nevobo RSS-feeds.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Feed;

use NevoboCompetitie\Admin\Settings;

defined('ABSPATH') || exit;

final class FeedUrlBuilder
{
    private const BASE_URL = 'https://api.nevobo.nl/export/vereniging/';

    /**
     * Geeft de URL van de programmafeed terug.
     */
    public function buildProgrammaUrl(): string
    {
        return $this->build('programma.rss');
    }

    /**
     * Geeft de URL van de uitslagenfeed terug.
     */
    public function buildUitslagenUrl(): string
    {
        return $this->build('uitslagen.rss');
    }

    /**
     * Geeft de URL van de standenfeed terug.
     */
    public function buildStandUrl(): string
    {
        return $this->build('stand.rss');
    }

    /**
     * Bouwt de feed-URL voor een endpoint.
     *
     * Retourneert een lege string wanneer geen geldige
     * verenigingscode is ingesteld.
     */
    public function build(string $endpoint): string
    {
        $associationCode = $this->getAssociationCode();

        if ($associationCode === '') {
            return '';
        }

        return self::BASE_URL
            . rawurlencode($associationCode)
            . '/'
            . ltrim($endpoint, '/');
    }

    /**
     * Leest en valideert de verenigingscode.
     */
    private function getAssociationCode(): string
    {
        $settings = get_option(
            Settings::OPTION_NAME,
            Settings::get_defaults()
        );

        if (!is_array($settings)) {
            return '';
        }

        $code = strtoupper(trim((string)($settings['association_code'] ?? '')));

        if ($code === '') {
            return '';
        }

        // Nevobo-code: alleen letters en cijfers.
        if (!preg_match('/^[A-Z0-9]+$/', $code)) {
            return '';
        }

        return $code;
    }
}