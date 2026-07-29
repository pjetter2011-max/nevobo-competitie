<?php
/**
 * Definitief domeinmodel voor een Nevobo competitiewedstrijd.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Domain;

use DateTimeImmutable;
use InvalidArgumentException;

defined('ABSPATH') || exit;

final readonly class CompetitionMatch
{
    public function __construct(
        private string $matchNumber,
        private string $homeTeam,
        private string $awayTeam,
        private DateTimeImmutable $dateTime,
        private string $venue = '',
        private string $address = '',
        private string $postalCode = '',
        private string $city = '',
        private string $competition = '',
        private string $pool = '',
        private string $status = '',
        private string $result = '',
        private array $sets = [],
        private string $permalink = '',
        private string $guid = '',
    ) {
        $this->assertRequired($this->matchNumber, 'Match number');
        $this->assertRequired($this->homeTeam, 'Home team');
        $this->assertRequired($this->awayTeam, 'Away team');

        if ($this->permalink !== '' && !filter_var($this->permalink, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('Permalink must be a valid URL.');
        }
    }

    public function getMatchNumber(): string { return trim($this->matchNumber); }
    public function getHomeTeam(): string { return trim($this->homeTeam); }
    public function getAwayTeam(): string { return trim($this->awayTeam); }
    public function getDateTime(): DateTimeImmutable { return $this->dateTime; }

    public function getDate(string $format='Y-m-d'): string { return $this->dateTime->format($format); }
    public function getTime(string $format='H:i'): string { return $this->dateTime->format($format); }

    public function getVenue(): string { return trim($this->venue); }
    public function getAddress(): string { return trim($this->address); }
    public function getPostalCode(): string { return trim($this->postalCode); }
    public function getCity(): string { return trim($this->city); }
    public function getCompetition(): string { return trim($this->competition); }
    public function getPool(): string { return trim($this->pool); }
    public function getStatus(): string { return trim($this->status); }
    public function getResult(): string { return trim($this->result); }
    public function getSets(): array { return $this->sets; }
    public function getPermalink(): string { return trim($this->permalink); }
    public function getGuid(): string { return trim($this->guid); }

    public function getTitle(): string
    {
        return sprintf('%s - %s', $this->getHomeTeam(), $this->getAwayTeam());
    }

    public function isPlayed(): bool
    {
        return $this->getResult() !== '';
    }

    public function hasVenue(): bool
    {
        return $this->getVenue() !== '';
    }

    public function toArray(): array
    {
        return [
            'match_number' => $this->getMatchNumber(),
            'home_team' => $this->getHomeTeam(),
            'away_team' => $this->getAwayTeam(),
            'date' => $this->getDate(),
            'time' => $this->getTime(),
            'venue' => $this->getVenue(),
            'address' => $this->getAddress(),
            'postal_code' => $this->getPostalCode(),
            'city' => $this->getCity(),
            'competition' => $this->getCompetition(),
            'pool' => $this->getPool(),
            'status' => $this->getStatus(),
            'result' => $this->getResult(),
            'sets' => $this->getSets(),
            'permalink' => $this->getPermalink(),
            'guid' => $this->getGuid(),
        ];
    }

    private function assertRequired(string $value, string $field): void
    {
        if (trim($value) === '') {
            throw new InvalidArgumentException(sprintf('%s cannot be empty.', $field));
        }
    }
}