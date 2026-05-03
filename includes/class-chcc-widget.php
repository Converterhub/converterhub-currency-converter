<?php
/**
 * Sidebar widget: Currency Converter
 *
 * @package ConverterhubCC
 */

if (!defined('ABSPATH')) {
    exit;
}

class CHCC_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'chcc_widget',
            __('Currency Converter (Converterhub)', 'converterhub-currency-converter'),
            [
                'description' => __('Free real-time currency converter widget. Embed in any sidebar.', 'converterhub-currency-converter'),
                'classname'   => 'chcc-widget',
            ]
        );
    }

    /**
     * Front-end output.
     */
    public function widget($args, $instance) {
        echo $args['before_widget'];

        if (!empty($instance['title'])) {
            echo $args['before_title'] . esc_html($instance['title']) . $args['after_title'];
        }

        echo CHCC_Render::render($instance);

        echo $args['after_widget'];
    }

    /**
     * Admin form.
     */
    public function form($instance) {
        $defaults = CHCC_Render::get_defaults();
        $instance = wp_parse_args((array) $instance, array_merge(['title' => ''], $defaults));
        $currencies = CHCC_Render::get_currencies();
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php esc_html_e('Title:', 'converterhub-currency-converter'); ?>
            </label>
            <input type="text"
                   class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                   value="<?php echo esc_attr($instance['title']); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('from')); ?>">
                <?php esc_html_e('From currency:', 'converterhub-currency-converter'); ?>
            </label>
            <select class="widefat"
                    id="<?php echo esc_attr($this->get_field_id('from')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('from')); ?>">
                <?php foreach ($currencies as $c): ?>
                    <option value="<?php echo esc_attr($c); ?>" <?php selected($instance['from'], $c); ?>>
                        <?php echo esc_html($c); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('to')); ?>">
                <?php esc_html_e('To currency:', 'converterhub-currency-converter'); ?>
            </label>
            <select class="widefat"
                    id="<?php echo esc_attr($this->get_field_id('to')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('to')); ?>">
                <?php foreach ($currencies as $c): ?>
                    <option value="<?php echo esc_attr($c); ?>" <?php selected($instance['to'], $c); ?>>
                        <?php echo esc_html($c); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('amount')); ?>">
                <?php esc_html_e('Default amount:', 'converterhub-currency-converter'); ?>
            </label>
            <input type="number"
                   step="any"
                   min="0"
                   class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('amount')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('amount')); ?>"
                   value="<?php echo esc_attr($instance['amount']); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('theme')); ?>">
                <?php esc_html_e('Theme:', 'converterhub-currency-converter'); ?>
            </label>
            <select class="widefat"
                    id="<?php echo esc_attr($this->get_field_id('theme')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('theme')); ?>">
                <option value="light" <?php selected($instance['theme'], 'light'); ?>><?php esc_html_e('Light', 'converterhub-currency-converter'); ?></option>
                <option value="dark"  <?php selected($instance['theme'], 'dark');  ?>><?php esc_html_e('Dark', 'converterhub-currency-converter'); ?></option>
                <option value="soft"  <?php selected($instance['theme'], 'soft');  ?>><?php esc_html_e('Soft', 'converterhub-currency-converter'); ?></option>
                <option value="glass" <?php selected($instance['theme'], 'glass'); ?>><?php esc_html_e('Glass', 'converterhub-currency-converter'); ?></option>
            </select>
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('accent')); ?>">
                <?php esc_html_e('Accent color (hex, no #):', 'converterhub-currency-converter'); ?>
            </label>
            <input type="text"
                   maxlength="6"
                   class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('accent')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('accent')); ?>"
                   value="<?php echo esc_attr($instance['accent']); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('width')); ?>">
                <?php esc_html_e('Width (px):', 'converterhub-currency-converter'); ?>
            </label>
            <input type="number"
                   min="240" max="1200" step="10"
                   class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('width')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('width')); ?>"
                   value="<?php echo esc_attr($instance['width']); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('height')); ?>">
                <?php esc_html_e('Height (px):', 'converterhub-currency-converter'); ?>
            </label>
            <input type="number"
                   min="180" max="800" step="10"
                   class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('height')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('height')); ?>"
                   value="<?php echo esc_attr($instance['height']); ?>">
        </p>
        <p>
            <input type="checkbox"
                   id="<?php echo esc_attr($this->get_field_id('show_credit')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('show_credit')); ?>"
                   value="1"
                   <?php checked(!empty($instance['show_credit'])); ?>>
            <label for="<?php echo esc_attr($this->get_field_id('show_credit')); ?>">
                <?php esc_html_e('Show "Powered by Converterhub" link (optional)', 'converterhub-currency-converter'); ?>
            </label>
            <br>
            <small style="color:#646970;">
                <?php esc_html_e('Adds a small attribution link below the converter. Off by default.', 'converterhub-currency-converter'); ?>
            </small>
        </p>
        <?php
    }

    /**
     * Save.
     */
    public function update($new_instance, $old_instance) {
        $instance = [];
        $instance['title']       = sanitize_text_field($new_instance['title'] ?? '');
        $instance['from']        = sanitize_text_field($new_instance['from'] ?? 'USD');
        $instance['to']          = sanitize_text_field($new_instance['to'] ?? 'EUR');
        $instance['amount']      = floatval($new_instance['amount'] ?? 1);
        $instance['theme']       = sanitize_text_field($new_instance['theme'] ?? 'light');
        $instance['accent']      = sanitize_text_field($new_instance['accent'] ?? '046BD2');
        $instance['width']       = intval($new_instance['width'] ?? 320);
        $instance['height']      = intval($new_instance['height'] ?? 220);
        $instance['show_credit'] = !empty($new_instance['show_credit']);
        return $instance;
    }
}
