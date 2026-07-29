<?php
declare(strict_types=1);

/**
 * Shortcode voor het tonen van Nevobo-standen.
 *
 * Gebruik:
 * [nevobo_stand poule="/competitie/poules/..."]
 *
 * @package NevoboCompetitie
 * @since 1.2.0
 */

namespace NevoboCompetitie\Shortcodes;

defined('ABSPATH') || exit;

use NevoboCompetitie\Repository\StandingsRepository;

final class StandingsShortcode
{
    private StandingsRepository $repository;

    public function __construct(?StandingsRepository $repository = null)
    {
        $this->repository = $repository ?? new StandingsRepository();

        add_shortcode('nevobo_stand', [$this, 'render']);
    }

    /**
     * Render de stand.
     *
     * @param array<string,string> $atts
     */
    public function render(array $atts = []): string
    {
        $atts = shortcode_atts(
            [
                'poule' => '',
            ],
            $atts,
            'nevobo_stand'
        );

        if ($atts['poule'] === '') {
            return '<p><strong>Nevobo Competitie:</strong> attribuut "poule" ontbreekt.</p>';
        }

        $standings = $this->repository->findByPool($atts['poule']);

        if (is_wp_error($standings)) {
            return '<p>' . esc_html($standings->get_error_message()) . '</p>';
        }

        if (empty($standings)) {
            return '<p>Geen stand gevonden.</p>';
        }

        ob_start();
        ?>
<table class="nevobo-standings">
    <thead>
    <tr>
        <th>#</th>
        <th>Team</th>
        <th>G</th>
        <th>P</th>
        <th>SV</th>
        <th>ST</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($standings as $standing) : ?>
        <tr>
            <td><?php echo esc_html((string) $standing->getPosition()); ?></td>
            <td><?php echo esc_html($standing->getTeam()); ?></td>
            <td><?php echo esc_html((string) $standing->getPlayed()); ?></td>
            <td><?php echo esc_html((string) $standing->getPoints()); ?></td>
            <td><?php echo esc_html((string) $standing->getSetsFor()); ?></td>
            <td><?php echo esc_html((string) $standing->getSetsAgainst()); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php
        return (string) ob_get_clean();
    }
}