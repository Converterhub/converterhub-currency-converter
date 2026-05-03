# Converterhub Currency Converter

> A free, real-time currency converter widget for WordPress. 156 world currencies, no signup, no API keys.

[![License: GPL v2](https://img.shields.io/badge/License-GPL_v2-blue.svg)](https://www.gnu.org/licenses/old-licenses/gpl-2.0.en.html)
[![WordPress](https://img.shields.io/badge/WordPress-5.5%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.2%2B-purple.svg)](https://www.php.net/)

Embed a beautiful, real-time currency converter on your WordPress site in seconds. Built for travel blogs, finance sites, e-commerce stores, and any website that needs to show currency conversions.

**Live demo & full version:** [converterhub.com](https://converterhub.com)

---

## Features

- **156 world currencies** — Every major currency, plus regional and exotic ones
- **Real-time exchange rates** — Updated continuously, automatically
- **No signup, no API keys** — Install and use, that's it
- **Three integration options** — Gutenberg block, shortcode, sidebar widget
- **Fully customizable** — Choose currencies, theme (light/dark/soft/glass), accent color, size
- **Lightweight** — Loads as a small iframe, doesn't slow down your site
- **Mobile responsive** — Looks great on any screen
- **Translation-ready** — English and Spanish included
- **Privacy-friendly** — No tracking, no personal data collected
- **Optional attribution** — "Powered by Converterhub" link is off by default

---

## Installation

### From WordPress.org (recommended, once approved)

1. In your WordPress admin, go to **Plugins → Add New**
2. Search for "Converterhub Currency Converter"
3. Click **Install Now**, then **Activate**

### Manual installation

1. Download this repository as a ZIP
2. Upload it via **Plugins → Add New → Upload Plugin**
3. Activate

### Via Git

```bash
cd wp-content/plugins/
git clone https://github.com/YOUR_USERNAME/converterhub-currency-converter.git
```

---

## Usage

### Gutenberg Block

In the post/page editor, add a new block and search for **"Currency Converter"**. Configure currencies, amount, theme, and color in the sidebar.

### Shortcode

```
[converterhub_widget from="USD" to="EUR" amount="100"]
```

**Available attributes:**

| Attribute     | Default   | Description                                    |
|---------------|-----------|------------------------------------------------|
| `from`        | USD       | Source currency (3-letter ISO code)            |
| `to`          | EUR       | Target currency                                |
| `amount`      | 1         | Initial amount                                 |
| `theme`       | light     | `light`, `dark`, `soft`, or `glass`            |
| `accent`      | 046BD2    | 6-character hex color (no `#`)                 |
| `width`       | 320       | Pixel width (240–1200)                         |
| `height`      | 220       | Pixel height (180–800)                         |
| `show_credit` | no        | Show optional "Powered by" link (`yes`/`no`)   |

### Sidebar Widget

Go to **Appearance → Widgets** and add **"Currency Converter (Converterhub)"** to any widget area.

### Admin Settings

Visit **Settings → Currency Converter** to configure default values used by all three integration types.

---

## Use cases

- **Travel bloggers** — Help readers see prices in their home currency
- **E-commerce** — Display product prices in multiple currencies
- **Finance and forex blogs** — Provide quick conversion reference
- **Educational sites** — Currency examples for students
- **News and media** — Live conversions for international stories

---

## How it works

The plugin embeds a lightweight iframe from [converterhub.com/embed/converter/](https://converterhub.com/embed/converter/). Exchange rates are pulled from professional currency-data providers and updated continuously to reflect real-time market values.

Because the widget is an iframe, it works with any caching plugin (WP Rocket, W3 Total Cache, LiteSpeed Cache, etc.) and any page builder (Elementor, Divi, Beaver Builder).

---

## Privacy

This plugin does not collect or store any personal data. When a visitor views a page containing the widget, their browser loads an iframe from `converterhub.com`. See the [Converterhub Privacy Policy](https://converterhub.com/en/privacy-policy/) for details.

---

## Requirements

- WordPress 5.5 or higher
- PHP 7.2 or higher

---

## Contributing

Bug reports and feature requests are welcome via the [Issues tab](https://github.com/YOUR_USERNAME/converterhub-currency-converter/issues).

---

## License

This plugin is licensed under the **GPL v2 or later** — the same license as WordPress itself.

See [LICENSE.txt](LICENSE.txt) for full terms.

---

## About

Built and maintained by [Converterhub](https://converterhub.com) — a free currency conversion service supporting 156 world currencies in English and Spanish.

If this plugin saves you time, consider enabling the optional "Powered by Converterhub" attribution to support the free service.
