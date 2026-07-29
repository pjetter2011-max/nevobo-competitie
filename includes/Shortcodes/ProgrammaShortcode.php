<?php
declare(strict_types=1);

namespace NevoboCompetitie\Shortcodes;

use NevoboCompetitie\Repository\CompetitionRepository;
use NevoboCompetitie\Rendering\ProgrammaRenderer;

defined('ABSPATH') || exit;

/**
 * ProgrammaShortcode
 *
 * Versie: 2.0.0
 *
 * Changelog:
 * - Shortcode fungeert uitsluitend als controller.
 * - HTML is verplaatst naar ProgrammaRenderer.
 * - Ondersteunt limit, team, competition, pool en venue.
 * - Voorbereid op uitbreidingen zonder wijziging van de shortcode.
 */
final class ProgrammaShortcode
{
    private CompetitionRepository $repository;
    private ProgrammaRenderer $renderer;

    public function __construct(
        ?CompetitionRepository $repository = null,
        ?ProgrammaRenderer $renderer = null
    ) {
        $this->repository = $repository ?? new CompetitionRepository();
        $this->renderer   = $renderer ?? new ProgrammaRenderer();
    }

    public function register(): void
    {
        add_shortcode('nevobo_programma', [$this, 'render']);
    }

    /**
     * @param array<string,string> $atts
     */
    public function render(array $atts = []): string
    {
        $atts = shortcode_atts([
            'limit'       => '10',
            'team'        => '',
            'competition' => '',
            'pool'        => '',
            'venue'       => '',
            'order'       => 'asc',
        ], $atts, 'nevobo_programma');

        if ($atts['team'] !== '') {
            $matches = $this->repository->findByTeam($atts['team']);
        } elseif ($atts['competition'] !== '') {
            $matches = $this->repository->findByCompetition($atts['competition']);
        } elseif ($atts['pool'] !== '') {
            $matches = $this->repository->findByPool($atts['pool']);
        } elseif ($atts['venue'] !== '') {
            $matches = $this->repository->findByVenue($atts['venue']);
        } else {
            $matches = $this->repository->findNext((int)$atts['limit']);
        }

        if (is_wp_error($matches)) {
            return sprintf(
                '<div class="nvcmp-message nvcmp-error">%s</div>',
                esc_html($matches->get_error_message())
            );
        }

        return $this->renderer->renderProgramma(
            $matches,
            [
                'limit' => (int)$atts['limit'],
                'order' => strtolower((string)$atts['order']),
                'team' => (string)$atts['team'],
                'competition' => (string)$atts['competition'],
                'pool' => (string)$atts['pool'],
                'venue' => (string)$atts['venue'],
            ]
        );
    }
}