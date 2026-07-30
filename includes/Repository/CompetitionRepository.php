<?php
declare(strict_types=1);

namespace NevoboCompetitie\Repository;

use DateTimeInterface;
use NevoboCompetitie\Domain\CompetitionMatch;
use NevoboCompetitie\Factory\MatchFactory;
use NevoboCompetitie\Feed\FeedService;
use NevoboCompetitie\Feed\FeedUrlBuilder;
use NevoboCompetitie\Parser\DescriptionParser;
use NevoboCompetitie\Admin\Settings;
use NevoboCompetitie\Services\CompetitionDiscoveryService;
use Throwable;
use WP_Error;

defined('ABSPATH') || exit;

/**
 * CompetitionRepository
 *
 * Version: 1.3.0
 *
 * Changelog:
 * - findByVenue() toegevoegd.
 * - Consistente filtermethoden.
 * - Bestaande functionaliteit behouden.
 */
final class CompetitionRepository
{
    private FeedService $feedService;
    private MatchFactory $matchFactory;

    public function __construct(?FeedService $feedService = null, ?MatchFactory $matchFactory = null)
    {
        $this->feedService = $feedService ?? new FeedService(new FeedUrlBuilder());
        $this->matchFactory = $matchFactory ?? new MatchFactory(new DescriptionParser());
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findProgramma()
    {
        return $this->convert($this->feedService->getProgrammaItems());
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findUitslagen()
    {
        return $this->convert($this->feedService->getUitslagenItems());
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findAll()
    {
        return $this->findProgramma();
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findNext(int $limit = 10)
    {
        $matches = $this->findProgramma();
        if (is_wp_error($matches)) {
            return $matches;
        }

        $now = current_time('timestamp');

        $matches = array_values(array_filter(
            $matches,
            static fn(CompetitionMatch $m): bool => $m->getDateTime()->getTimestamp() >= $now
        ));

        return array_slice($matches, 0, max(1, $limit));
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findByTeam(string $team)
    {
        $matches = $this->findProgramma();
        if (is_wp_error($matches)) {
            return $matches;
        }

        $team = mb_strtolower($team);

        return array_values(array_filter(
            $matches,
            static fn(CompetitionMatch $m): bool =>
                str_contains(mb_strtolower($m->getHomeTeam()), $team)
                || str_contains(mb_strtolower($m->getAwayTeam()), $team)
        ));
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findByCompetition(string $competition)
    {
        return $this->filter('getCompetition', $competition);
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findByPool(string $pool)
    {
        return $this->filter('getPool', $pool);
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findByVenue(string $venue)
    {
        return $this->filter('getVenue', $venue);
    }

    /** @return array<CompetitionMatch>|WP_Error */
    public function findBetweenDates(DateTimeInterface $from, DateTimeInterface $to)
    {
        $matches = $this->findProgramma();
        if (is_wp_error($matches)) {
            return $matches;
        }

        return array_values(array_filter(
            $matches,
            static fn(CompetitionMatch $m): bool =>
                $m->getDateTime() >= $from && $m->getDateTime() <= $to
        ));
    }


    /**
     * Haal de stand op voor het ingestelde standaardteam.
     *
     * @return array|WP_Error
     */
    public function findStandings()
    {
        $settings = get_option(Settings::OPTION_NAME, []);
        $teamPath = trim((string)($settings['default_team'] ?? ''));

        if ($teamPath === '') {
            return new WP_Error(
                'nevobo_default_team_missing',
                'Er is geen standaardteam ingesteld.'
            );
        }

        $discovery = new CompetitionDiscoveryService();

        return $discovery->discoverStandings($teamPath);
    }

    /** @param array|WP_Error $items
     * @return array<CompetitionMatch>|WP_Error
     */
    private function convert($items)
    {
        if (is_wp_error($items)) {
            return $items;
        }

        $matches = [];
        $errors = [];

        foreach ($items as $index => $item) {
            try {
                $matches[] = $this->matchFactory->create($item);
            } catch (Throwable $e) {
                $title = trim((string)($item->title ?? 'Onbekend'));
                $msg = sprintf(
                    'Item %d ("%s"): %s in %s:%d',
                    $index + 1,
                    $title,
                    $e->getMessage(),
                    basename($e->getFile()),
                    $e->getLine()
                );
                error_log('[CompetitionRepository] ' . $msg);
                $errors[] = $msg;
            }
        }

        if ($matches === [] && $errors !== []) {
            return new WP_Error(
                'competition_parse_failed',
                implode("\n", array_slice($errors, 0, 10))
            );
        }

        usort(
            $matches,
            static fn(CompetitionMatch $a, CompetitionMatch $b) =>
                $a->getDateTime() <=> $b->getDateTime()
        );

        return $matches;
    }

    /** @return array<CompetitionMatch>|WP_Error */
    private function filter(string $getter, string $value)
    {
        $matches = $this->findProgramma();
        if (is_wp_error($matches)) {
            return $matches;
        }

        $value = mb_strtolower($value);

        return array_values(array_filter(
            $matches,
            static fn(CompetitionMatch $m): bool =>
                str_contains(
                    mb_strtolower((string) $m->{$getter}()),
                    $value
                )
        ));
    }
}