<?php
/**
 * Instellingen van Nevobo Competitie.
 *
 * @package NevoboCompetitie
 * @version 1.0.0
 */

declare(strict_types=1);

namespace NevoboCompetitie\Admin;

defined('ABSPATH') || exit;

/**
 * Registreert, valideert en toont de plugininstellingen.
 */
final class Settings
{
    /**
     * Naam van de optie in de WordPress-database.
     */
    public const OPTION_NAME = 'nvcmp_settings';

    /**
     * Naam van de Settings API-groep.
     */
    public const OPTION_GROUP = 'nvcmp_settings_group';

    /**
     * Slug van de instellingenpagina.
     */
    public const PAGE_SLUG = 'nevobo-competitie-settings';

    /**
     * Registreert de WordPress-hooks.
     */
    public function register(): void
    {
        add_action(
            'admin_init',
            [$this, 'register_settings']
        );
    }

    /**
     * Geeft de standaardinstellingen terug.
     *
     * @return array<string,mixed>
     */
    public static function get_defaults(): array
    {
        return [
            'association_code' => '',
            'association_name' => '',
            'default_region'   => 'regio-noord',
            'default_team'     => '',
            'cache_duration'   => 60,
            'debug_mode'       => 0,
        ];
    }

    /**
     * Geeft de opgeslagen instellingen terug.
     *
     * Met $fresh wordt de WordPress-optiecache eerst geleegd,
     * zodat een statusweergave altijd de actuele opgeslagen
     * waarden gebruikt.
     */
    public function get_settings(bool $fresh = false): array
    {
        if ($fresh) {
            wp_cache_delete(
                self::OPTION_NAME,
                'options'
            );
        }

        $settings = get_option(
            self::OPTION_NAME,
            self::get_defaults()
        );

        if (!is_array($settings)) {
            return self::get_defaults();
        }

        return wp_parse_args(
            $settings,
            self::get_defaults()
        );
    }

    /**
     * Registreert de instelling, sectie en velden.
     */
    public function register_settings(): void
    {
        register_setting(
            self::OPTION_GROUP,
            self::OPTION_NAME,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this, 'sanitize_settings'],
                'default'           => self::get_defaults(),
                'show_in_rest'      => false,
            ]
        );

        add_settings_section(
            'nvcmp_general_settings',
            __('Algemene instellingen', 'nevobo-competitie'),
            [$this, 'render_section_description'],
            self::PAGE_SLUG
        );

        add_settings_field(
            'nvcmp_association_code',
            __('Verenigingscode', 'nevobo-competitie'),
            [$this, 'render_association_code_field'],
            self::PAGE_SLUG,
            'nvcmp_general_settings'
        );

        add_settings_field(
            'nvcmp_association_name',
            __('Verenigingsnaam', 'nevobo-competitie'),
            [$this, 'render_association_name_field'],
            self::PAGE_SLUG,
            'nvcmp_general_settings'
        );

        add_settings_field(
            'nvcmp_default_region',
            __('Standaardregio', 'nevobo-competitie'),
            [$this, 'render_default_region_field'],
            self::PAGE_SLUG,
            'nvcmp_general_settings'
        );

        add_settings_field(
            'nvcmp_cache_duration',
            __('Cacheduur', 'nevobo-competitie'),
            [$this, 'render_cache_duration_field'],
            self::PAGE_SLUG,
            'nvcmp_general_settings'
        );

        add_settings_field(
            'nvcmp_default_team',
            __('Standaardteam', 'nevobo-competitie'),
            [$this, 'render_default_team_field'],
            self::PAGE_SLUG,
            'nvcmp_general_settings'
        );

        add_settings_field(
            'nvcmp_debug_mode',
            __('Debugmodus', 'nevobo-competitie'),
            [$this, 'render_debug_mode_field'],
            self::PAGE_SLUG,
            'nvcmp_general_settings'
        );
    }

    /**
     * Valideert en reinigt alle instellingen.
     */
    public function sanitize_settings($input): array
    {
        $current = $this->get_settings();

        if (!is_array($input)) {
            add_settings_error(
                self::OPTION_NAME,
                'nvcmp_invalid_settings',
                __(
                    'De instellingen konden niet worden verwerkt.',
                    'nevobo-competitie'
                ),
                'error'
            );

            return $current;
        }

        $sanitized = self::get_defaults();

        $rawCode = isset($input['association_code'])
            ? wp_unslash((string) $input['association_code'])
            : '';

        $associationCode = strtoupper(
            sanitize_text_field($rawCode)
        );

        $associationCode = preg_replace(
            '/[^A-Z0-9_-]/',
            '',
            $associationCode
        );

        if (!is_string($associationCode)) {
            $associationCode = '';
        }

        $associationCode = substr(
            $associationCode,
            0,
            32
        );

        if (
            trim($rawCode) !== ''
            &&
            strtoupper(trim($rawCode)) !== $associationCode
        ) {
            add_settings_error(
                self::OPTION_NAME,
                'nvcmp_association_code_sanitized',
                __(
                    'De verenigingscode is aangepast. Alleen letters, cijfers, een koppelteken en een liggend streepje zijn toegestaan.',
                    'nevobo-competitie'
                ),
                'warning'
            );
        }

        $sanitized['association_code'] = $associationCode;

        $associationName = isset($input['association_name'])
            ? sanitize_text_field(
                wp_unslash(
                    (string) $input['association_name']
                )
            )
            : '';

        $sanitized['association_name'] = substr(
            $associationName,
            0,
            120
        );

        $allowedRegions = $this->get_regions();

        $defaultRegion = isset($input['default_region'])
            ? sanitize_key(
                wp_unslash(
                    (string) $input['default_region']
                )
            )
            : '';

        if (!array_key_exists($defaultRegion, $allowedRegions)) {
            $defaultRegion = isset($current['default_region'])
                ? (string) $current['default_region']
                : self::get_defaults()['default_region'];

            add_settings_error(
                self::OPTION_NAME,
                'nvcmp_invalid_region',
                __(
                    'De gekozen regio is ongeldig. De vorige waarde is behouden.',
                    'nevobo-competitie'
                ),
                'error'
            );
        }

        $sanitized['default_region'] = $defaultRegion;

        $allowedDurations = $this->get_cache_durations();

        $cacheDuration = isset($input['cache_duration'])
            ? absint($input['cache_duration'])
            : self::get_defaults()['cache_duration'];

        if (!array_key_exists($cacheDuration, $allowedDurations)) {
            $cacheDuration = self::get_defaults()['cache_duration'];

            add_settings_error(
                self::OPTION_NAME,
                'nvcmp_invalid_cache_duration',
                __(
                    'De gekozen cacheduur is ongeldig. De standaardwaarde is toegepast.',
                    'nevobo-competitie'
                ),
                'error'
            );
        }

        $sanitized['cache_duration'] = $cacheDuration;

        $defaultTeam = isset($input['default_team'])
            ? sanitize_text_field(
                wp_unslash(
                    (string) $input['default_team']
                )
            )
            : '';

        $sanitized['default_team'] = substr(
            $defaultTeam,
            0,
            120
        );

        $sanitized['debug_mode'] = !empty(
            $input['debug_mode']
        )
            ? 1
            : 0;

        add_settings_error(
            self::OPTION_NAME,
            'nvcmp_settings_saved',
            __(
                'De instellingen zijn opgeslagen.',
                'nevobo-competitie'
            ),
            'updated'
        );

        return $sanitized;
    }

    /**
     * Toont de introductie van de instellingensectie.
     */
    public function render_section_description(): void
    {
        ?>
        <p>
            <?php
            esc_html_e(
                'Vul hier de basisgegevens in die de plugin gebruikt voor de Nevobo competitiegegevens.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Toont het veld voor de verenigingscode.
     */
    public function render_association_code_field(): void
    {
        $settings = $this->get_settings();
        ?>
        <input
            id="nvcmp-association-code"
            name="<?php echo esc_attr(self::OPTION_NAME); ?>[association_code]"
            type="text"
            class="regular-text"
            maxlength="32"
            autocomplete="off"
            value="<?php echo esc_attr($settings['association_code']); ?>"
            placeholder="CKL5F5F"
        />

        <p class="description">
            <?php
            esc_html_e(
                'De officiële verenigingscode zoals deze door Nevobo wordt gebruikt.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Toont het veld voor de verenigingsnaam.
     */
    public function render_association_name_field(): void
    {
        $settings = $this->get_settings();
        ?>
        <input
            id="nvcmp-association-name"
            name="<?php echo esc_attr(self::OPTION_NAME); ?>[association_name]"
            type="text"
            class="regular-text"
            maxlength="120"
            value="<?php echo esc_attr($settings['association_name']); ?>"
            placeholder="<?php esc_attr_e('Flash/Veendam', 'nevobo-competitie'); ?>"
        />

        <p class="description">
            <?php
            esc_html_e(
                'De openbare naam van de volleybalvereniging.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Toont de keuzelijst voor de regio.
     */
    public function render_default_region_field(): void
    {
        $settings = $this->get_settings();
        $regions = $this->get_regions();
        ?>
        <select
            id="nvcmp-default-region"
            name="<?php echo esc_attr(self::OPTION_NAME); ?>[default_region]"
        >
            <?php foreach ($regions as $value => $label) : ?>
                <option
                    value="<?php echo esc_attr($value); ?>"
                    <?php selected($settings['default_region'], $value); ?>
                >
                    <?php echo esc_html($label); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p class="description">
            <?php
            esc_html_e(
                'De standaardregio die bij de competitiegegevens wordt gebruikt.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Toont de keuzelijst voor de cacheduur.
     */
    public function render_cache_duration_field(): void
    {
        $settings = $this->get_settings();
        $durations = $this->get_cache_durations();
        ?>
        <select
            id="nvcmp-cache-duration"
            name="<?php echo esc_attr(self::OPTION_NAME); ?>[cache_duration]"
        >
            <?php foreach ($durations as $value => $label) : ?>
                <option
                    value="<?php echo esc_attr((string) $value); ?>"
                    <?php selected((int) $settings['cache_duration'], $value); ?>
                >
                    <?php echo esc_html($label); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <p class="description">
            <?php
            esc_html_e(
                'Bepaalt hoe lang opgehaalde competitiegegevens worden bewaard voordat de Nevobo API opnieuw wordt geraadpleegd.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Toont het veld voor het standaardteam.
     */
    public function render_default_team_field(): void
    {
        $settings = $this->get_settings();
        ?>
        <input
            id="nvcmp-default-team"
            name="<?php echo esc_attr(self::OPTION_NAME); ?>[default_team]"
            type="text"
            class="regular-text"
            maxlength="120"
            value="<?php echo esc_attr($settings['default_team']); ?>"
            placeholder="Flash HS 1"
        />

        <p class="description">
            <?php
            esc_html_e(
                'Standaardteam voor programma, uitslagen en standen.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Toont de checkbox voor debugmodus.
     */
    public function render_debug_mode_field(): void
    {
        $settings = $this->get_settings();
        ?>
        <label for="nvcmp-debug-mode">
            <input
                id="nvcmp-debug-mode"
                name="<?php echo esc_attr(self::OPTION_NAME); ?>[debug_mode]"
                type="checkbox"
                value="1"
                <?php checked(1, (int) $settings['debug_mode']); ?>
            />

            <?php
            esc_html_e(
                'Uitgebreide technische diagnosegegevens inschakelen.',
                'nevobo-competitie'
            );
            ?>
        </label>

        <p class="description">
            <?php
            esc_html_e(
                'Laat deze optie normaal uitgeschakeld. Gebruik debugmodus alleen tijdens onderzoek naar problemen.',
                'nevobo-competitie'
            );
            ?>
        </p>
        <?php
    }

    /**
     * Geeft de toegestane regio's terug.
     *
     * @return array<string,string>
     */
    private function get_regions(): array
    {
        return [
            'regio-noord'          => __('Regio Noord', 'nevobo-competitie'),
            'regio-oost'           => __('Regio Oost', 'nevobo-competitie'),
            'regio-zuid'           => __('Regio Zuid', 'nevobo-competitie'),
            'regio-west'           => __('Regio West', 'nevobo-competitie'),
            'nationale-competitie' => __('Nationale competitie', 'nevobo-competitie'),
            'kampioenschappen'     => __('Kampioenschappen', 'nevobo-competitie'),
        ];
    }

    /**
     * Geeft de toegestane cacheduren terug.
     *
     * @return array<int,string>
     */
    private function get_cache_durations(): array
    {
        return [
            15   => __('15 minuten', 'nevobo-competitie'),
            30   => __('30 minuten', 'nevobo-competitie'),
            60   => __('1 uur', 'nevobo-competitie'),
            120  => __('2 uur', 'nevobo-competitie'),
            180  => __('3 uur', 'nevobo-competitie'),
            360  => __('6 uur', 'nevobo-competitie'),
            720  => __('12 uur', 'nevobo-competitie'),
            1440 => __('24 uur', 'nevobo-competitie'),
        ];
    }
}