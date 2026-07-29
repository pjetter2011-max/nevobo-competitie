<?php

declare(strict_types=1);

namespace NevoboCompetitie\Domain;

use DateTimeImmutable;
use InvalidArgumentException;

/**
 * Immutable Value Object containing the parsed data
 * from a Nevobo RSS description.
 */
final readonly class ParsedDescription
{
    private string $matchNumber;
    private DateTimeImmutable $dateTime;
    private string $venue;
    private string $address;
    private string $postalCode;
    private string $city;

    public function __construct(
        string $matchNumber,
        DateTimeImmutable $dateTime,
        string $venue,
        string $address,
        string $postalCode,
        string $city,
    ) {
        $this->matchNumber = $this->validateMatchNumber($matchNumber);
        $this->dateTime = $dateTime;
        $this->venue = trim($venue);
        $this->address = trim($address);
        $this->postalCode = trim($postalCode);
        $this->city = trim($city);
    }

    public function getMatchNumber(): string
    {
        return $this->matchNumber;
    }

    public function getDateTime(): DateTimeImmutable
    {
        return $this->dateTime;
    }

    public function getVenue(): string
    {
        return $this->venue;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    public function getCity(): string
    {
        return $this->city;
    }

    private function validateMatchNumber(string $matchNumber): string
    {
        $matchNumber = trim($matchNumber);

        if ($matchNumber === '') {
            throw new InvalidArgumentException(
                'Match number cannot be empty.'
            );
        }

        return $matchNumber;
    }
}