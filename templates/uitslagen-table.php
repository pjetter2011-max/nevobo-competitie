<?php
/**
 * Frontend template for displaying Nevobo match results.
 *
 * Available variables:
 *
 * @var array $matches
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

if (empty($matches)) : ?>
    <p><?php esc_html_e('Er zijn geen uitslagen beschikbaar.', 'nevobo-competitie'); ?></p>
<?php return;
endif;
?>

<table class="nvcmp-table nvcmp-results-table">
    <thead>
        <tr>
            <th><?php esc_html_e('Datum', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Tijd', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Thuis', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Uit', 'nevobo-competitie'); ?></th>
            <th><?php esc_html_e('Uitslag', 'nevobo-competitie'); ?></th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($matches as $match) : ?>
        <tr>
            <td><?php echo esc_html($match->getDateTime()->format('d-m-Y')); ?></td>
            <td><?php echo esc_html($match->getDateTime()->format('H:i')); ?></td>
            <td><?php echo esc_html($match->getHomeTeam()); ?></td>
            <td><?php echo esc_html($match->getAwayTeam()); ?></td>
            <td><?php echo esc_html($match->getResult()); ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>