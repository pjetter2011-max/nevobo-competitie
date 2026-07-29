<?php
declare(strict_types=1);

namespace NevoboCompetitie\Rendering;

defined('ABSPATH') || exit;

/**
 * ProgrammaRenderer
 *
 * Versie: 1.0.0
 *
 * Changelog:
 * - Eerste renderer voor [nevobo_programma].
 * - Alle HTML verplaatst uit de shortcode.
 * - Voorbereid op templates in een volgende stap.
 */
final class ProgrammaRenderer
{
    /**
     * @param array $matches
     * @param array $options
     */
    public function renderProgramma(array $matches, array $options = []): string
    {
        if ($matches === []) {
            return '<div class="nvcmp-message nvcmp-empty">Geen wedstrijden gevonden.</div>';
        }

        $limit = (int)($options['limit'] ?? count($matches));
        $matches = array_slice($matches, 0, $limit);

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
        return (string)ob_get_clean();
    }
}