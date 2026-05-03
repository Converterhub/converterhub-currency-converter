<?php
/**
 * Admin settings page for plugin defaults.
 *
 * @package ConverterhubCC
 */

if (!defined('ABSPATH')) {
    exit;
}

class CHCC_Admin {

    public function __construct() {
        add_action('admin_menu', [$this, 'register_menu']);
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_filter('plugin_action_links_' . plugin_basename(CHCC_PLUGIN_DIR . 'converterhub-currency-converter.php'), [$this, 'plugin_action_links']);
    }

    public function plugin_action_links($links) {
        $settings = '<a href="' . admin_url('options-general.php?page=chcc-settings') . '">' . esc_html__('Settings', 'converterhub-currency-converter') . '</a>';
        array_unshift($links, $settings);
        return $links;
    }

    public function register_menu() {
        add_options_page(
            __('Currency Converter', 'converterhub-currency-converter'),
            __('Currency Converter', 'converterhub-currency-converter'),
            'manage_options',
            'chcc-settings',
            [$this, 'render_page']
        );
    }

    public function register_settings() {
        register_setting('chcc_settings_group', 'chcc_settings', [
            'sanitize_callback' => [$this, 'sanitize_settings'],
        ]);
    }

    public function enqueue_admin_assets($hook) {
        if ($hook !== 'settings_page_chcc-settings') {
            return;
        }
        $css_path = CHCC_PLUGIN_DIR . 'assets/admin.css';
        if (file_exists($css_path)) {
            wp_enqueue_style(
                'chcc-admin',
                CHCC_PLUGIN_URL . 'assets/admin.css',
                [],
                filemtime($css_path)
            );
        }
        $js_path = CHCC_PLUGIN_DIR . 'assets/admin.js';
        if (file_exists($js_path)) {
            wp_enqueue_script(
                'chcc-admin',
                CHCC_PLUGIN_URL . 'assets/admin.js',
                [],
                filemtime($js_path),
                true
            );
            wp_localize_script('chcc-admin', 'chccAdmin', [
                'embedBase' => CHCC_EMBED_BASE,
            ]);
        }
    }

    public function sanitize_settings($input) {
        $output = [];
        $output['default_from']   = isset($input['default_from'])   ? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $input['default_from']), 0, 3)) : 'USD';
        $output['default_to']     = isset($input['default_to'])     ? strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $input['default_to']), 0, 3)) : 'EUR';
        $output['default_amount'] = isset($input['default_amount']) ? floatval($input['default_amount']) : 1;

        $valid_themes = ['light', 'dark', 'soft', 'glass'];
        $output['default_theme'] = (isset($input['default_theme']) && in_array($input['default_theme'], $valid_themes, true))
            ? $input['default_theme']
            : 'light';

        $output['default_accent'] = isset($input['default_accent']) ? strtoupper(preg_replace('/[^0-9A-Fa-f]/', '', $input['default_accent'])) : '046BD2';
        if (strlen($output['default_accent']) !== 6) {
            $output['default_accent'] = '046BD2';
        }
        $output['default_width']  = isset($input['default_width'])  ? max(240, min(1200, (int) $input['default_width']))  : 320;
        $output['default_height'] = isset($input['default_height']) ? max(180, min(800,  (int) $input['default_height'])) : 220;
        $output['show_credit']    = !empty($input['show_credit']);
        return $output;
    }

    public function render_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $settings = wp_parse_args(get_option('chcc_settings', []), [
            'default_from'   => 'USD',
            'default_to'     => 'EUR',
            'default_amount' => 1,
            'default_theme'  => 'light',
            'default_accent' => '046BD2',
            'default_width'  => 320,
            'default_height' => 220,
            'show_credit'    => false,
        ]);
        $currencies = CHCC_Render::get_currencies();
        $color_presets = [
            ['name' => 'Blue',   'hex' => '046BD2'],
            ['name' => 'Red',    'hex' => 'DC2626'],
            ['name' => 'Green',  'hex' => '16A34A'],
            ['name' => 'Orange', 'hex' => 'F59E0B'],
            ['name' => 'Purple', 'hex' => '8B5CF6'],
            ['name' => 'Pink',   'hex' => 'EC4899'],
            ['name' => 'Sky',    'hex' => '0EA5E9'],
            ['name' => 'Teal',   'hex' => '14B8A6'],
            ['name' => 'Dark',   'hex' => '0F172A'],
        ];
        ?>
        <div class="wrap chcc-admin-wrap">
            <h1><?php esc_html_e('Converterhub Currency Converter', 'converterhub-currency-converter'); ?></h1>
            <p class="chcc-lead"><?php esc_html_e('Configure default settings used by the shortcode, Gutenberg block, and sidebar widget.', 'converterhub-currency-converter'); ?></p>

            <div class="chcc-admin-grid">

                <!-- LEFT: Form -->
                <form method="post" action="options.php" class="chcc-admin-form">
                    <?php settings_fields('chcc_settings_group'); ?>

                    <div class="chcc-card">
                        <h2 class="chcc-card-title"><?php esc_html_e('Currencies', 'converterhub-currency-converter'); ?></h2>

                        <div class="chcc-row">
                            <label for="chcc_default_from"><?php esc_html_e('From currency', 'converterhub-currency-converter'); ?></label>
                            <select name="chcc_settings[default_from]" id="chcc_default_from" class="chcc-input">
                                <?php foreach ($currencies as $c): ?>
                                    <option value="<?php echo esc_attr($c); ?>" <?php selected($settings['default_from'], $c); ?>><?php echo esc_html($c); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="chcc-row">
                            <label for="chcc_default_to"><?php esc_html_e('To currency', 'converterhub-currency-converter'); ?></label>
                            <select name="chcc_settings[default_to]" id="chcc_default_to" class="chcc-input">
                                <?php foreach ($currencies as $c): ?>
                                    <option value="<?php echo esc_attr($c); ?>" <?php selected($settings['default_to'], $c); ?>><?php echo esc_html($c); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="chcc-row">
                            <label for="chcc_default_amount"><?php esc_html_e('Default amount', 'converterhub-currency-converter'); ?></label>
                            <input type="number" step="any" min="0" name="chcc_settings[default_amount]" id="chcc_default_amount" value="<?php echo esc_attr($settings['default_amount']); ?>" class="chcc-input">
                            <p class="chcc-help" id="chcc_amount_help">
                                <?php
                                /* translators: %s = currency code */
                                printf(
                                    esc_html__('Initial amount in %s that visitors will see.', 'converterhub-currency-converter'),
                                    '<span id="chcc_from_label">' . esc_html($settings['default_from']) . '</span>'
                                );
                                ?>
                            </p>
                        </div>
                    </div>

                    <div class="chcc-card">
                        <h2 class="chcc-card-title"><?php esc_html_e('Size', 'converterhub-currency-converter'); ?></h2>

                        <div class="chcc-row chcc-row-grid">
                            <div>
                                <label for="chcc_default_width"><?php esc_html_e('Width (px)', 'converterhub-currency-converter'); ?></label>
                                <input type="number" min="240" max="1200" step="10" name="chcc_settings[default_width]" id="chcc_default_width" value="<?php echo esc_attr($settings['default_width']); ?>" class="chcc-input">
                            </div>
                            <div>
                                <label for="chcc_default_height"><?php esc_html_e('Height (px)', 'converterhub-currency-converter'); ?></label>
                                <input type="number" min="180" max="800" step="10" name="chcc_settings[default_height]" id="chcc_default_height" value="<?php echo esc_attr($settings['default_height']); ?>" class="chcc-input">
                            </div>
                        </div>
                    </div>

                    <div class="chcc-card">
                        <h2 class="chcc-card-title"><?php esc_html_e('Appearance', 'converterhub-currency-converter'); ?></h2>

                        <div class="chcc-row">
                            <label><?php esc_html_e('Theme', 'converterhub-currency-converter'); ?></label>
                            <div class="chcc-theme-grid">
                                <?php
                                $themes = [
                                    'light' => __('Light', 'converterhub-currency-converter'),
                                    'dark'  => __('Dark',  'converterhub-currency-converter'),
                                    'soft'  => __('Soft',  'converterhub-currency-converter'),
                                    'glass' => __('Glass', 'converterhub-currency-converter'),
                                ];
                                foreach ($themes as $val => $label):
                                    $checked = $settings['default_theme'] === $val;
                                ?>
                                <label class="chcc-theme-option<?php echo $checked ? ' chcc-theme-active' : ''; ?>">
                                    <input type="radio" name="chcc_settings[default_theme]" value="<?php echo esc_attr($val); ?>" <?php checked($settings['default_theme'], $val); ?>>
                                    <span><?php echo esc_html($label); ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="chcc-row">
                            <label for="chcc_default_accent"><?php esc_html_e('Accent color', 'converterhub-currency-converter'); ?></label>
                            <div class="chcc-color-row">
                                <input type="color" id="chcc_color_picker" value="#<?php echo esc_attr($settings['default_accent']); ?>" class="chcc-color-picker">
                                <input type="text" name="chcc_settings[default_accent]" id="chcc_default_accent" value="<?php echo esc_attr($settings['default_accent']); ?>" maxlength="6" class="chcc-input chcc-hex">
                            </div>
                            <div class="chcc-swatches">
                                <span class="chcc-swatches-label"><?php esc_html_e('Quick palette:', 'converterhub-currency-converter'); ?></span>
                                <?php foreach ($color_presets as $preset):
                                    $is_active = strtoupper($settings['default_accent']) === strtoupper($preset['hex']);
                                ?>
                                <button type="button" class="chcc-swatch<?php echo $is_active ? ' chcc-swatch-active' : ''; ?>"
                                        data-color="<?php echo esc_attr($preset['hex']); ?>"
                                        style="background:#<?php echo esc_attr($preset['hex']); ?>;"
                                        title="<?php echo esc_attr($preset['name']); ?>"
                                        aria-label="<?php echo esc_attr($preset['name']); ?>"></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="chcc-card">
                        <h2 class="chcc-card-title"><?php esc_html_e('Attribution', 'converterhub-currency-converter'); ?></h2>
                        <div class="chcc-row">
                            <label class="chcc-toggle-label" for="chcc_show_credit">
                                <input type="checkbox" name="chcc_settings[show_credit]" id="chcc_show_credit" value="1" <?php checked(!empty($settings['show_credit'])); ?>>
                                <span><?php esc_html_e('Show "Powered by Converterhub" link below the converter', 'converterhub-currency-converter'); ?></span>
                            </label>
                            <p class="chcc-help"><?php esc_html_e('Off by default. When enabled, a small attribution link is shown below the converter widget. This helps support the free service.', 'converterhub-currency-converter'); ?></p>
                        </div>
                    </div>

                    <p class="submit">
                        <button type="submit" class="button button-primary"><?php esc_html_e('Save Changes', 'converterhub-currency-converter'); ?></button>
                    </p>
                </form>

                <!-- RIGHT: Live Preview (sticky) -->
                <aside class="chcc-admin-preview">
                    <div class="chcc-preview-card">
                        <h2 class="chcc-card-title"><?php esc_html_e('Live preview', 'converterhub-currency-converter'); ?></h2>
                        <p class="chcc-help"><?php esc_html_e('Updates after you click "Save Changes".', 'converterhub-currency-converter'); ?></p>
                        <div class="chcc-preview-frame" id="chcc_preview_frame">
                            <?php echo CHCC_Render::render([
                                'from'        => $settings['default_from'],
                                'to'          => $settings['default_to'],
                                'amount'      => $settings['default_amount'],
                                'theme'       => $settings['default_theme'],
                                'accent'      => $settings['default_accent'],
                                'width'       => $settings['default_width'],
                                'height'      => $settings['default_height'],
                                'show_credit' => !empty($settings['show_credit']),
                            ]); ?>
                        </div>
                    </div>

                    <div class="chcc-help-card">
                        <h3><?php esc_html_e('How to use', 'converterhub-currency-converter'); ?></h3>
                        <p><strong><?php esc_html_e('Block:', 'converterhub-currency-converter'); ?></strong> <?php esc_html_e('Add a new block in any post/page editor and search for "Currency Converter".', 'converterhub-currency-converter'); ?></p>
                        <p><strong><?php esc_html_e('Shortcode:', 'converterhub-currency-converter'); ?></strong></p>
                        <code class="chcc-code">[converterhub_widget from="USD" to="EUR" amount="100"]</code>
                        <p><strong><?php esc_html_e('Widget:', 'converterhub-currency-converter'); ?></strong> <?php esc_html_e('Appearance → Widgets → "Currency Converter (Converterhub)".', 'converterhub-currency-converter'); ?></p>
                    </div>
                </aside>
            </div>
        </div>
        <?php
    }
}
