<?php
/**
 * Renders the match results table.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Rendering;

defined('ABSPATH') || exit;

final class UitslagenRenderer
{
    private TemplateLoader $templateLoader;

    public function __construct(?TemplateLoader $templateLoader = null)
    {
        $this->templateLoader = $templateLoader ?? new TemplateLoader();
    }

    /**
     * @param array<int,mixed> $matches
     */
    public function render(array $matches): string
    {
        return $this->templateLoader->render(
            'uitslagen-table',
            [
                'matches' => $matches,
            ]
        );
    }
}