<?php
/**
 * Centrale pluginclass.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Core;

defined( 'ABSPATH' ) || exit;

/**
 * Registreert de eerste WordPress-functionaliteit.
 */
final class Plugin {

	/**
	 * Registreert de WordPress-hooks.
	 */
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'register_admin_menu' ) );
	}

	/**
	 * Registreert het hoofdmenu in WordPress.
	 */
	public function register_admin_menu(): void {
		add_menu_page(
			__( 'Nevobo Competitie', 'nevobo-competitie' ),
			__( 'Nevobo Competitie', 'nevobo-competitie' ),
			'manage_options',
			'nevobo-competitie',
			array( $this, 'render_admin_page' ),
			'dashicons-list-view',
			58
		);
	}

	/**
	 * Toont de eerste beheerpagina.
	 */
	public function render_admin_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Nevobo Competitie', 'nevobo-competitie' ); ?></h1>

			<p>
				<?php esc_html_e(
					'De basis van de plugin werkt. In de volgende stappen voegen we instellingen, feeds en competitiegegevens toe.',
					'nevobo-competitie'
				); ?>
			</p>

			<table class="widefat striped" style="max-width: 700px;">
				<tbody>
					<tr>
						<th><?php esc_html_e( 'Pluginversie', 'nevobo-competitie' ); ?></th>
						<td><?php echo esc_html( NVCMP_VERSION ); ?></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Status', 'nevobo-competitie' ); ?></th>
						<td><?php esc_html_e( 'Pluginbasis actief', 'nevobo-competitie' ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
		<?php
	}
}