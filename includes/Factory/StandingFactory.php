<?php
declare(strict_types=1);

/**
 * Factory voor het omzetten van Nevobo JSON-gegevens naar Standing-objecten.
 *
 * @package NevoboCompetitie
 * @since 1.2.0
 */

namespace NevoboCompetitie\Factory;

defined('ABSPATH') || exit;

use NevoboCompetitie\Domain\Standing;
use InvalidArgumentException;

final class StandingFactory
{
    /**
     * Maak één Standing-object van een API-record.
     *
     * @param array<string,mixed> $data
     */
    public function create(array $data): Standing
    {
        if (!isset($data['omschrijving'])) {
            throw new InvalidArgumentException('Teamnaam ontbreekt in API-response.');
        }

        return new Standing(
            (string) ($data['omschrijving'] ?? ''),
            (int) ($data['positie'] ?? 0),
            (int) ($data['gespeeld'] ?? 0),
            (int) ($data['punten'] ?? 0),
            (int) ($data['setsVoor'] ?? 0),
            (int) ($data['setsTegen'] ?? 0),
            (int) ($data['puntenVoor'] ?? 0),
            (int) ($data['puntenTegen'] ?? 0),
            (bool) ($data['kampioen'] ?? false)
        );
    }

    /**
     * Maak meerdere Standing-objecten.
     *
     * @param array<int,array<string,mixed>> $rows
     * @return array<int,Standing>
     */
    public function createCollection(array $rows): array
    {
        $standings = [];

        foreach ($rows as $row) {
            try {
                $standings[] = $this->create($row);
            } catch (\Throwable $e) {
                if (defined('WP_DEBUG') && WP_DEBUG) {
                    error_log('[StandingFactory] ' . $e->getMessage());
                }
            }
        }

        usort(
            $standings,
            static fn (Standing $a, Standing $b): int =>
                $a->getPosition() <=> $b->getPosition()
        );

        return $standings;
    }
}