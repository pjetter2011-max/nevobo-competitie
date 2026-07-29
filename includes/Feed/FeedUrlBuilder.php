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

    public function buildProgrammaUrl(): string
    {
        return $this->build('programma.rss');
    }

    /**
     * Officiële Nevobo resultatenfeed.
     */
    public function buildUitslagenUrl(): string
    {
        return $this->build('resultaten.rss');
    }

    public function buildStandUrl(): string
    {
        return $this->build('stand.rss');
    }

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

    private function getAssociationCode(): string
    {
        $settings = get_option(
            Settings::OPTION_NAME,
            Settings::get_defaults()
        );

        if (!is_array($settings)) {
            return '';
        }

        $code = strtoupper(trim((string) ($settings['association_code'] ?? '')));

        if ($code === '') {
            return '';
        }

        if (!preg_match('/^[A-Z0-9]+$/', $code)) {
            return '';
        }

        return $code;
    }
}