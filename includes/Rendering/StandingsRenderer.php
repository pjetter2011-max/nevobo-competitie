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
     * Render de competitiestand.
     *
     * De Nevobo API levert de poule-indelingen als arrays.
     *
     * @param array<int, mixed> $rows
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
            <?php
            $position = $this->value($row, [
                'positie',
                'position',
                'getPosition',
            ]);

            $team = $this->value($row, [
                'omschrijving',
                'teamnaam',
                'teamName',
                'getTeamName',
                'team',
            ]);

            $played = $this->value($row, [
                'gespeeld',
                'played',
                'getPlayed',
            ]);

            $points = $this->value($row, [
                'punten',
                'points',
                'getPoints',
            ]);

            $setsFor = $this->value($row, [
                'setsVoor',
                'sets_for',
            ]);

            $setsAgainst = $this->value($row, [
                'setsTegen',
                'sets_against',
            ]);

            if ($setsFor !== '' || $setsAgainst !== '') {
                $sets = (string) $setsFor . ' - ' . (string) $setsAgainst;
            } else {
                $sets = $this->value($row, [
                    'sets',
                    'getSets',
                ]);
            }
            ?>
            <tr>
                <td><?php echo esc_html((string) $position); ?></td>
                <td><?php echo esc_html((string) $team); ?></td>
                <td><?php echo esc_html((string) $played); ?></td>
                <td><?php echo esc_html((string) $points); ?></td>
                <td><?php echo esc_html((string) $sets); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php

        return (string) ob_get_clean();
    }

    /**
     * Lees een waarde uit een API-array of object.
     *
     * @param mixed             $row
     * @param array<int,string> $candidates
     * @return mixed
     */
    private function value(mixed $row, array $candidates): mixed
    {
        foreach ($candidates as $candidate) {
            if (is_array($row) && array_key_exists($candidate, $row)) {
                return $row[$candidate];
            }

            if (is_object($row)) {
                if (method_exists($row, $candidate)) {
                    return $row->{$candidate}();
                }

                if (property_exists($row, $candidate)) {
                    return $row->{$candidate};
                }
            }
        }

        return '';
    }
}