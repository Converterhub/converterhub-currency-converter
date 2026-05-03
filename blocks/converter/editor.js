/**
 * Gutenberg Block: Converterhub Currency Converter
 * Vanilla JS — no JSX/build step required.
 */
(function (wp) {
    if (!wp || !wp.blocks) return;

    var el = wp.element.createElement;
    var __ = wp.i18n.__;
    var registerBlockType = wp.blocks.registerBlockType;
    var InspectorControls = wp.blockEditor.InspectorControls;
    var useBlockProps = wp.blockEditor.useBlockProps;
    var ServerSideRender = wp.serverSideRender;
    var PanelBody = wp.components.PanelBody;
    var SelectControl = wp.components.SelectControl;
    var TextControl = wp.components.TextControl;
    var RangeControl = wp.components.RangeControl;
    var RadioControl = wp.components.RadioControl;
    var ColorPicker = wp.components.ColorPicker;
    var ToggleControl = wp.components.ToggleControl;

    // Predefined color palette (matches the embed generator on converterhub.com)
    var colorPresets = [
        { name: 'Blue',     color: '#046BD2' },
        { name: 'Red',      color: '#DC2626' },
        { name: 'Green',    color: '#16A34A' },
        { name: 'Orange',   color: '#F59E0B' },
        { name: 'Purple',   color: '#8B5CF6' },
        { name: 'Pink',     color: '#EC4899' },
        { name: 'Sky',      color: '#0EA5E9' },
        { name: 'Teal',     color: '#14B8A6' },
        { name: 'Dark',     color: '#0F172A' }
    ];

    var currencies = (window.chccData && window.chccData.currencies) || ['USD','EUR','GBP'];
    var currencyOptions = currencies.map(function (c) {
        return { value: c, label: c };
    });

    registerBlockType('converterhub/converter', {
        title: __('Currency Converter', 'converterhub-currency-converter'),
        description: __('Embed a free, real-time currency converter on your page.', 'converterhub-currency-converter'),
        category: 'widgets',
        icon: 'money-alt',
        keywords: [
            __('currency', 'converterhub-currency-converter'),
            __('converter', 'converterhub-currency-converter'),
            __('exchange', 'converterhub-currency-converter'),
            'converterhub'
        ],
        supports: { html: false, align: ['left','center','right','wide'] },

        edit: function (props) {
            var attributes = props.attributes;
            var setAttributes = props.setAttributes;
            var blockProps = (typeof useBlockProps === 'function') ? useBlockProps() : {};

            var hexColor = '#' + (attributes.accent || '046BD2');

            return el(
                'div',
                blockProps,
                el(
                    InspectorControls,
                    {},
                    el(
                        PanelBody,
                        { title: __('Currencies', 'converterhub-currency-converter'), initialOpen: true },
                        el(SelectControl, {
                            label: __('From currency', 'converterhub-currency-converter'),
                            value: attributes.from,
                            options: currencyOptions,
                            onChange: function (v) { setAttributes({ from: v }); }
                        }),
                        el(SelectControl, {
                            label: __('To currency', 'converterhub-currency-converter'),
                            value: attributes.to,
                            options: currencyOptions,
                            onChange: function (v) { setAttributes({ to: v }); }
                        }),
                        el(TextControl, {
                            label: __('Default amount', 'converterhub-currency-converter'),
                            help: __('Initial amount in', 'converterhub-currency-converter') + ' ' + attributes.from + ' ' + __('that visitors will see. They can change it in the widget.', 'converterhub-currency-converter'),
                            type: 'number',
                            value: attributes.amount,
                            min: 0,
                            step: 'any',
                            onChange: function (v) { setAttributes({ amount: parseFloat(v) || 1 }); }
                        })
                    ),
                    el(
                        PanelBody,
                        { title: __('Size', 'converterhub-currency-converter'), initialOpen: false },
                        el(RangeControl, {
                            label: __('Width (px)', 'converterhub-currency-converter'),
                            value: attributes.width,
                            min: 240,
                            max: 800,
                            step: 10,
                            onChange: function (v) { setAttributes({ width: v }); }
                        }),
                        el(RangeControl, {
                            label: __('Height (px)', 'converterhub-currency-converter'),
                            value: attributes.height,
                            min: 180,
                            max: 500,
                            step: 10,
                            onChange: function (v) { setAttributes({ height: v }); }
                        })
                    ),
                    el(
                        PanelBody,
                        { title: __('Appearance', 'converterhub-currency-converter'), initialOpen: false },
                        el(RadioControl, {
                            label: __('Theme', 'converterhub-currency-converter'),
                            selected: attributes.theme,
                            options: [
                                { label: __('Light', 'converterhub-currency-converter'), value: 'light' },
                                { label: __('Dark', 'converterhub-currency-converter'), value: 'dark' },
                                { label: __('Soft', 'converterhub-currency-converter'), value: 'soft' },
                                { label: __('Glass', 'converterhub-currency-converter'), value: 'glass' }
                            ],
                            onChange: function (v) { setAttributes({ theme: v }); }
                        }),
                        el('p', { style: { fontSize: '11px', textTransform: 'uppercase', fontWeight: '600', marginTop: '12px', marginBottom: '4px' } }, __('Accent color', 'converterhub-currency-converter')),
                        el('p', { style: { fontSize: '11px', color: '#757575', margin: '0 0 8px' } }, __('Quick palette:', 'converterhub-currency-converter')),
                        el(
                            'div',
                            { style: { display: 'flex', flexWrap: 'wrap', gap: '8px', marginBottom: '14px' } },
                            colorPresets.map(function (preset) {
                                var presetHex = preset.color.toUpperCase();
                                var isActive = presetHex === hexColor.toUpperCase();
                                return el('button', {
                                    type: 'button',
                                    key: preset.color,
                                    title: preset.name,
                                    'aria-label': preset.name,
                                    onClick: function () {
                                        setAttributes({ accent: presetHex.replace('#','') });
                                    },
                                    style: {
                                        width: '28px',
                                        height: '28px',
                                        borderRadius: '8px',
                                        background: preset.color,
                                        border: '2px solid #fff',
                                        boxShadow: isActive ? '0 0 0 2.5px #0F172A' : '0 0 0 1.5px #ddd',
                                        cursor: 'pointer',
                                        padding: 0,
                                        transform: isActive ? 'scale(1.05)' : 'none',
                                        transition: 'all 0.15s'
                                    }
                                });
                            })
                        ),
                        el('p', { style: { fontSize: '11px', color: '#757575', margin: '0 0 8px' } }, __('Or pick custom:', 'converterhub-currency-converter')),
                        el(ColorPicker, {
                            color: hexColor,
                            onChangeComplete: function (color) {
                                var hex = (color && color.hex) ? color.hex.replace('#','').toUpperCase() : '046BD2';
                                setAttributes({ accent: hex });
                            },
                            disableAlpha: true
                        })
                    ),
                    el(
                        PanelBody,
                        { title: __('Attribution', 'converterhub-currency-converter'), initialOpen: false },
                        el(ToggleControl, {
                            label: __('Show "Powered by Converterhub" link', 'converterhub-currency-converter'),
                            help: __('Optional. Shows a small attribution link below the converter. Helps support the free service.', 'converterhub-currency-converter'),
                            checked: !!attributes.show_credit,
                            onChange: function (v) { setAttributes({ show_credit: !!v }); }
                        })
                    )
                ),
                el(ServerSideRender, {
                    block: 'converterhub/converter',
                    attributes: attributes
                })
            );
        },

        save: function () {
            // Server-side rendered.
            return null;
        }
    });
})(window.wp);
