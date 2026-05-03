/**
 * Converterhub Currency Converter — Admin Settings JS
 * Live UI updates and live preview without needing to save.
 */
(function () {
    'use strict';

    var $from       = document.getElementById('chcc_default_from');
    var $to         = document.getElementById('chcc_default_to');
    var $amount     = document.getElementById('chcc_default_amount');
    var $width      = document.getElementById('chcc_default_width');
    var $height     = document.getElementById('chcc_default_height');
    var $accent     = document.getElementById('chcc_default_accent');
    var $colorPick  = document.getElementById('chcc_color_picker');
    var $showCredit = document.getElementById('chcc_show_credit');
    var $fromLabel  = document.getElementById('chcc_from_label');
    var $previewWrap = document.getElementById('chcc_preview_frame');

    var swatches    = document.querySelectorAll('.chcc-swatch');
    var themeOpts   = document.querySelectorAll('.chcc-theme-option');
    var themeRadios = document.querySelectorAll('input[name="chcc_settings[default_theme]"]');

    var embedBase = (window.chccAdmin && window.chccAdmin.embedBase)
        ? window.chccAdmin.embedBase
        : 'https://converterhub.com/embed/converter/';

    function getThemeValue() {
        for (var i = 0; i < themeRadios.length; i++) {
            if (themeRadios[i].checked) return themeRadios[i].value;
        }
        return 'light';
    }

    function buildUrl() {
        var from   = ($from && $from.value)      || 'USD';
        var to     = ($to && $to.value)          || 'EUR';
        var amount = parseFloat($amount && $amount.value) || 1;
        if (!isFinite(amount) || amount <= 0) amount = 1;
        var theme  = getThemeValue();
        var accent = ($accent && $accent.value || '046BD2').replace(/[^0-9A-Fa-f]/g, '').slice(0, 6) || '046BD2';

        var url = embedBase
            + '?from='   + encodeURIComponent(from)
            + '&to='     + encodeURIComponent(to)
            + '&amount=' + amount
            + '&theme='  + theme
            + '&accent=' + accent;

        // Honor the show_credit toggle
        if (!$showCredit || !$showCredit.checked) {
            url += '&credit=hide';
        }
        return url;
    }

    function updatePreview() {
        if (!$previewWrap) return;
        var iframe = $previewWrap.querySelector('iframe');
        var w = parseInt($width && $width.value, 10) || 320;
        var h = parseInt($height && $height.value, 10) || 220;
        var newSrc = buildUrl();

        if (iframe) {
            // Reuse existing iframe — only reload if src actually changes (prevents flicker on width/height change)
            var currentSrc = iframe.getAttribute('src') || '';
            if (currentSrc !== newSrc) {
                iframe.src = newSrc;
            }
            iframe.width = w;
            iframe.height = h;
            iframe.style.maxWidth = '100%';
        } else {
            // No iframe yet — create one
            $previewWrap.innerHTML = '<iframe src="' + newSrc + '" width="' + w + '" height="' + h + '" frameborder="0" scrolling="no" style="border:0;border-radius:6px;box-shadow:0 4px 12px rgba(0,0,0,0.08);max-width:100%;"></iframe>';
        }
    }

    // FROM label dynamic + preview
    if ($from) {
        $from.addEventListener('change', function () {
            if ($fromLabel) $fromLabel.textContent = $from.value;
            updatePreview();
        });
    }

    // To, amount, width, height -> preview
    [$to, $amount, $width, $height].forEach(function (el) {
        if (!el) return;
        el.addEventListener('change', updatePreview);
        el.addEventListener('input', updatePreview);
    });

    // Show credit toggle
    if ($showCredit) {
        $showCredit.addEventListener('change', updatePreview);
    }

    // Sync color picker -> hex input -> preview
    if ($colorPick && $accent) {
        $colorPick.addEventListener('input', function () {
            var hex = $colorPick.value.replace('#', '').toUpperCase();
            $accent.value = hex;
            updateActiveSwatch(hex);
            updatePreview();
        });
        $accent.addEventListener('input', function () {
            var v = $accent.value.replace('#', '').replace(/[^0-9A-Fa-f]/g, '').slice(0, 6).toUpperCase();
            $accent.value = v;
            if (v.length === 6) {
                $colorPick.value = '#' + v;
                updateActiveSwatch(v);
                updatePreview();
            }
        });
    }

    // Color swatches click
    swatches.forEach(function (sw) {
        sw.addEventListener('click', function () {
            var color = sw.getAttribute('data-color');
            if (!color) return;
            if ($accent) $accent.value = color;
            if ($colorPick) $colorPick.value = '#' + color;
            updateActiveSwatch(color);
            updatePreview();
        });
    });

    function updateActiveSwatch(hex) {
        var upper = (hex || '').toUpperCase();
        swatches.forEach(function (sw) {
            if ((sw.getAttribute('data-color') || '').toUpperCase() === upper) {
                sw.classList.add('chcc-swatch-active');
            } else {
                sw.classList.remove('chcc-swatch-active');
            }
        });
    }

    // Theme radio button highlight + preview
    themeOpts.forEach(function (opt) {
        var input = opt.querySelector('input[type="radio"]');
        if (!input) return;
        input.addEventListener('change', function () {
            themeOpts.forEach(function (o) { o.classList.remove('chcc-theme-active'); });
            if (input.checked) opt.classList.add('chcc-theme-active');
            updatePreview();
        });
    });

})();
