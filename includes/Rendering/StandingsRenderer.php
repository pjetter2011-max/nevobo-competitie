<?php
declare(strict_types=1);

/**
 * Renders the standings table.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Rendering;

defined('ABSPATH') || exit;

final class StandingsRenderer
{
    /**
     * @param array<int, object> $rows
     */
    public function render(array $rows): string
    {
        if ($rows === []) {
            return (new NoticeRenderer())->info(
                'Geen stand beschikbaar',
                'Er is op dit moment nog geen competitiestand beschikbaar voor deze vereniging.'
            );
        }

        ob_start();
        ?>
<div class="nvcmp-table-wrapper">
    <table class="nvcmp-table nvcmp-standings-table">
        <thead>
        <tr>
            <th>Pos</th>
            <th>Team</th>
            <th>G</th>
            <th>P</th>
            <th>Sets</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $row) : ?>
            <tr>
                <td><?php echo esc_html((string) $this->value($row, ['getPosition','position'])); ?></td>
                <td><?php echo esc_html((string) $this->value($row, ['getTeamName','teamName','team'])); ?></td>
                <td><?php echo esc_html((string) $this->value($row, ['getPlayed','played'])); ?></td>
                <td><?php echo esc_html((string) $this->value($row, ['getPoints','points'])); ?></td>
                <td><?php echo esc_html((string) $this->value($row, ['getSets','sets'])); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
        return (string) ob_get_clean();
    }

    /**
     * @param object $row
     * @param array<int,string> $candidates
     */
    private function value(object $row, array $candidates): mixed
    {
        foreach ($candidates as $candidate) {
            if (method_exists($row, $candidate)) {
                return $row->{$candidate}();
            }

            if (property_exists($row, $candidate)) {
                return $row->{$candidate};
            }
        }

        return '';
    }
}