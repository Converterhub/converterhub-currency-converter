<?php
/**
 * Gutenberg block: converterhub/converter
 * Server-rendered (dynamic) block — no build step required.
 *
 * @package ConverterhubCC
 */

if (!defined('ABSPATH')) {
    exit;
}

class CHCC_Block {

    public function __construct() {
        add_action('init', [$this, 'register_block']);
        add_action('enqueue_block_editor_assets', [$this, 'enqueue_editor_assets']);
    }

    public function register_block() {
        if (!function_exists('register_block_type')) {
            return;
        }

        $defaults = CHCC_Render::get_defaults();

        register_block_type('converterhub/converter', [
            'api_version' => 2,
            'editor_script' => 'chcc-block-editor',
            'render_callback' => [$this, 'render'],
            'attributes' => [
                'from'        => ['type' => 'string',  'default' => $defaults['from']],
                'to'          => ['type' => 'string',  'default' => $defaults['to']],
                'amount'      => ['type' => 'number',  'default' => (float) $defaults['amount']],
                'theme'       => ['type' => 'string',  'default' => $defaults['theme']],
                'accent'      => ['type' => 'string',  'default' => $defaults['accent']],
                'width'       => ['type' => 'number',  'default' => (int) $defaults['width']],
                'height'      => ['type' => 'number',  'default' => (int) $defaults['height']],
                'show_credit' => ['type' => 'boolean', 'default' => (bool) ($defaults['show_credit'] ?? false)],
            ],
        ]);
    }

    /**
     * Server-side render for the block (front-end output).
     */
    public function render($attributes) {
        return CHCC_Render::render($attributes);
    }

    /**
     * Enqueue the block editor JavaScript.
     */
    public function enqueue_editor_assets() {
        // Use filemtime as version for the editor JS so cache busts whenever the file changes.
        $editor_js_path = CHCC_PLUGIN_DIR . 'blocks/converter/editor.js';
        $version = file_exists($editor_js_path) ? filemtime($editor_js_path) : CHCC_VERSION;

        wp_enqueue_script(
            'chcc-block-editor',
            CHCC_PLUGIN_URL . 'blocks/converter/editor.js',
            ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render'],
            $version,
            true
        );
        wp_set_script_translations('chcc-block-editor', 'converterhub-currency-converter');

        // Pass currency list to the editor.
        wp_localize_script('chcc-block-editor', 'chccData', [
            'currencies' => CHCC_Render::get_currencies(),
            'iconUrl'    => CHCC_PLUGIN_URL . 'assets/icon.svg',
        ]);
    }
}
