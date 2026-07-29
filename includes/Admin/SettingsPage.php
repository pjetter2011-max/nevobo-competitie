<?php
/**
 * Instellingenpagina Nevobo Competitie.
 *
 * @package NevoboCompetitie
 */

declare(strict_types=1);

namespace NevoboCompetitie\Admin;

defined('ABSPATH') || exit;

final class SettingsPage
{
    private Settings $settings;

    public function __construct(Settings $settings)
    {
        $this->settings = $settings;
    }

    public function register(): void
    {
        add_action('admin_menu', [$this, 'registerMenu']);
    }

    public function registerMenu(): void
    {
        add_menu_page(
            __('Nevobo Competitie', 'nevobo-competitie'),
            __('Nevobo Competitie', 'nevobo-competitie'),
            'manage_options',
            Settings::PAGE_SLUG,
            [$this, 'render'],
            'dashicons-awards',
            58
        );
    }

    public function render(): void
    {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('Je hebt onvoldoende rechten.', 'nevobo-competitie'));
        }

        settings_errors(Settings::OPTION_NAME);
?>
<div class="wrap">

    <h1><?php esc_html_e('Nevobo Competitie', 'nevobo-competitie'); ?></h1>

    <p>
        <?php esc_html_e(
            'Configureer hier de basisinstellingen voor de Nevobo Competitie-plugin.',
            'nevobo-competitie'
        ); ?>
    </p>

    <div style="background:#fff;border:1px solid #ccd0d4;padding:18px;margin:20px 0;border-radius:4px;">
        <h2 style="margin-top:0;"><?php esc_html_e('Pluginstatus', 'nevobo-competitie'); ?></h2>

        <?php $settings = $this->settings->get_settings(true); ?>

        <table class="widefat striped">
            <tbody>
                <tr>
                    <td><strong>Plugin</strong></td>
                    <td>Actief</td>
                </tr>
                <tr>
                    <td><strong>Verenigingscode</strong></td>
                    <td><?php echo esc_html($settings['association_code']); ?></td>
                </tr>
                <tr>
                    <td><strong>Vereniging</strong></td>
                    <td><?php echo esc_html($settings['association_name']); ?></td>
                </tr>
                <tr>
                    <td><strong>Cacheduur</strong></td>
                    <td><?php echo esc_html((string)$settings['cache_duration']); ?> minuten</td>
                </tr>
            </tbody>
        </table>
    </div>

    <form method="post" action="options.php">

        <?php
        settings_fields(Settings::OPTION_GROUP);
        do_settings_sections(Settings::PAGE_SLUG);
        submit_button(__('Instellingen opslaan', 'nevobo-competitie'));
        ?>

    </form>

</div>
<?php
    }
}