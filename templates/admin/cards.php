<?php
/**
 * Statuskaarten van het dashboard.
 *
 * @package NevoboCompetitie
 */

defined( 'ABSPATH' ) || exit;
?>

<section
	class="nvcmp-cards"
	aria-label="<?php esc_attr_e( 'Pluginstatus', 'nevobo-competitie' ); ?>"
>
	<article class="nvcmp-card">
		<div class="nvcmp-card-heading">
			<span class="dashicons dashicons-yes-alt" aria-hidden="true"></span>
			<h2><?php esc_html_e( 'Plugin', 'nevobo-competitie' ); ?></h2>
		</div>

		<p>
			<span class="nvcmp-badge nvcmp-badge-success">
				<?php echo esc_html( $data['plugin_status'] ); ?>
			</span>
		</p>

		<p class="nvcmp-card-description">
			<?php
			printf(
				/* translators: %s is the plugin version. */
				esc_html__( 'Versie %s is actief.', 'nevobo-competitie' ),
				esc_html( $data['plugin_version'] )
			);
			?>
		</p>
	</article>

	<article class="nvcmp-card">
		<div class="nvcmp-card-heading">
			<span class="dashicons dashicons-rss" aria-hidden="true"></span>
			<h2><?php esc_html_e( 'Nevobo-feed', 'nevobo-competitie' ); ?></h2>
		</div>

		<p>
			<span
				class="<?php echo '' !== $data['association_code'] ? 'nvcmp-badge nvcmp-badge-ready' : 'nvcmp-badge nvcmp-badge-neutral'; ?>"
			>
				<?php echo esc_html( $data['feed_status'] ); ?>
			</span>
		</p>

		<p class="nvcmp-card-description">
			<?php if ( '' !== $data['association_name'] ) : ?>
				<?php
				printf(
					/* translators: %s is the association name. */
					esc_html__( 'Vereniging: %s', 'nevobo-competitie' ),
					esc_html( $data['association_name'] )
				);
				?>
			<?php else : ?>
				<?php
				esc_html_e(
					'Vul eerst de verenigingsgegevens in.',
					'nevobo-competitie'
				);
				?>
			<?php endif; ?>
		</p>
	</article>

	<article class="nvcmp-card">
		<div class="nvcmp-card-heading">
			<span class="dashicons dashicons-database" aria-hidden="true"></span>
			<h2><?php esc_html_e( 'Cache', 'nevobo-competitie' ); ?></h2>
		</div>

		<p>
			<span class="nvcmp-badge nvcmp-badge-neutral">
				<?php echo esc_html( $data['cache_status'] ); ?>
			</span>
		</p>

		<p class="nvcmp-card-description">
			<?php
			esc_html_e(
				'Caching wordt toegevoegd zodra de feedservice beschikbaar is.',
				'nevobo-competitie'
			);
			?>
		</p>
	</article>
</section>