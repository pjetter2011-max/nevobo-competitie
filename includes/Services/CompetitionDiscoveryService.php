<?php
declare(strict_types=1);

/**
 * CompetitionDiscoveryService
 *
 * Centrale service voor het automatisch bepalen van teams en poules.
 *
 * @package NevoboCompetitie
 * @since 1.2.0
 */

namespace NevoboCompetitie\Services;

defined('ABSPATH') || exit;

use NevoboCompetitie\Repository\CompetitionTeamRepository;
use NevoboCompetitie\Repository\StandingsRepository;
use WP_Error;

final class CompetitionDiscoveryService
{
    private CompetitionTeamRepository $teamRepository;
    private StandingsRepository $standingsRepository;

    public function __construct(
        ?CompetitionTeamRepository $teamRepository = null,
        ?StandingsRepository $standingsRepository = null
    ) {
        $this->teamRepository = $teamRepository ?? new CompetitionTeamRepository();
        $this->standingsRepository = $standingsRepository ?? new StandingsRepository();
    }

    /**
     * Geeft alle gevonden teams terug.
     *
     * @return array|\WP_Error
     */
    public function discoverTeams()
    {
        return $this->teamRepository->findTeams();
    }

    /**
     * Zoek een team op (gedeeltelijke) naam.
     *
     * @param string $teamName
     * @return object|null
     */
    public function findTeam(string $teamName)
    {
        $teams = $this->discoverTeams();

        if (is_wp_error($teams)) {
            return null;
        }

        $needle = mb_strtolower(trim($teamName));

        foreach ($teams as $team) {
            if (method_exists($team, 'getName')
                && str_contains(mb_strtolower($team->getName()), $needle)
            ) {
                return $team;
            }
        }

        return null;
    }

    /**
     * Bouw het Nevobo team-pad op.
     *
     * Voorbeeld:
     * /competitie/teams/ckl5f5f/dames/1
     *
     * @param string $clubCode
     * @param string $categorie
     * @param int    $teamNummer
     */
    public function buildTeamPath(
        string $clubCode,
        string $categorie,
        int $teamNummer
    ): string {
        return sprintf(
            '/competitie/teams/%s/%s/%d',
            strtolower(trim($clubCode)),
            strtolower(trim($categorie)),
            $teamNummer
        );
    }

    /**
     * Haal de poule-indeling op voor een team-pad.
     *
     * @param string $teamPath
     * @return array|WP_Error
     */
    public function discoverPool(string $teamPath)
    {
        return $this->standingsRepository->findPoolByTeam($teamPath);
    }

    /**
     * Geef de stand terug op basis van een team-pad.
     *
     * @param string $teamPath
     * @return array|\WP_Error
     */
    public function discoverStandings(string $teamPath)
    {
        $poolData = $this->discoverPool($teamPath);

        if (is_wp_error($poolData)) {
            return $poolData;
        }

        if (empty($poolData[0]['poule'])) {
            return new WP_Error(
                'nevobo_pool_not_found',
                'Geen poule gevonden voor het opgegeven team.'
            );
        }

        return $this->standingsRepository->findByPool(
            (string) $poolData[0]['poule']
        );
    }
}