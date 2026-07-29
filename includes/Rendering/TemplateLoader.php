<?php
/**
 * Template loader.
 *
 * Loads frontend and admin templates.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Rendering;

use InvalidArgumentException;

defined( 'ABSPATH' ) || exit;

/**
 * Responsible for rendering plugin templates.
 */
final class TemplateLoader {

	/**
	 * Base template directory.
	 */
	private string $template_directory;

	/**
	 * Constructor.
	 */
	public function __construct(
		?string $template_directory = null
	) {
		$this->template_directory = $template_directory
			?? trailingslashit( NVCMP_PLUGIN_DIR ) . 'templates/';
	}

	/**
	 * Render a template.
	 *
	 * Example:
	 *
	 * render(
	 *     'frontend/table',
	 *     [
	 *         'matches' => $matches,
	 *     ]
	 * );
	 *
	 * @param string               $template Template name.
	 * @param array<string,mixed>  $data     Template variables.
	 */
	public function render(
		string $template,
		array $data = array()
	): string {

		$file = $this->getTemplatePath( $template );

		if ( ! file_exists( $file ) ) {
			throw new InvalidArgumentException(
				sprintf(
					'Template "%s" does not exist.',
					$template
				)
			);
		}

		if ( ! empty( $data ) ) {
			extract( $data, EXTR_SKIP );
		}

		ob_start();

		include $file;

		return (string) ob_get_clean();
	}

	/**
	 * Determine absolute template path.
	 */
	public function getTemplatePath(
		string $template
	): string {

		$template = ltrim( $template, '/' );

		if ( ! str_ends_with( $template, '.php' ) ) {
			$template .= '.php';
		}

		return $this->template_directory . $template;
	}

	/**
	 * Check whether a template exists.
	 */
	public function exists(
		string $template
	): bool {

		return file_exists(
			$this->getTemplatePath(
				$template
			)
		);
	}
}