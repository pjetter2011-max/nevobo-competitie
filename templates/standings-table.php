<?php
declare(strict_types=1);

/**
 * Template: Standen.
 *
 * Verwachte variabelen:
 * @var array $rows
 * @var \NevoboCompetitie\Rendering\StandingsRenderer $renderer
 */

use NevoboCompetitie\Rendering\StandingsRenderer;

defined('ABSPATH') || exit;

$rows = $rows ?? [];

if (!isset($renderer) || !$renderer instanceof StandingsRenderer) {
    $renderer = new StandingsRenderer();
}

echo $renderer->render($rows);