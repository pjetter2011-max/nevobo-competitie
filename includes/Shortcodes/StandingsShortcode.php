<?php
declare(strict_types=1);

namespace NevoboCompetitie\Shortcodes;

defined('ABSPATH') || exit;

use NevoboCompetitie\Repository\CompetitionRepository;
use NevoboCompetitie\Rendering\StandingsRenderer;

/**
 * Shortcode: [nevobo_standen]
 */
final class StandingsShortcode
{
    public const TAG = 'nevobo_standen';

    public function register(): void
    {
        add_shortcode(self::TAG, [$this, 'render']);
    }

    public function render(): string
    {
        $repository = new CompetitionRepository();
        $rows = $repository->findStandings();

        if (is_wp_error($rows)) {
            return (new \NevoboCompetitie\Rendering\NoticeRenderer())->error(
                'Stand kon niet worden geladen',
                $rows->get_error_message()
            );
        }

        $renderer = new StandingsRenderer();

        ob_start();

        $template = plugin_dir_path(dirname(__DIR__, 2)) . 'templates/standings-table.php';

        if (file_exists($template)) {
            require $template;
        } else {
            echo $renderer->render($rows);
        }

        return (string) ob_get_clean();
    }
}