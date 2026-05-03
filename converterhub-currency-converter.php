<?php
/**
 * Plugin Name:       Converterhub Currency Converter
 * Plugin URI:        https://converterhub.com/en/embed/
 * Description:       Add a free, real-time currency converter widget to your WordPress site. Supports 150+ currencies. No signup, no API keys.
 * Version:           1.0.0
 * Requires at least: 5.5
 * Requires PHP:      7.2
 * Author:            Converterhub
 * Author URI:        https://converterhub.com
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       converterhub-currency-converter
 * Domain Path:       /languages
 *
 * @package ConverterhubCC
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CHCC_VERSION', '1.0.0');
define('CHCC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CHCC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CHCC_EMBED_BASE', 'https://converterhub.com/embed/converter/');

require_once CHCC_PLUGIN_DIR . 'includes/class-chcc-render.php';
require_once CHCC_PLUGIN_DIR . 'includes/class-chcc-shortcode.php';
require_once CHCC_PLUGIN_DIR . 'includes/class-chcc-block.php';
require_once CHCC_PLUGIN_DIR . 'includes/class-chcc-widget.php';
require_once CHCC_PLUGIN_DIR . 'includes/class-chcc-admin.php';

/**
 * Initialize plugin components.
 */
function chcc_init() {
    load_plugin_textdomain('converterhub-currency-converter', false, dirname(plugin_basename(__FILE__)) . '/languages');

    // Shortcode: [converterhub_widget from="USD" to="EUR"]
    new CHCC_Shortcode();

    // Gutenberg block: converterhub/converter
    new CHCC_Block();

    // Sidebar widget
    add_action('widgets_init', function() {
        register_widget('CHCC_Widget');
    });

    // Admin settings page
    if (is_admin()) {
        new CHCC_Admin();
    }
}
add_action('plugins_loaded', 'chcc_init');

/**
 * Plugin activation: set default options.
 */
register_activation_hook(__FILE__, function() {
    $defaults = [
        'default_from'   => 'USD',
        'default_to'     => 'EUR',
        'default_amount' => 1,
        'default_theme'  => 'light',
        'default_accent' => '046BD2',
        'default_width'  => 320,
        'default_height' => 220,
    ];
    if (!get_option('chcc_settings')) {
        update_option('chcc_settings', $defaults);
    }
});

/**
 * Plugin deactivation: clean up transients.
 */
register_deactivation_hook(__FILE__, function() {
    // Nothing to clean up — settings stay in case user reactivates.
});
