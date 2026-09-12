<?php
declare(strict_types=1);

namespace NevoboCompetitie\Repository;

use DateTimeImmutable;
use DateTimeInterface;
use NevoboCompetitie\Admin\Settings;
use NevoboCompetitie\Domain\CompetitionMatch;
use NevoboCompetitie\Services\CompetitionDiscoveryService;
use Throwable;
use WP_Error;

defined('ABSPATH') || exit;

/**
 * CompetitionRepository
 *
 * Centrale gegevensbron voor:
 * - programma
 * - uitslagen
 * - standen
 * - locaties
 *
 * Programma en uitslagen komen rechtstreeks uit de
 * officiële Nevobo API.
 *
 * @package NevoboCompetitie
 * @version 1.0.0
 */
final class CompetitionRepository
{
    private const API_BASE = 'https://api.nevobo.nl';

    /**
     * API-cacheduur.
     */
    private const CACHE_TTL = 15 * MINUTE_IN_SECONDS;

    /**
     * Poule-indelingen die binnen hetzelfde request
     * al zijn opgehaald.
     *
     * @var array<string,array<string,string>>
     */
    private array $poolTeamCache = [];

    /**
     * Sporthallen die binnen hetzelfde request
     * al zijn opgehaald.
     *
     * @var array<string,array<string,string>>
     */
    private array $sporthalCache = [];

    /**
     * Komende wedstrijden.
     *
     * Gespeelde en verwijderde wedstrijden worden
     * niet in het programma getoond.
     *
     * Vervallen, uitgestelde en afgebroken wedstrijden
     * blijven beschikbaar zodat de status zichtbaar
     * gemaakt kan worden.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findProgramma()
    {
        $matches = $this->getApiMatches();

        if (is_wp_error($matches)) {
            return $matches;
        }

        $now = current_datetime()->getTimestamp();

        $matches = array_values(
            array_filter(
                $matches,
                static function (CompetitionMatch $match) use ($now): bool {
                    $status = mb_strtolower(
                        trim($match->getStatus())
                    );

                    if (
                        in_array(
                            $status,
                            [
                                'gespeeld',
                                'verwijderd',
                            ],
                            true
                        )
                    ) {
                        return false;
                    }

                    return $match->getDateTime()->getTimestamp() >= $now;
                }
            )
        );

        usort(
            $matches,
            static fn(
                CompetitionMatch $a,
                CompetitionMatch $b
            ): int =>
                $a->getDateTime() <=> $b->getDateTime()
        );

        return $matches;
    }

    /**
     * Gespeelde wedstrijden.
     *
     * Nieuwste uitslag staat bovenaan.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findUitslagen()
    {
        $matches = $this->getApiMatches();

        if (is_wp_error($matches)) {
            return $matches;
        }

        $matches = array_values(
            array_filter(
                $matches,
                static fn(CompetitionMatch $match): bool =>
                    mb_strtolower(
                        trim($match->getStatus())
                    ) === 'gespeeld'
            )
        );

        usort(
            $matches,
            static fn(
                CompetitionMatch $a,
                CompetitionMatch $b
            ): int =>
                $b->getDateTime() <=> $a->getDateTime()
        );

        return $matches;
    }

    /**
     * Alle wedstrijden voor het ingestelde team.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findAll()
    {
        return $this->getApiMatches();
    }

    /**
     * Eerstvolgende wedstrijden.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findNext(int $limit = 10)
    {
        $matches = $this->findProgramma();

        if (is_wp_error($matches)) {
            return $matches;
        }

        return array_slice(
            $matches,
            0,
            max(1, $limit)
        );
    }

    /**
     * Filter programma op teamnaam.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findByTeam(string $team)
    {
        $matches = $this->findProgramma();

        if (is_wp_error($matches)) {
            return $matches;
        }

        $team = mb_strtolower(
            trim($team)
        );

        return array_values(
            array_filter(
                $matches,
                static fn(CompetitionMatch $match): bool =>
                    str_contains(
                        mb_strtolower($match->getHomeTeam()),
                        $team
                    )
                    ||
                    str_contains(
                        mb_strtolower($match->getAwayTeam()),
                        $team
                    )
            )
        );
    }

    /**
     * Filter programma op competitie.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findByCompetition(string $competition)
    {
        return $this->filter(
            'getCompetition',
            $competition
        );
    }

    /**
     * Filter programma op poule.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findByPool(string $pool)
    {
        return $this->filter(
            'getPool',
            $pool
        );
    }

    /**
     * Filter programma op sporthal.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findByVenue(string $venue)
    {
        return $this->filter(
            'getVenue',
            $venue
        );
    }

    /**
     * Filter programma op periode.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    public function findBetweenDates(
        DateTimeInterface $from,
        DateTimeInterface $to
    ) {
        $matches = $this->findProgramma();

        if (is_wp_error($matches)) {
            return $matches;
        }

        return array_values(
            array_filter(
                $matches,
                static fn(CompetitionMatch $match): bool =>
                    $match->getDateTime() >= $from
                    &&
                    $match->getDateTime() <= $to
            )
        );
    }

    /**
     * Stand voor het ingestelde standaardteam.
     *
     * @return array|WP_Error
     */
    public function findStandings()
    {
        $teamPath = $this->getDefaultTeamPath();

        if (is_wp_error($teamPath)) {
            return $teamPath;
        }

        $discovery = new CompetitionDiscoveryService();

        return $discovery->discoverStandings(
            $teamPath
        );
    }

    /**
     * Haal alle wedstrijden op uit de Nevobo API.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    private function getApiMatches()
    {
        $teamPath = $this->getDefaultTeamPath();

        if (is_wp_error($teamPath)) {
            return $teamPath;
        }

        $url = add_query_arg(
            [
                'team' => $teamPath,
            ],
            self::API_BASE . '/competitie/wedstrijden'
        );

        $data = $this->request($url);

        if (is_wp_error($data)) {
            return $data;
        }

        $items = $data['hydra:member'] ?? [];

        if (!is_array($items)) {
            return new WP_Error(
                'nevobo_matches_invalid',
                'De wedstrijdgegevens van Nevobo hebben een onverwacht formaat.'
            );
        }

        $matches = [];

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            try {
                $match = $this->createMatchFromApi(
                    $item
                );

                if ($match instanceof CompetitionMatch) {
                    $matches[] = $match;
                }
            } catch (Throwable $e) {
                error_log(
                    '[Nevobo Competitie] Wedstrijd overgeslagen: '
                    . $e->getMessage()
                );
            }
        }

        usort(
            $matches,
            static fn(
                CompetitionMatch $a,
                CompetitionMatch $b
            ): int =>
                $a->getDateTime() <=> $b->getDateTime()
        );

        return $matches;
    }

    /**
     * Maak één CompetitionMatch van API-data.
     */
    private function createMatchFromApi(
        array $item
    ): ?CompetitionMatch {
        $teamRefs = $item['teams'] ?? [];

        if (
            !is_array($teamRefs)
            ||
            count($teamRefs) < 2
        ) {
            return null;
        }

        $poolPath = trim(
            (string)($item['poule'] ?? '')
        );

        if ($poolPath === '') {
            return null;
        }

        $teamNames = $this->getPoolTeamNames(
            $poolPath
        );

        if (is_wp_error($teamNames)) {
            return null;
        }

        $homeRef = trim(
            (string)($teamRefs[0] ?? '')
        );

        $awayRef = trim(
            (string)($teamRefs[1] ?? '')
        );

        $homeTeam = trim(
            (string)($teamNames[$homeRef] ?? '')
        );

        $awayTeam = trim(
            (string)($teamNames[$awayRef] ?? '')
        );

        if (
            $homeTeam === ''
            ||
            $awayTeam === ''
        ) {
            return null;
        }

        $dateTimeValue = trim(
            (string)(
                $item['tijdstip']
                ??
                $item['datum']
                ??
                ''
            )
        );

        if ($dateTimeValue === '') {
            return null;
        }

        $dateTime = new DateTimeImmutable(
            $dateTimeValue
        );

        $status = $this->extractStatus(
            $item
        );

        $result = $this->extractResult(
            $item
        );

        $sets = $this->extractSets(
            $item
        );

        $matchNumber = trim(
            (string)(
                $item['code']
                ??
                $item['uuid']
                ??
                $item['@id']
                ??
                ''
            )
        );

        if ($matchNumber === '') {
            return null;
        }

        $permalink = trim(
            (string)($item['urlDwf'] ?? '')
        );

        if (
            $permalink !== ''
            &&
            filter_var(
                $permalink,
                FILTER_VALIDATE_URL
            ) === false
        ) {
            $permalink = '';
        }

        $location = [
            'venue' => '',
            'address' => '',
            'postal_code' => '',
            'city' => '',
        ];

        $sporthalPath = trim(
            (string)($item['sporthal'] ?? '')
        );

        if ($sporthalPath !== '') {
            $location = $this->getSporthalDetails(
                $sporthalPath
            );
        }

        return new CompetitionMatch(
            matchNumber: $matchNumber,
            homeTeam: $homeTeam,
            awayTeam: $awayTeam,
            dateTime: $dateTime,
            venue: $location['venue'],
            address: $location['address'],
            postalCode: $location['postal_code'],
            city: $location['city'],
            competition: '',
            pool: $poolPath,
            status: $status,
            result: $result,
            sets: $sets,
            permalink: $permalink,
            guid: trim(
                (string)($item['uuid'] ?? '')
            ),
        );
    }

    /**
     * Haal status uit een API-wedstrijd.
     */
    private function extractStatus(
        array $item
    ): string {
        $status = $item['status'] ?? null;

        if (!is_array($status)) {
            return '';
        }

        return trim(
            (string)(
                $status['waarde']
                ??
                $status['omschrijving']
                ??
                ''
            )
        );
    }

    /**
     * Haal einduitslag uit een API-wedstrijd.
     */
    private function extractResult(
        array $item
    ): string {
        $finalScore = $item['eindstand'] ?? null;

        if (
            is_array($finalScore)
            &&
            count($finalScore) >= 2
        ) {
            return sprintf(
                '%d-%d',
                (int)$finalScore[0],
                (int)$finalScore[1]
            );
        }

        return trim(
            (string)($item['volledigeUitslag'] ?? '')
        );
    }

    /**
     * Haal setstanden uit een API-wedstrijd.
     *
     * @return array<int,array<string,int>>
     */
    private function extractSets(
        array $item
    ): array {
        $apiSets = $item['setstanden'] ?? [];

        if (!is_array($apiSets)) {
            return [];
        }

        $sets = [];

        foreach ($apiSets as $set) {
            if (!is_array($set)) {
                continue;
            }

            $sets[] = [
                'set' => (int)($set['set'] ?? 0),
                'home' => (int)($set['puntenA'] ?? 0),
                'away' => (int)($set['puntenB'] ?? 0),
            ];
        }

        return $sets;
    }

    /**
     * Koppel poule-indeling-ID's aan teamnamen.
     *
     * @return array<string,string>|WP_Error
     */
    private function getPoolTeamNames(
        string $poolPath
    ) {
        if (isset($this->poolTeamCache[$poolPath])) {
            return $this->poolTeamCache[$poolPath];
        }

        $url = add_query_arg(
            [
                'poule' => $poolPath,
            ],
            self::API_BASE . '/competitie/pouleindelingen'
        );

        $data = $this->request($url);

        if (is_wp_error($data)) {
            return $data;
        }

        $members = $data['hydra:member'] ?? [];

        if (!is_array($members)) {
            return new WP_Error(
                'nevobo_pool_teams_invalid',
                'De teamgegevens van de poule hebben een onverwacht formaat.'
            );
        }

        $mapping = [];

        foreach ($members as $member) {
            if (!is_array($member)) {
                continue;
            }

            $id = trim(
                (string)($member['@id'] ?? '')
            );

            $name = trim(
                (string)($member['omschrijving'] ?? '')
            );

            if (
                $id !== ''
                &&
                $name !== ''
            ) {
                $mapping[$id] = $name;
            }
        }

        $this->poolTeamCache[$poolPath] = $mapping;

        return $mapping;
    }

    /**
     * Haal sporthalgegevens op.
     *
     * @return array{
     *     venue:string,
     *     address:string,
     *     postal_code:string,
     *     city:string
     * }
     */
    private function getSporthalDetails(
        string $sporthalPath
    ): array {
        if (isset($this->sporthalCache[$sporthalPath])) {
            return $this->sporthalCache[$sporthalPath];
        }

        $details = [
            'venue' => $this->sporthalFallbackName(
                $sporthalPath
            ),
            'address' => '',
            'postal_code' => '',
            'city' => '',
        ];

        $data = $this->request(
            self::API_BASE . $sporthalPath
        );

        if (is_wp_error($data)) {
            $this->sporthalCache[$sporthalPath] = $details;

            return $details;
        }

        $venue = trim(
            (string)($data['naam'] ?? '')
        );

        $city = trim(
            (string)($data['plaats'] ?? '')
        );

        $addressData = $data['adres'] ?? [];

        $address = '';
        $postalCode = '';

        if (is_array($addressData)) {
            $street = trim(
                (string)($addressData['straat'] ?? '')
            );

            $houseNumber = trim(
                (string)($addressData['huisnummer'] ?? '')
            );

            if ($street !== '') {
                $address = $street;

                if ($houseNumber !== '') {
                    $address .= ' ' . $houseNumber;
                }
            }

            $postalCode = trim(
                (string)($addressData['postcode'] ?? '')
            );

            if ($city === '') {
                $city = trim(
                    (string)($addressData['plaats'] ?? '')
                );
            }
        }

        if ($venue !== '') {
            $details['venue'] = $venue;
        }

        $details['address'] = $address;
        $details['postal_code'] = $postalCode;
        $details['city'] = $city;

        $this->sporthalCache[$sporthalPath] = $details;

        return $details;
    }

    /**
     * Maak een leesbare locatie als de locatie-API
     * tijdelijk niet beschikbaar is.
     */
    private function sporthalFallbackName(
        string $sporthalPath
    ): string {
        $slug = basename(
            rtrim($sporthalPath, '/')
        );

        if ($slug === '') {
            return '';
        }

        return ucwords(
            str_replace(
                '-',
                ' ',
                $slug
            )
        );
    }

    /**
     * Lees het ingestelde standaardteam.
     *
     * @return string|WP_Error
     */
    private function getDefaultTeamPath()
    {
        $settings = get_option(
            Settings::OPTION_NAME,
            []
        );

        $teamPath = trim(
            (string)($settings['default_team'] ?? '')
        );

        if ($teamPath === '') {
            return new WP_Error(
                'nevobo_default_team_missing',
                'Er is geen standaardteam ingesteld.'
            );
        }

        return $teamPath;
    }

    /**
     * GET-request naar de Nevobo API.
     *
     * Antwoorden worden tijdelijk opgeslagen in
     * WordPress transients zodat meerdere shortcodes
     * niet steeds dezelfde API-calls uitvoeren.
     *
     * @return array|WP_Error
     */
    private function request(
        string $url
    ) {
        $cacheKey = 'nvcmp_api_' . md5($url);

        $cached = get_transient(
            $cacheKey
        );

        if (is_array($cached)) {
            return $cached;
        }

        $response = wp_remote_get(
            $url,
            [
                'timeout' => 15,
                'headers' => [
                    'Accept' => 'application/ld+json, application/json',
                ],
            ]
        );

        if (is_wp_error($response)) {
            return $response;
        }

        $statusCode = wp_remote_retrieve_response_code(
            $response
        );

        if ($statusCode !== 200) {
            return new WP_Error(
                'nevobo_api_error',
                sprintf(
                    'De Nevobo API gaf HTTP-status %d terug.',
                    $statusCode
                )
            );
        }

        $data = json_decode(
            wp_remote_retrieve_body($response),
            true
        );

        if (!is_array($data)) {
            return new WP_Error(
                'nevobo_invalid_json',
                'De Nevobo API gaf ongeldige gegevens terug.'
            );
        }

        set_transient(
            $cacheKey,
            $data,
            self::CACHE_TTL
        );

        return $data;
    }

    /**
     * Algemeen programmafilter.
     *
     * @return array<CompetitionMatch>|WP_Error
     */
    private function filter(
        string $getter,
        string $value
    ) {
        $matches = $this->findProgramma();

        if (is_wp_error($matches)) {
            return $matches;
        }

        $value = mb_strtolower(
            trim($value)
        );

        return array_values(
            array_filter(
                $matches,
                static fn(CompetitionMatch $match): bool =>
                    str_contains(
                        mb_strtolower(
                            (string)$match->{$getter}()
                        ),
                        $value
                    )
            )
        );
    }
}