<?php
/**
 * Renders the iframe embed code for the Converterhub widget.
 *
 * @package ConverterhubCC
 */

if (!defined('ABSPATH')) {
    exit;
}

class CHCC_Render {

    /**
     * Allowed currencies (3-letter ISO codes). 156 world currencies.
     */
    public static function get_currencies() {
        return [
            'USD', 'EUR', 'GBP', 'JPY', 'CHF', 'CAD', 'AUD', 'CNY', 'NZD',
            'ARS', 'MXN', 'CLP', 'COP', 'PEN', 'BRL', 'GTQ', 'CRC', 'BOB',
            'PYG', 'UYU', 'VES', 'DOP', 'CUP', 'HNL', 'NIO', 'PAB',
            'NOK', 'SEK', 'DKK', 'PLN', 'CZK', 'HUF', 'BGN', 'RON', 'HRK',
            'INR', 'KRW', 'SGD', 'HKD', 'THB', 'MYR', 'PHP', 'IDR', 'VND',
            'TWD', 'BDT', 'PKR', 'LKR', 'NPR', 'KHR', 'LAK', 'MMK', 'MNT',
            'BTN', 'BND', 'MOP',
            'RUB', 'ZAR', 'TRY', 'ISK', 'UAH', 'BYN', 'MDL', 'GEL', 'AMD',
            'AZN', 'KZT', 'KGS', 'TJS', 'TMT', 'UZS', 'BAM', 'MKD', 'RSD',
            'ALL',
            'AED', 'SAR', 'QAR', 'KWD', 'BHD', 'OMR', 'JOD', 'ILS', 'LBP',
            'IQD', 'IRR', 'YER', 'SYP', 'AFN',
            'EGP', 'NGN', 'KES', 'GHS', 'MAD', 'TND', 'DZD', 'LYD', 'SDG',
            'ETB', 'UGX', 'TZS', 'ZMW', 'ZWL', 'AOA', 'XAF', 'XOF', 'XPF',
            'BIF', 'BWP', 'CDF', 'CVE', 'DJF', 'ERN', 'GMD', 'GNF', 'KMF',
            'LSL', 'LRD', 'MGA', 'MUR', 'MWK', 'MZN', 'NAD', 'RWF', 'SCR',
            'SLE', 'SOS', 'STN', 'SZL', 'MRU',
            'BBD', 'BMD', 'BSD', 'BZD', 'KYD', 'XCD', 'JMD', 'TTD', 'HTG',
            'ANG', 'AWG', 'SRD', 'GYD',
            'FJD', 'FKP', 'GIP', 'GGP', 'IMP', 'JEP', 'PGK', 'SBD', 'SHP',
            'TOP', 'VUV', 'WST', 'MVR',
        ];
    }

    /**
     * Sanitize and validate widget arguments.
     */
    public static function sanitize_args($args) {
        $defaults = self::get_defaults();
        $args = wp_parse_args($args, $defaults);

        $currencies = self::get_currencies();
        $args['from'] = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $args['from']), 0, 3));
        $args['to']   = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $args['to']), 0, 3));
        if (!in_array($args['from'], $currencies, true)) {
            $args['from'] = $defaults['from'];
        }
        if (!in_array($args['to'], $currencies, true)) {
            $args['to'] = $defaults['to'];
        }
        if ($args['from'] === $args['to']) {
            $args['to'] = ($args['from'] === 'USD') ? 'EUR' : 'USD';
        }

        $amount = (float) $args['amount'];
        if ($amount <= 0 || $amount > 999999999) {
            $amount = 1;
        }
        $args['amount'] = $amount;

        $valid_themes = ['light', 'dark', 'soft', 'glass'];
        if (!in_array($args['theme'], $valid_themes, true)) {
            $args['theme'] = 'light';
        }

        $accent = preg_replace('/[^0-9A-Fa-f]/', '', $args['accent']);
        $args['accent'] = (strlen($accent) === 6) ? strtoupper($accent) : '046BD2';

        $args['width']  = max(240, min(1200, (int) $args['width']));
        $args['height'] = max(180, min(800,  (int) $args['height']));

        // Credit attribution: only "show" if user has explicitly opted in (boolean true / "1" / "show").
        // Default is "hide" to comply with WordPress.org plugin guidelines.
        $show_credit = false;
        if (isset($args['show_credit'])) {
            $val = $args['show_credit'];
            $show_credit = ($val === true || $val === 'true' || $val === '1' || $val === 1 || $val === 'show' || $val === 'yes');
        }
        $args['show_credit'] = $show_credit;

        return $args;
    }

    /**
     * Get default settings, merged with stored options.
     * Maps the admin's "default_*" keys to the render's plain keys.
     * show_credit defaults to false (no external link without explicit user consent).
     */
    public static function get_defaults() {
        $stored = get_option('chcc_settings', []);
        return [
            'from'        => $stored['default_from']   ?? 'USD',
            'to'          => $stored['default_to']     ?? 'EUR',
            'amount'      => $stored['default_amount'] ?? 1,
            'theme'       => $stored['default_theme']  ?? 'light',
            'accent'      => $stored['default_accent'] ?? '046BD2',
            'width'       => $stored['default_width']  ?? 320,
            'height'      => $stored['default_height'] ?? 220,
            'show_credit' => !empty($stored['show_credit']),
        ];
    }

    /**
     * Build the iframe src URL with sanitized parameters.
     */
    public static function build_iframe_url($args) {
        $args = self::sanitize_args($args);
        $params = [
            'from'   => $args['from'],
            'to'     => $args['to'],
            'amount' => $args['amount'],
            'theme'  => $args['theme'],
            'accent' => $args['accent'],
        ];
        // If user did NOT opt in to attribution, send credit=hide so the iframe doesn't show "Powered by" link.
        if (empty($args['show_credit'])) {
            $params['credit'] = 'hide';
        }
        return add_query_arg($params, CHCC_EMBED_BASE);
    }

    /**
     * Render the iframe HTML.
     */
    public static function render($args) {
        $args = self::sanitize_args($args);
        $url = self::build_iframe_url($args);
        $title = sprintf(
            /* translators: %1$s = from currency, %2$s = to currency */
            __('%1$s to %2$s Currency Converter', 'converterhub-currency-converter'),
            $args['from'],
            $args['to']
        );
        return sprintf(
            '<div class="chcc-wrap" style="max-width:%dpx;"><iframe src="%s" width="%d" height="%d" frameborder="0" scrolling="no" title="%s" style="display:block;border:0;max-width:100%%;"></iframe></div>',
            (int) $args['width'],
            esc_url($url),
            (int) $args['width'],
            (int) $args['height'],
            esc_attr($title)
        );
    }
}
