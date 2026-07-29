<?php
declare(strict_types=1);

namespace NevoboCompetitie\Parser;

use DateTimeImmutable;
use InvalidArgumentException;
use NevoboCompetitie\Domain\ParsedDescription;

defined('ABSPATH') || exit;

/**
 * DescriptionParser
 *
 * Versie: 1.5.0
 * Wijzigingen:
 * - Seizoenbewuste jaartoekenning (sep-dec / jan-aug)
 * - Gebruikt WordPress-tijdzone indien beschikbaar
 * - Ondersteunt optionele weekdag
 * - Robuustere datumparser
 */
final class DescriptionParser
{
    public function parse(string $description, ?int $defaultYear = null): ParsedDescription
    {
        $text = $this->normalize($description);

        $matchNumber = $this->parseMatchNumber($text);
        $dateTime = $this->parseDateTime($text, $defaultYear);

        [$venue, $address, $postalCode, $city] = $this->parseLocation($text);

        return new ParsedDescription(
            matchNumber: $matchNumber,
            dateTime: $dateTime,
            venue: $venue,
            address: $address,
            postalCode: $postalCode,
            city: $city
        );
    }

    private function normalize(string $text): string
    {
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('#<br\s*/?>#i', PHP_EOL, $text);
        $text = strip_tags($text);
        $text = preg_replace("/\R+/", PHP_EOL, $text);
        return trim((string) $text);
    }

    private function parseMatchNumber(string $text): string
    {
        $patterns = [
            '/(?:Wedstrijd(?:nummer)?|Match|Nummer)\s*:\s*([A-Z0-9\-]+)/iu',
            '/\b([A-Z]{1,4}\d{4,})\b/u',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches) === 1) {
                return strtoupper($matches[1]);
            }
        }

        throw new InvalidArgumentException('Wedstrijdnummer niet gevonden.');
    }

    private function parseDateTime(string $text, ?int $defaultYear): DateTimeImmutable
    {
        $months = [
            'jan'=>1,'januari'=>1,'feb'=>2,'februari'=>2,'mrt'=>3,'maart'=>3,
            'apr'=>4,'april'=>4,'mei'=>5,'jun'=>6,'juni'=>6,'jul'=>7,'juli'=>7,
            'aug'=>8,'augustus'=>8,'sep'=>9,'sept'=>9,'september'=>9,
            'okt'=>10,'oktober'=>10,'nov'=>11,'november'=>11,'dec'=>12,'december'=>12,
        ];

        if (preg_match('/(?:(?:ma|di|wo|do|vr|za|zo)\s+)?(\d{1,2})\s+([[:alpha:]]+)\s+(\d{2}:\d{2})/iu', $text, $m)) {
            $monthName = mb_strtolower($m[2]);
            if (!isset($months[$monthName])) {
                throw new InvalidArgumentException('Onbekende maand.');
            }

            $month = $months[$monthName];
            $year = $defaultYear ?? $this->determineSeasonYear($month);

            [$hour, $minute] = explode(':', $m[3]);

            return new DateTimeImmutable(sprintf(
                '%04d-%02d-%02d %02d:%02d:00',
                $year,
                $month,
                (int)$m[1],
                (int)$hour,
                (int)$minute
            ), function_exists('wp_timezone') ? wp_timezone() : null);
        }

        if (preg_match('/(\d{2})-(\d{2})-(\d{4})\s+(\d{2}:\d{2})/', $text, $m)) {
            return new DateTimeImmutable(sprintf('%04d-%02d-%02d %s:00', (int)$m[3], (int)$m[2], (int)$m[1], $m[4]));
        }

        throw new InvalidArgumentException('Wedstrijddatum niet gevonden.');
    }

    private function determineSeasonYear(int $month): int
    {
        $currentYear = function_exists('current_datetime')
            ? (int) current_datetime()->format('Y')
            : (int) date('Y');

        return $month >= 9 ? $currentYear : $currentYear + 1;
    }

    private function parseLocation(string $text): array
    {
        $venue = $address = $postalCode = $city = '';

        if (!preg_match('/Speellocatie\s*:\s*(.+)$/imu', $text, $m)) {
            return [$venue, $address, $postalCode, $city];
        }

        $parts = array_map('trim', explode(',', $m[1]));
        $venue = $parts[0] ?? '';
        $address = $parts[1] ?? '';
        $rest = implode(', ', array_slice($parts, 2));

        if (preg_match('/(\d{4}\s?[A-Z]{2})\s+(.+)/i', $rest, $pc)) {
            $pcNorm = strtoupper(substr(str_replace(' ', '', $pc[1]), 0, 4) . ' ' . substr(str_replace(' ', '', $pc[1]), 4));
            $postalCode = $pcNorm;
            $city = trim($pc[2]);
        } elseif (count($parts) >= 2) {
            $city = trim((string) end($parts));
        }

        return [$venue, $address, $postalCode, $city];
    }
}