# WhatsApp Button for WordPress

WordPress port of the Grav CMS **WhatsApp Button** plugin. Adds a responsive floating WhatsApp button in the bottom-right corner of the site.

This plugin lives under `wordpress/whatsapp-button/` and does **not** modify the Grav plugin files in the repository root.

## Features

- Floating WhatsApp button injected via `wp_footer`
- Admin settings in **Settings → WhatsApp Button** (Kokpit)
- Core fields from Grav: enabled, phone number, default message
- Extended controls: size, colors, desktop/mobile offsets, z-index, page exclusions
- Safe `rawurlencode` for the WhatsApp message query string
- Polish translations (`languages/whatsapp-button-pl_PL.*`)
- Zero JavaScript dependencies on the front end (CSS + inline SVG)

## Requirements

- WordPress 6.0+
- PHP 7.4+

## Installation

### Local / development

```bash
ln -s /path/to/whatsapp-plugin-getgrav-cms/wordpress/whatsapp-button \
  /path/to/wordpress/wp-content/plugins/whatsapp-button
```

1. Activate **WhatsApp Button** in **Plugins**.
2. Open **Settings → WhatsApp Button**.
3. Set the phone number and adjust position if needed.

### ZIP install

Zip the `whatsapp-button` directory (the one that contains `whatsapp-button.php`) and upload via **Plugins → Add New → Upload Plugin**.

## Configuration

### Core

| Field | Description |
| --- | --- |
| Plugin status | Enables/disables the front-end button |
| Phone number | International digits only, no `+` (e.g. `48123456789`) |
| Default message | Pre-filled WhatsApp message |

### Appearance & position

| Field | Default | Description |
| --- | --- | --- |
| Button size | `60` | Diameter in px (40–96) |
| Button / icon color | `#25d366` / `#ffffff` | Hex colors |
| Bottom / right offset | `24` / `20` | Distance from viewport edges |
| Mobile offsets / size | `20` / `16` / `56` | Overrides below 768px |
| Z-index | `99999` | Stacking order |

If the button overlaps the theme **scroll to top** control (dark square with an up arrow), raise **Bottom offset** (e.g. `80–100`) or keep WhatsApp low (`24`) so scroll-to-top sits above it.

### Visibility

| Field | Description |
| --- | --- |
| Exclude page IDs | Comma-separated page/post IDs where the button stays hidden |

Stored option key: `whatsapp_button_options`.

## File structure

```text
wordpress/whatsapp-button/
├── whatsapp-button.php
├── uninstall.php
├── README.md
├── languages/
│   ├── whatsapp-button-pl_PL.po
│   └── whatsapp-button-pl_PL.mo
├── includes/
├── admin/
│   └── views/settings-page.php
├── public/
│   └── views/button.php
└── assets/
    ├── css/
    │   ├── whatsapp-button.css
    │   └── admin.css
    └── js/
        └── admin.js
```

## Grav → WordPress mapping

| Grav | WordPress |
| --- | --- |
| `blueprints.yaml` | Settings API fields in admin |
| `whatsapp-button.yaml` | Defaults in activator / option |
| `onTwigSiteVariables` | `wp_enqueue_style` |
| `onOutputGenerated` | `wp_footer` |
| Twig partial | `public/views/button.php` |
| `.grav-whatsapp-button` | `.wp-whatsapp-button` |

## Changelog

### 1.1.0

- Lower default position (bottom/right corner) — avoids overlap with theme scroll-to-top
- Cleaner square-viewBox WhatsApp SVG, better centering
- Admin UX: phone preview, validation notices, help tip about scroll-to-top
- Appearance settings: size, colors, desktop/mobile offsets, z-index
- Page ID exclusions
- Polish translation (`.po` / `.mo`)

### 1.0.0

- Initial 1:1 port from Grav

## Author

**PB MEDIA Studio**

- https://pbmediaonline.pl
- biuro@pbmediaonline.pl

## License

GPL-3.0-or-later (GNU General Public License v3 or later). See [`LICENSE`](LICENSE) in this plugin directory and in the repository root.
