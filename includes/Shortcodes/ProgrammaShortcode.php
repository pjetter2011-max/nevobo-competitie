<?php
declare(strict_types=1);

/**
 * Definitieve shortcode voor het tonen van het Nevobo-programma.
 *
 * Gebruik:
 * [nevobo_programma]
 * [nevobo_programma limit="10"]
 * [nevobo_programma team="DS 1"]
 * [nevobo_programma competition="2e divisie"]
 * [nevobo_programma pool="A"]
 *
 * Version: 1.3.0
 *
 * Changelog:
 * - findNext() gebruikt i.p.v. findUpcoming().
 * - getVenue() gebruikt i.p.v. getLocation().
 * - Ondersteuning voor limit, team, competition en pool.
 * - Responsive wrapper toegevoegd.
 * - Verbeterde escaping en foutafhandeling.
 */

namespace NevoboCompetitie\Shortcodes;

use NevoboCompetitie\Domain\CompetitionMatch;
use NevoboCompetitie\Repository\CompetitionRepository;

defined('ABSPATH') || exit;

final class ProgrammaShortcode
{
    private CompetitionRepository $repository;

    public function __construct(?CompetitionRepository $repository = null)
    {
        $this->repository = $repository ?? new CompetitionRepository();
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
            'limit' => '10',
            'team' => '',
            'competition' => '',
            'pool' => '',
        ], $atts, 'nevobo_programma');

        if ($atts['team'] !== '') {
            $matches = $this->repository->findByTeam($atts['team']);
        } elseif ($atts['competition'] !== '') {
            $matches = $this->repository->findByCompetition($atts['competition']);
        } elseif ($atts['pool'] !== '') {
            $matches = $this->repository->findByPool($atts['pool']);
        } else {
            $matches = $this->repository->findNext((int) $atts['limit']);
        }

        if (is_wp_error($matches)) {
            return sprintf(
                '<div class="nvcmp-message nvcmp-error">%s</div>',
                esc_html($matches->get_error_message())
            );
        }

        if ($matches === []) {
            return '<div class="nvcmp-message nvcmp-empty">Geen wedstrijden gevonden.</div>';
        }

        ob_start();
        ?>
<div class="nvcmp-table-wrapper">
<table class="nvcmp-table nvcmp-programma">
    <thead>
    <tr>
        <th>Datum</th>
        <th>Tijd</th>
        <th>Thuis</th>
        <th>Uit</th>
        <th>Locatie</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($matches as $match) : ?>
        <?php /** @var CompetitionMatch $match */ ?>
        <tr>
            <td><?php echo esc_html($match->getDate('d-m-Y')); ?></td>
            <td><?php echo esc_html($match->getTime('H:i')); ?></td>
            <td><?php echo esc_html($match->getHomeTeam()); ?></td>
            <td><?php echo esc_html($match->getAwayTeam()); ?></td>
            <td><?php echo esc_html($match->getVenue()); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php
        return (string) ob_get_clean();
    }
}