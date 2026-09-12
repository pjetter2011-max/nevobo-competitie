<?php
declare(strict_types=1);

/**
 * CompetitionDiscoveryService
 *
 * Bepaalt de reguliere competitiepoule en haalt de stand op.
 *
 * @package NevoboCompetitie
 * @version 1.0.0
 */

namespace NevoboCompetitie\Services;

defined('ABSPATH') || exit;

use NevoboCompetitie\Repository\StandingsRepository;
use WP_Error;

final class CompetitionDiscoveryService
{
    private StandingsRepository $standingsRepository;

    public function __construct(
        ?StandingsRepository $standingsRepository = null
    ) {
        $this->standingsRepository = $standingsRepository
            ?? new StandingsRepository();
    }

    /**
     * Haal de poule-indelingen op voor een team.
     *
     * @return array|WP_Error
     */
    private function discoverPool(string $teamPath)
    {
        $teamPath = trim($teamPath);

        if ($teamPath === '') {
            return new WP_Error(
                'nevobo_team_path_missing',
                'Er is geen geldig team-pad opgegeven.'
            );
        }

        return $this->standingsRepository->findByTeam(
            $teamPath
        );
    }

    /**
     * Geef de reguliere competitiestand terug voor een team.
     *
     * Nevobo kan voor één team meerdere poules teruggeven,
     * bijvoorbeeld een bekerpoule en een reguliere competitie.
     *
     * @return array|WP_Error
     */
    public function discoverStandings(string $teamPath)
    {
        $poolData = $this->discoverPool(
            $teamPath
        );

        if (is_wp_error($poolData)) {
            return $poolData;
        }

        $members = $poolData['hydra:member'] ?? [];

        if (!is_array($members) || $members === []) {
            return new WP_Error(
                'nevobo_pool_not_found',
                'Geen poule gevonden voor het opgegeven team.'
            );
        }

        $selectedPool = '';

        /*
         * Eerst zoeken naar een reguliere seniorencompetitie.
         */
        foreach ($members as $member) {
            if (!is_array($member)) {
                continue;
            }

            $pool = trim(
                (string) ($member['poule'] ?? '')
            );

            if ($pool === '') {
                continue;
            }

            if (
                str_contains(
                    $pool,
                    '/competitie-seniorencompetitie-'
                )
                &&
                !str_contains(
                    $pool,
                    '/bekertoernooi-'
                )
            ) {
                $selectedPool = $pool;
                break;
            }
        }

        /*
         * Fallback:
         * kies een poule die geen bekertoernooi is.
         */
        if ($selectedPool === '') {
            foreach ($members as $member) {
                if (!is_array($member)) {
                    continue;
                }

                $pool = trim(
                    (string) ($member['poule'] ?? '')
                );

                if (
                    $pool !== ''
                    &&
                    !str_contains(
                        $pool,
                        '/bekertoernooi-'
                    )
                ) {
                    $selectedPool = $pool;
                    break;
                }
            }
        }

        /*
         * Laatste fallback:
         * kies de eerste geldige poule.
         */
        if ($selectedPool === '') {
            foreach ($members as $member) {
                if (!is_array($member)) {
                    continue;
                }

                $pool = trim(
                    (string) ($member['poule'] ?? '')
                );

                if ($pool !== '') {
                    $selectedPool = $pool;
                    break;
                }
            }
        }

        if ($selectedPool === '') {
            return new WP_Error(
                'nevobo_pool_not_found',
                'Geen geldige competitiepoule gevonden.'
            );
        }

        $standingsData = $this->standingsRepository->findByPool(
            $selectedPool
        );

        if (is_wp_error($standingsData)) {
            return $standingsData;
        }

        $standings = $standingsData['hydra:member'] ?? [];

        if (!is_array($standings)) {
            return new WP_Error(
                'nevobo_standings_invalid',
                'De standgegevens van Nevobo hebben een onverwacht formaat.'
            );
        }

        if ($standings === []) {
            return [];
        }

        /*
         * Sorteer op positie.
         * Voor de start van de competitie kan positie nog 0 zijn.
         */
        usort(
            $standings,
            static function (array $a, array $b): int {
                $positionA = (int) ($a['positie'] ?? 0);
                $positionB = (int) ($b['positie'] ?? 0);

                if ($positionA === $positionB) {
                    return 0;
                }

                if ($positionA === 0) {
                    return 1;
                }

                if ($positionB === 0) {
                    return -1;
                }

                return $positionA <=> $positionB;
            }
        );

        return $standings;
    }
}