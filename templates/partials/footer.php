<?php
/**
 * Dashboardfooter.
 *
 * @package NevoboCompetitie
 */

defined( 'ABSPATH' ) || exit;
?>

<footer class="nvcmp-footer">
	<p>
		<?php echo esc_html( $data['documentation'] ); ?>
	</p>

	<p>
		<a
			href="<?php echo esc_url( $data['github_url'] ); ?>"
			target="_blank"
			rel="noopener noreferrer"
		>
			<?php esc_html_e( 'Bekijk het open-sourceproject op GitHub', 'nevobo-competitie' ); ?>
		</a>
	</p>

	<p class="description">
		<?php
		esc_html_e(
			'Deze plugin is een onafhankelijk open-sourceproject en wordt niet ontwikkeld, onderhouden of ondersteund door Nevobo.',
			'nevobo-competitie'
		);
		?>
	</p>
</footer>