<?php
declare(strict_types=1);

namespace NevoboCompetitie\Shortcodes;

use NevoboCompetitie\Feed\PouleService;
use NevoboCompetitie\Feed\TeamService;

defined('ABSPATH') || exit;

final class DeveloperApiTestShortcode
{
    public function register(): void
    {
        add_shortcode('nevobo_api_test', [$this, 'render']);
    }

    public function render(): string
    {
        if (!current_user_can('manage_options')) {
            return '';
        }

        $teams = (new TeamService())->getTeams();

        if (is_wp_error($teams)) {
            return '<pre>' . esc_html($teams->get_error_message()) . '</pre>';
        }

        if (empty($teams)) {
            return '<pre>Geen teams gevonden.</pre>';
        }

        $firstTeam = $teams[0];
        $teamUri = $firstTeam['@id'] ?? $firstTeam['id'] ?? $firstTeam['iri'] ?? '';

        $result = $teamUri !== '' ? (new PouleService())->getPoule($teamUri) : null;

        ob_start(); ?>
<h2>Nevobo API Test</h2>
<h3>Eerste team</h3>
<pre><?php echo esc_html(print_r($firstTeam, true)); ?></pre>
<h3>Team URI</h3>
<pre><?php echo esc_html($teamUri); ?></pre>
<h3>PouleService response</h3>
<pre><?php
if ($result instanceof \WP_Error) {
    echo esc_html($result->get_error_message());
} else {
    echo esc_html(json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?></pre>
<?php
        return (string)ob_get_clean();
    }
}