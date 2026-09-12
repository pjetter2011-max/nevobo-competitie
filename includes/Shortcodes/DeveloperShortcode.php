<?php
declare(strict_types=1);

/**
 * Developer shortcode.
 *
 * Test dezelfde gegevensketen als de productie-shortcodes.
 * Alleen bedoeld voor technische controle tijdens ontwikkeling.
 *
 * @package NevoboCompetitie
 * @version 1.0.0
 */

namespace NevoboCompetitie\Shortcodes;

use NevoboCompetitie\Repository\CompetitionRepository;

defined('ABSPATH') || exit;

final class DeveloperShortcode
{
    public function register(): void
    {
        add_shortcode(
            'flash_nevobo_test',
            [$this, 'render']
        );
    }

    public function render(): string
    {
        global $wp_version;

        $repository = new CompetitionRepository();

        ob_start();

        echo '<div class="nvcmp-developer">';
        echo '<h2>Nevobo Competitie - Developer Test</h2>';

        echo '<table class="widefat striped"><tbody>';

        $this->row(
            'Plugin',
            'Actief'
        );

        $this->row(
            'Pluginversie',
            defined('NVCMP_VERSION')
                ? (string) NVCMP_VERSION
                : 'Onbekend'
        );

        $this->row(
            'WordPress',
            (string) $wp_version
        );

        $this->row(
            'PHP',
            PHP_VERSION
        );

        $this->row(
            'Test uitgevoerd',
            current_time('Y-m-d H:i:s')
        );

        echo '</tbody></table>';

        $start = microtime(true);

        $matches = $repository->findProgramma();

        $elapsed = (int) round(
            (microtime(true) - $start) * 1000
        );

        if (is_wp_error($matches)) {
            $this->message(
                'error',
                'Programma ophalen mislukt',
                $matches->get_error_message()
            );

            echo '</div>';

            return (string) ob_get_clean();
        }

        $this->message(
            'success',
            'Programma succesvol opgehaald.'
        );

        echo '<p>';
        echo '<strong>Verwerkingstijd:</strong> '
            . esc_html((string) $elapsed)
            . ' ms<br>';

        echo '<strong>Aantal wedstrijden:</strong> '
            . esc_html((string) count($matches));

        echo '</p>';

        if ($matches === []) {
            $this->message(
                'warning',
                'Geen wedstrijden gevonden.'
            );

            echo '</div>';

            return (string) ob_get_clean();
        }

        echo '<table class="widefat striped">';

        echo '<thead><tr>';
        echo '<th>Nr.</th>';
        echo '<th>Datum</th>';
        echo '<th>Thuis</th>';
        echo '<th>Uit</th>';
        echo '<th>Locatie</th>';
        echo '</tr></thead>';

        echo '<tbody>';

        foreach ($matches as $match) {
            echo '<tr>';

            echo '<td>'
                . esc_html($match->getMatchNumber())
                . '</td>';

            echo '<td>'
                . esc_html(
                    $match->getDateTime()->format(
                        'd-m-Y H:i'
                    )
                )
                . '</td>';

            echo '<td>'
                . esc_html($match->getHomeTeam())
                . '</td>';

            echo '<td>'
                . esc_html($match->getAwayTeam())
                . '</td>';

            echo '<td>'
                . esc_html($match->getVenue())
                . '</td>';

            echo '</tr>';
        }

        echo '</tbody></table>';
        echo '</div>';

        return (string) ob_get_clean();
    }

    private function row(
        string $label,
        string $value
    ): void {
        echo '<tr>';

        echo '<th style="width:220px;">'
            . esc_html($label)
            . '</th>';

        echo '<td>'
            . esc_html($value)
            . '</td>';

        echo '</tr>';
    }

    private function message(
        string $type,
        string $title,
        string $text = ''
    ): void {
        echo '<div class="notice notice-'
            . esc_attr($type)
            . ' inline">';

        echo '<p><strong>'
            . esc_html($title)
            . '</strong>';

        if ($text !== '') {
            echo '<br>'
                . esc_html($text);
        }

        echo '</p></div>';
    }
}