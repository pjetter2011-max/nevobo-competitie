<?php

declare(strict_types=1);

namespace NevoboCompetitie\Domain;

use InvalidArgumentException;

/**
 * Immutable Value Object containing the parsed teams
 * from a Nevobo RSS title.
 */
final readonly class ParsedTeams
{
    private string $homeTeam;

    private string $awayTeam;

    public function __construct(
        string $homeTeam,
        string $awayTeam,
    ) {
        $this->homeTeam = $this->validateTeam(
            $homeTeam,
            'Home team'
        );

        $this->awayTeam = $this->validateTeam(
            $awayTeam,
            'Away team'
        );
    }

    public function getHomeTeam(): string
    {
        return $this->homeTeam;
    }

    public function getAwayTeam(): string
    {
        return $this->awayTeam;
    }

    private function validateTeam(
        string $team,
        string $field,
    ): string {
        $team = trim($team);

        if ($team === '') {
            throw new InvalidArgumentException(
                sprintf(
                    '%s cannot be empty.',
                    $field
                )
            );
        }

        return $team;
    }
}