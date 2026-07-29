<?php

declare(strict_types=1);

namespace NevoboCompetitie\Parser;

use InvalidArgumentException;
use NevoboCompetitie\Domain\ParsedTeams;

/**
 * Parses a Nevobo RSS title into home and away teams.
 *
 * Example input:
 *
 * 5 sep 14:00:
 * Flash/Veendam DS 2 - Krathos DS 1
 */
final class TitleParser
{
    public function parse(string $title): ParsedTeams
    {
        $title = trim($title);

        if ($title === '') {
            throw new InvalidArgumentException('Title cannot be empty.');
        }

        $fixture = $this->removeMatchPrefix($title);

        $teams = explode(' - ', $fixture, 2);

        if (count($teams) !== 2) {
            throw new InvalidArgumentException(
                sprintf(
                    'Unable to parse match title: "%s".',
                    $title
                )
            );
        }

        $homeTeam = trim($teams[0]);
        $awayTeam = trim($teams[1]);

        if ($homeTeam === '' || $awayTeam === '') {
            throw new InvalidArgumentException(
                sprintf(
                    'Unable to determine both teams from title: "%s".',
                    $title
                )
            );
        }

        return new ParsedTeams(
            homeTeam: $homeTeam,
            awayTeam: $awayTeam,
        );
    }

    /**
     * Removes the date/time prefix from an RSS title.
     */
    private function removeMatchPrefix(string $title): string
    {
        if (str_contains($title, ":\n")) {
            [, $title] = explode(":\n", $title, 2);

            return trim($title);
        }

        if (
            preg_match(
                '/^\d{1,2}\s+\S+\s+\d{2}:\d{2}:\s*(.+)$/s',
                $title,
                $matches
            )
        ) {
            return trim($matches[1]);
        }

        return $title;
    }
}