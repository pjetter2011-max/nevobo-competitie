<?php
/**
 * Template van de instellingenpagina.
 *
 * @package NevoboCompetitie
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="wrap nvcmp-admin">
	<header class="nvcmp-header">
		<div class="nvcmp-header-identity">
			<div class="nvcmp-header-icon" aria-hidden="true">
				<span class="dashicons dashicons-admin-settings"></span>
			</div>

			<div>
				<h1><?php esc_html_e( 'Instellingen', 'nevobo-competitie' ); ?></h1>

				<p>
					<?php
					esc_html_e(
						'Beheer de algemene instellingen van Nevobo Competitie.',
						'nevobo-competitie'
					);
					?>
				</p>
			</div>
		</div>

		<div class="nvcmp-header-actions">
			<span class="nvcmp-version">
				<?php
				printf(
					/* translators: %s is the plugin version. */
					esc_html__( 'Versie %s', 'nevobo-competitie' ),
					esc_html( NVCMP_VERSION )
				);
				?>
			</span>

			<a
				class="button"
				href="<?php echo esc_url( $data['dashboard_url'] ); ?>"
			>
				<?php esc_html_e( 'Terug naar dashboard', 'nevobo-competitie' ); ?>
			</a>
		</div>
	</header>

	<?php settings_errors( $data['option_name'] ); ?>

	<div class="nvcmp-settings-layout">
		<main class="nvcmp-settings-main">
			<form action="options.php" method="post">
				<?php settings_fields( $data['option_group'] ); ?>

				<?php do_settings_sections( $data['page_slug'] ); ?>

				<?php submit_button( __( 'Instellingen opslaan', 'nevobo-competitie' ) ); ?>
			</form>
		</main>

		<aside class="nvcmp-settings-sidebar">
			<section class="nvcmp-panel">
				<div class="nvcmp-section-heading">
					<span class="dashicons dashicons-editor-help" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'Hulp bij invullen', 'nevobo-competitie' ); ?></h2>
				</div>

				<p>
					<?php
					esc_html_e(
						'Voor Flash Veendam kan de verenigingscode CKL5F5F worden gebruikt.',
						'nevobo-competitie'
					);
					?>
				</p>

				<p>
					<?php
					esc_html_e(
						'De standaardregio is Regio Noord. Laat debugmodus normaal uitgeschakeld.',
						'nevobo-competitie'
					);
					?>
				</p>
			</section>

			<section class="nvcmp-panel">
				<div class="nvcmp-section-heading">
					<span class="dashicons dashicons-chart-bar" aria-hidden="true"></span>
					<h2><?php esc_html_e( 'Huidige status', 'nevobo-competitie' ); ?></h2>
				</div>

				<dl class="nvcmp-settings-summary">
					<div>
						<dt><?php esc_html_e( 'Vereniging', 'nevobo-competitie' ); ?></dt>
						<dd>
							<?php
							echo '' !== trim( (string) $data['settings']['association_name'] )
								? esc_html( (string) $data['settings']['association_name'] )
								: esc_html__( 'Niet ingesteld', 'nevobo-competitie' );
							?>
						</dd>
					</div>

					<div>
						<dt><?php esc_html_e( 'Verenigingscode', 'nevobo-competitie' ); ?></dt>
						<dd>
							<?php
							echo '' !== trim( (string) $data['settings']['association_code'] )
								? esc_html( (string) $data['settings']['association_code'] )
								: esc_html__( 'Niet ingesteld', 'nevobo-competitie' );
							?>
						</dd>
					</div>

					<div>
						<dt><?php esc_html_e( 'Cacheduur', 'nevobo-competitie' ); ?></dt>
						<dd>
							<?php
							printf(
								/* translators: %d is the cache duration in minutes. */
								esc_html__( '%d minuten', 'nevobo-competitie' ),
								absint( $data['settings']['cache_duration'] )
							);
							?>
						</dd>
					</div>

					<div>
						<dt><?php esc_html_e( 'Debugmodus', 'nevobo-competitie' ); ?></dt>
						<dd>
							<?php
							echo ! empty( $data['settings']['debug_mode'] )
								? esc_html__( 'Ingeschakeld', 'nevobo-competitie' )
								: esc_html__( 'Uitgeschakeld', 'nevobo-competitie' );
							?>
						</dd>
					</div>
				</dl>
			</section>
		</aside>
	</div>
</div>