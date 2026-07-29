<?php
/**
 * Hoofdtemplate van het beheerdashboard.
 *
 * @package NevoboCompetitie
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="wrap nvcmp-admin">
	<?php include NVCMP_PLUGIN_DIR . 'templates/partials/header.php'; ?>

	<?php include NVCMP_PLUGIN_DIR . 'templates/partials/notice.php'; ?>

	<div class="nvcmp-page-actions">
		<a
			class="button button-primary"
			href="<?php echo esc_url( $data['settings_url'] ); ?>"
		>
			<span class="dashicons dashicons-admin-settings" aria-hidden="true"></span>
			<?php esc_html_e( 'Instellingen openen', 'nevobo-competitie' ); ?>
		</a>
	</div>

	<?php include NVCMP_PLUGIN_DIR . 'templates/partials/cards.php'; ?>

	<section class="nvcmp-panel">
		<div class="nvcmp-section-heading">
			<span class="dashicons dashicons-info-outline" aria-hidden="true"></span>
			<h2><?php esc_html_e( 'Systeeminformatie', 'nevobo-competitie' ); ?></h2>
		</div>

		<table class="widefat striped nvcmp-system-table">
			<tbody>
				<tr>
					<th scope="row"><?php esc_html_e( 'WordPress-versie', 'nevobo-competitie' ); ?></th>
					<td><?php echo esc_html( $data['wp_version'] ); ?></td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'PHP-versie', 'nevobo-competitie' ); ?></th>
					<td><?php echo esc_html( $data['php_version'] ); ?></td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'Actief thema', 'nevobo-competitie' ); ?></th>
					<td><?php echo esc_html( $data['theme'] ); ?></td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'WordPress-tijdzone', 'nevobo-competitie' ); ?></th>
					<td><?php echo esc_html( $data['timezone'] ); ?></td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'SimpleXML', 'nevobo-competitie' ); ?></th>
					<td><?php echo esc_html( $data['simplexml'] ); ?></td>
				</tr>

				<tr>
					<th scope="row"><?php esc_html_e( 'WP-Cron', 'nevobo-competitie' ); ?></th>
					<td><?php echo esc_html( $data['cron_status'] ); ?></td>
				</tr>
			</tbody>
		</table>
	</section>

	<?php include NVCMP_PLUGIN_DIR . 'templates/partials/footer.php'; ?>
</div>