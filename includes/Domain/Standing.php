<?php
declare(strict_types=1);

/**
 * Domeinmodel voor een standregel uit de Nevobo-competitie.
 *
 * @package NevoboCompetitie
 * @since 1.2.0
 */

namespace NevoboCompetitie\Domain;

defined('ABSPATH') || exit;

final class Standing
{
    private string $team;
    private int $position;
    private int $played;
    private int $points;
    private int $setsFor;
    private int $setsAgainst;
    private int $pointsFor;
    private int $pointsAgainst;
    private bool $champion;

    public function __construct(
        string $team,
        int $position,
        int $played,
        int $points,
        int $setsFor,
        int $setsAgainst,
        int $pointsFor,
        int $pointsAgainst,
        bool $champion = false
    ) {
        $this->team = $team;
        $this->position = $position;
        $this->played = $played;
        $this->points = $points;
        $this->setsFor = $setsFor;
        $this->setsAgainst = $setsAgainst;
        $this->pointsFor = $pointsFor;
        $this->pointsAgainst = $pointsAgainst;
        $this->champion = $champion;
    }

    public function getTeam(): string
    {
        return $this->team;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function getPlayed(): int
    {
        return $this->played;
    }

    public function getPoints(): int
    {
        return $this->points;
    }

    public function getSetsFor(): int
    {
        return $this->setsFor;
    }

    public function getSetsAgainst(): int
    {
        return $this->setsAgainst;
    }

    public function getPointsFor(): int
    {
        return $this->pointsFor;
    }

    public function getPointsAgainst(): int
    {
        return $this->pointsAgainst;
    }

    public function isChampion(): bool
    {
        return $this->champion;
    }
}