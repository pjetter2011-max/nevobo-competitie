<?php
/**
 * Dashboardheader.
 *
 * @package NevoboCompetitie
 */

defined( 'ABSPATH' ) || exit;
?>

<header class="nvcmp-header">
	<div>
		<h1><?php esc_html_e( 'Nevobo Competitie', 'nevobo-competitie' ); ?></h1>

		<p>
			<?php esc_html_e(
				'Open-source WordPress-plugin voor Nederlandse volleybalcompetitiegegevens.',
				'nevobo-competitie'
			); ?>
		</p>
	</div>

	<span class="nvcmp-version">
		<?php
		printf(
			/* translators: %s is the plugin version. */
			esc_html__( 'Versie %s', 'nevobo-competitie' ),
			esc_html( $data['plugin_version'] )
		);
		?>
	</span>
</header>