<?php
/**
 * Template: Programma tabel
 *
 * @var array $matches
 *
 * @package NevoboCompetitie
 * @version 1.0.0
 */

declare(strict_types=1);

defined('ABSPATH') || exit;
?>

<div class="nvcmp-table-wrapper">
    <table class="nvcmp-table nvcmp-programma">
        <thead>
        <tr>
            <th><?php esc_html_e('Datum', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Tijd', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Thuis', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Uit', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Locatie', 'nevobo-competitie'); ?></th>
        </tr>
        </thead>

        <tbody>
        <?php if (empty($matches)) : ?>
            <tr>
                <td colspan="5">
                    <?php esc_html_e(
                        'Geen wedstrijden gevonden.',
                        'nevobo-competitie'
                    ); ?>
                </td>
            </tr>
        <?php else : ?>

            <?php foreach ($matches as $match) : ?>
                <tr>
                    <td>
                        <?php echo esc_html(
                            $match->getDate('d-m-Y')
                        ); ?>
                    </td>

                    <td>
                        <?php echo esc_html(
                            $match->getTime('H:i')
                        ); ?>
                    </td>

                    <td>
                        <?php echo esc_html(
                            $match->getHomeTeam()
                        ); ?>
                    </td>

                    <td>
                        <?php echo esc_html(
                            $match->getAwayTeam()
                        ); ?>
                    </td>

                    <td>
                        <?php echo esc_html(
                            $match->getVenue()
                        ); ?>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php endif; ?>
        </tbody>
    </table>
</div>