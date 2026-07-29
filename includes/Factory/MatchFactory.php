<?php
declare(strict_types=1);

namespace NevoboCompetitie\Factory;

use NevoboCompetitie\Domain\CompetitionMatch;
use NevoboCompetitie\Parser\DescriptionParser;
use SimpleXMLElement;

defined('ABSPATH') || exit;

/**
 * MatchFactory
 *
 * Version: 1.5.0
 *
 * Changelog:
 * - Ondersteuning voor Nevobo XML namespaces.
 * - Getter-gebaseerde toegang tot ParsedDescription.
 * - Robuustere titelparser.
 * - Verbeterde set-parser.
 */
final class MatchFactory
{
    public function __construct(
        private readonly DescriptionParser $descriptionParser,
    ) {
    }

    public function create(SimpleXMLElement $item, ?int $defaultYear = null): CompetitionMatch
    {
        $title = trim((string) ($item->title ?? ''));
        [$homeTeam, $awayTeam] = $this->parseTitle($title);

        $parsed = $this->descriptionParser->parse(
            (string) ($item->description ?? ''),
            $defaultYear
        );

        $nevobo = $item->children('https://www.api.nevobo.nl/rss/');

        $competition = trim((string)($nevobo->competition ?? $item->competition ?? ''));
        $pool        = trim((string)($nevobo->pool ?? $item->pool ?? ''));
        $status      = trim((string)($nevobo->status ?? $item->status ?? ''));
        $result      = trim((string)($nevobo->result ?? $item->result ?? ''));

        return new CompetitionMatch(
            matchNumber: method_exists($parsed,'getMatchNumber') ? $parsed->getMatchNumber() : $parsed->matchNumber,
            homeTeam: $homeTeam,
            awayTeam: $awayTeam,
            dateTime: method_exists($parsed,'getDateTime') ? $parsed->getDateTime() : $parsed->dateTime,
            venue: method_exists($parsed,'getVenue') ? $parsed->getVenue() : $parsed->venue,
            address: method_exists($parsed,'getAddress') ? $parsed->getAddress() : $parsed->address,
            postalCode: method_exists($parsed,'getPostalCode') ? $parsed->getPostalCode() : $parsed->postalCode,
            city: method_exists($parsed,'getCity') ? $parsed->getCity() : $parsed->city,
            competition: $competition,
            pool: $pool,
            status: $status,
            result: $result,
            sets: $this->parseSets($result),
            permalink: trim((string)($item->link ?? '')),
            guid: trim((string)($item->guid ?? ''))
        );
    }

    private function parseTitle(string $title): array
    {
        $title = preg_replace('/^(?:ma|di|wo|do|vr|za|zo)?\s*\d{1,2}\s+\S+\s+\d{2}:\d{2}\s*:\s*/iu', '', trim($title)) ?? trim($title);

        $parts = preg_split('/\s*-\s*/u', $title, 2);

        if (!is_array($parts) || count($parts) !== 2) {
            return [$title, ''];
        }

        return [trim($parts[0]), trim($parts[1])];
    }

    private function parseSets(string $result): array
    {
        if ($result === '') {
            return [];
        }

        preg_match_all('/(?<!\()\b\d{1,2}-\d{1,2}\b/', $result, $matches);

        $sets = [];

        foreach ($matches[0] as $score) {
            [$a, $b] = array_map('intval', explode('-', $score));

            if ($a <= 5 && $b <= 5) {
                continue;
            }

            $sets[] = $score;
        }

        return array_values(array_unique($sets));
    }
}