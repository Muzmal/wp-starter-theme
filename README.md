# WP Starter Theme

A clean, lightweight, opinionated WordPress starter theme I reach for on new custom client projects. Built for **speed, maintainability, and Core Web Vitals**.

> No build step. No framework. No bloat. Just a solid foundation.

---

## Why this exists

After 8+ years building WordPress sites for agency clients, I kept rebuilding the same boilerplate on every project. This theme is that boilerplate — extracted, cleaned up, and made reusable.

It's intentionally minimal: no SCSS pipeline, no webpack, no jQuery dependency. Drop it in, activate, and start building.

---

## Features

- ⚡ **Performance-first** — single CSS file, single deferred JS file, no jQuery, no render-blocking assets
- 🧱 **Modern WordPress** — full block editor support, `align-wide`, responsive embeds, editor styles
- ♿ **Accessibility** — skip link, proper ARIA, semantic HTML, keyboard-friendly nav
- 🔌 **ACF-ready** — graceful integration (no-op if ACF isn't installed), Theme Settings options page
- 🌍 **Translation-ready** — text domain set, `load_theme_textdomain`, `__()` everywhere
- 🧹 **Clean wp_head** — removes generator, wlwmanifest, rsd, shortlink
- 📱 **Mobile-first responsive** — minimal vanilla-JS mobile nav toggle
- 🎯 **Filemtime cache-busting** — CSS/JS auto-versioned by file modification time

---

## File structure

```
wp-starter-theme/
├── assets/
│   ├── css/main.css          # All theme styles (mobile-first)
│   └── js/main.js            # Vanilla JS — mobile nav, smooth anchors
├── inc/
│   ├── setup.php             # Theme supports, image sizes, head cleanup
│   ├── enqueue.php           # Versioned, deferred CSS/JS enqueue
│   ├── menus.php             # Primary + footer nav locations
│   ├── template-functions.php # Body classes, excerpt, posted_on helper
│   └── acf.php               # ACF integration + Theme Settings page
├── template-parts/
│   ├── content.php           # Default post card
│   ├── content-search.php    # Search result card
│   └── content-none.php      # Empty state
├── 404.php
├── archive.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── search.php
├── single.php
└── style.css                 # Theme metadata only
```

---

## Installation

1. Download or clone this repo into `wp-content/themes/wp-starter-theme/`
2. Activate via **Appearance → Themes** in the WordPress admin
3. (Optional) Install **Advanced Custom Fields** to enable the Theme Settings options page

```bash
cd wp-content/themes/
git clone https://github.com/Muzmal/wp-starter-theme.git
```

---

## Customizing

- **Brand colors:** edit the CSS custom properties at the top of `assets/css/main.css`
- **Layout width:** change `--container` (default `1140px`)
- **Image sizes:** edit `add_image_size()` calls in `inc/setup.php`
- **Menu locations:** add or remove in `inc/menus.php`

---

## Requirements

- WordPress 6.0+
- PHP 7.4+

---

## License

GPL v2 or later — same as WordPress core.

---

## About me

Built by **Muzammal Rasool** — Senior WordPress & PHP Developer with 8+ years building custom WordPress sites, WooCommerce stores, and REST API integrations for agencies across the US, UAE, and EU.

📩 muzammal_ckj@yahoo.com &nbsp;•&nbsp; 💼 [LinkedIn](https://www.linkedin.com/in/muzammal-rasool-2a374010b/) &nbsp;•&nbsp; 🌐 [GitHub](https://github.com/Muzmal)

Open to senior remote WordPress / PHP roles — full-time or contract.
