<?php
/**
 * Frontend table template.
 *
 * Version: 1.0.0
 *
 * Expected variables:
 * @var array<int,\NevoboCompetitie\Domain\NevoboMatch> $matches
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

$matches = $matches ?? [];

if (empty($matches)) : ?>
<div class="nvcmp-empty">
	<p><?php esc_html_e('Er zijn geen wedstrijden gevonden.', 'nevobo-competitie'); ?></p>
</div>
<?php return; endif; ?>

<div class="nvcmp-programma">

	<table class="nvcmp-table widefat striped">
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

		<?php foreach ($matches as $match) : ?>

			<tr>
				<td><?php echo esc_html($match->getDate('d-m-Y')); ?></td>

				<td><?php echo esc_html($match->getTime('H:i')); ?></td>

				<td><?php echo esc_html($match->getHomeTeam()); ?></td>

				<td><?php echo esc_html($match->getAwayTeam()); ?></td>

				<td>
					<strong><?php echo esc_html($match->getVenue()); ?></strong>

					<?php if ($match->getAddress() !== '') : ?>
						<br>
						<?php echo esc_html($match->getAddress()); ?>
					<?php endif; ?>

					<?php if ($match->getPostalCode() !== '' || $match->getCity() !== '') : ?>
						<br>
						<?php
						echo esc_html(
							trim(
								$match->getPostalCode() . ' ' . $match->getCity()
							)
						);
						?>
					<?php endif; ?>
				</td>
			</tr>

		<?php endforeach; ?>

		</tbody>
	</table>

</div>