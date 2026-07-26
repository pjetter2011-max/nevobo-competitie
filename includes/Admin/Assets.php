<?php
/**
 * Beheerassets en beheerweergave van de plugin.
 *
 * @package NevoboCompetitie
 */

namespace NevoboCompetitie\Admin;

use WP_Hook;
use WP_Screen;

defined( 'ABSPATH' ) || exit;

/**
 * Laadt beheerassets en onderdrukt uitsluitend Mailchimp-meldingen.
 */
final class Assets {

	/**
	 * Registreert de WordPress-hooks.
	 */
	public function register(): void {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'current_screen', array( $this, 'suppress_mailchimp_notices' ), 1000 );
	}

	/**
	 * Laadt de beheer-CSS uitsluitend op pluginpagina's.
	 *
	 * @param string $hook_suffix Huidige WordPress-adminpagina.
	 */
	public function enqueue_assets( string $hook_suffix ): void {
		if ( ! $this->is_plugin_hook_suffix( $hook_suffix ) ) {
			return;
		}

		wp_enqueue_style(
			'nvcmp-admin',
			NVCMP_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			NVCMP_VERSION
		);
	}

	/**
	 * Verwijdert uitsluitend Mailchimp-gerelateerde admin notices
	 * op pagina's van Nevobo Competitie.
	 *
	 * WordPress core notices en meldingen van Nevobo Competitie
	 * blijven geregistreerd.
	 *
	 * @param WP_Screen $screen Huidig WordPress-scherm.
	 */
	public function suppress_mailchimp_notices( WP_Screen $screen ): void {
		if ( ! $this->is_plugin_screen( $screen ) ) {
			return;
		}

		$this->remove_matching_notice_callbacks( 'admin_notices' );
		$this->remove_matching_notice_callbacks( 'all_admin_notices' );
	}

	/**
	 * Controleert of een admin hook-suffix bij deze plugin hoort.
	 *
	 * @param string $hook_suffix WordPress hook-suffix.
	 */
	private function is_plugin_hook_suffix( string $hook_suffix ): bool {
		return in_array(
			$hook_suffix,
			array(
				'toplevel_page_nevobo-competitie',
				'nevobo-competitie_page_nevobo-competitie-settings',
			),
			true
		);
	}

	/**
	 * Controleert of het huidige scherm bij deze plugin hoort.
	 *
	 * @param WP_Screen $screen WordPress-scherm.
	 */
	private function is_plugin_screen( WP_Screen $screen ): bool {
		return in_array(
			$screen->id,
			array(
				'toplevel_page_nevobo-competitie',
				'nevobo-competitie_page_nevobo-competitie-settings',
			),
			true
		);
	}

	/**
	 * Verwijdert callbackfuncties waarvan de identiteit naar
	 * Mailchimp for WordPress verwijst.
	 *
	 * @param string $hook_name Naam van de notice-hook.
	 */
	private function remove_matching_notice_callbacks( string $hook_name ): void {
		global $wp_filter;

		if (
			! isset( $wp_filter[ $hook_name ] )
			|| ! $wp_filter[ $hook_name ] instanceof WP_Hook
		) {
			return;
		}

		foreach ( $wp_filter[ $hook_name ]->callbacks as $priority => $callbacks ) {
			foreach ( $callbacks as $callback_data ) {
				if ( ! isset( $callback_data['function'] ) ) {
					continue;
				}

				$callback   = $callback_data['function'];
				$identifier = $this->get_callback_identifier( $callback );

				if ( ! $this->is_mailchimp_callback( $identifier ) ) {
					continue;
				}

				remove_action( $hook_name, $callback, (int) $priority );
			}
		}
	}

	/**
	 * Maakt een leesbare identifier van een WordPress-callback.
	 *
	 * @param mixed $callback WordPress-callback.
	 */
	private function get_callback_identifier( $callback ): string {
		if ( is_string( $callback ) ) {
			return strtolower( $callback );
		}

		if ( is_array( $callback ) && 2 === count( $callback ) ) {
			$owner  = $callback[0];
			$method = is_string( $callback[1] ) ? $callback[1] : '';

			if ( is_object( $owner ) ) {
				return strtolower( get_class( $owner ) . '::' . $method );
			}

			if ( is_string( $owner ) ) {
				return strtolower( $owner . '::' . $method );
			}
		}

		if ( is_object( $callback ) ) {
			return strtolower( get_class( $callback ) );
		}

		return '';
	}

	/**
	 * Controleert of een callback bij Mailchimp for WordPress hoort.
	 *
	 * @param string $identifier Callbackidentifier.
	 */
	private function is_mailchimp_callback( string $identifier ): bool {
		if ( '' === $identifier ) {
			return false;
		}

		$markers = array(
			'mc4wp',
			'mailchimp',
			'ibericode',
		);

		foreach ( $markers as $marker ) {
			if ( false !== strpos( $identifier, $marker ) ) {
				return true;
			}
		}

		return false;
	}
}