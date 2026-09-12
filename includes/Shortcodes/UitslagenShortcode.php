<?php
/**
 * Shortcode: [nevobo_uitslagen]
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Shortcodes;

use NevoboCompetitie\Rendering\UitslagenRenderer;
use NevoboCompetitie\Repository\CompetitionRepository;
use WP_Error;

defined('ABSPATH') || exit;

final class UitslagenShortcode
{
    private CompetitionRepository $repository;
    private UitslagenRenderer $renderer;

    public function __construct(
        ?CompetitionRepository $repository = null,
        ?UitslagenRenderer $renderer = null
    ) {
        $this->repository = $repository ?? new CompetitionRepository();
        $this->renderer = $renderer ?? new UitslagenRenderer();
    }

    public function register(): void
    {
        add_shortcode('nevobo_uitslagen', [$this, 'render']);
    }

    /**
     * @param array<string,mixed> $atts
     */
    public function render(array $atts = []): string
    {
        $atts = shortcode_atts(
            [
                'limit' => '10',
            ],
            $atts,
            'nevobo_uitslagen'
        );

        $limit = max(
            1,
            (int)$atts['limit']
        );

        $matches = $this->repository->findUitslagen();

        if ($matches instanceof WP_Error) {
            return sprintf(
                '<div class="nvcmp-notice nvcmp-notice--error">%s</div>',
                esc_html($matches->get_error_message())
            );
        }

        $matches = array_slice(
            $matches,
            0,
            $limit
        );

        return $this->renderer->render(
            $matches
        );
    }
}