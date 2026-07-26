<?php
/**
 * Dashboardcontroller.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Verzamelt gegevens en toont het beheerdashboard.
 */
final class Dashboard {

	/**
	 * Toont het dashboard.
	 */
	public function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die(
				esc_html__(
					'Je hebt onvoldoende rechten om deze pagina te bekijken.',
					'nevobo-competitie'
				)
			);
		}

		$theme            = wp_get_theme();
		$settings_service = new Settings();
		$settings         = $settings_service->get_settings( true );

		$association_code = isset( $settings['association_code'] )
			? trim( (string) $settings['association_code'] )
			: '';

		$association_name = isset( $settings['association_name'] )
			? trim( (string) $settings['association_name'] )
			: '';

		$data = array(
			'plugin_version'   => NVCMP_VERSION,
			'plugin_status'    => __( 'Actief', 'nevobo-competitie' ),
			'php_version'      => PHP_VERSION,
			'wp_version'       => get_bloginfo( 'version' ),
			'theme'            => $theme->get( 'Name' ),
			'timezone'         => wp_timezone_string(),
			'simplexml'        => extension_loaded( 'simplexml' )
				? __( 'Beschikbaar', 'nevobo-competitie' )
				: __( 'Niet beschikbaar', 'nevobo-competitie' ),
			'cron_status'      => defined( 'DISABLE_WP_CRON' ) && DISABLE_WP_CRON
				? __( 'Uitgeschakeld', 'nevobo-competitie' )
				: __( 'Beschikbaar', 'nevobo-competitie' ),
			'feed_status'      => '' !== $association_code
				? __( 'Klaar voor feedkoppeling', 'nevobo-competitie' )
				: __( 'Verenigingscode ontbreekt', 'nevobo-competitie' ),
			'cache_status'     => __( 'Nog niet beschikbaar', 'nevobo-competitie' ),
			'association_name' => $association_name,
			'association_code' => $association_code,
			'github_url'       => 'https://github.com/pjetter2011-max/nevobo-competitie',
			'settings_url'     => admin_url( 'admin.php?page=' . Settings::PAGE_SLUG ),
			'documentation'    => __(
				'De instellingenmodule is beschikbaar. De officiële feedkoppeling wordt in een volgende sprint toegevoegd.',
				'nevobo-competitie'
			),
		);

		include NVCMP_PLUGIN_DIR . 'templates/admin-dashboard.php';
	}
}