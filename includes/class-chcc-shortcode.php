<?php
/**
 * Shortcode handler for [converterhub_widget].
 *
 * @package ConverterhubCC
 */

if (!defined('ABSPATH')) {
    exit;
}

class CHCC_Shortcode {

    public function __construct() {
        add_shortcode('converterhub_widget', [$this, 'render']);
        // Backward-compatible / shorter alias
        add_shortcode('converterhub', [$this, 'render']);
    }

    /**
     * Shortcode usage:
     * [converterhub_widget from="USD" to="EUR" amount="1" theme="light" accent="046BD2" width="320" height="220"]
     */
    public function render($atts) {
        $defaults = CHCC_Render::get_defaults();
        $atts = shortcode_atts([
            'from'        => $defaults['from'],
            'to'          => $defaults['to'],
            'amount'      => $defaults['amount'],
            'theme'       => $defaults['theme'],
            'accent'      => $defaults['accent'],
            'width'       => $defaults['width'],
            'height'      => $defaults['height'],
            'show_credit' => $defaults['show_credit'] ? 'yes' : 'no',
        ], $atts, 'converterhub_widget');

        return CHCC_Render::render($atts);
    }
}
