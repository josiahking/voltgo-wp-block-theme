# VoltGo — WordPress Block Theme

VoltGo is an AI-assisted portfolio prototype for a fictional electric-vehicle charging platform, built around native Gutenberg blocks and the WordPress Site Editor. The original theme was created in September 2026. It uses no third-party page builder or JavaScript build pipeline.

## Design reference

![VoltGo full-page EV charging website design](docs/voltgo-design-reference.webp)

*Original full-page design reference supplied for this portfolio project. This is a concept mockup, not a verified screenshot of a running WordPress installation.*

The WordPress theme also includes its original `screenshot.png` for the theme preview.

## Features

- Five reusable homepage patterns: hero, charging solutions, impact statistics, charging guide and app promotion, and charging network locator.
- Editable header and footer template parts, shared across five block templates.
- `theme.json` version 3 for global colour, fluid typography, spacing, layout and block styles.
- Responsive CSS for desktop and mobile layouts, with shared frontend and editor styling.
- PHP pattern files use WordPress theme asset URLs and escape those URLs before output.
- Native WordPress blocks, including cover, group, columns, navigation, image, buttons and search.

## Requirements

The original theme metadata specifies WordPress 6.6 or later, PHP 7.4 or later, and theme version 1.0.0. The bundled readme declares WordPress 6.8 as its tested-up-to version; this compatibility claim has not been independently reproduced during the repository preparation.

## Installation

1. Clone or download this repository. ZIP the theme directory (containing `style.css`, `theme.json` and `templates/` at its root), or copy the directory into `wp-content/themes/`.
2. In WordPress, go to **Appearance → Themes**. Upload the ZIP if needed, and activate **VoltGo Block Theme**.
3. Open **Appearance → Editor** to customise global styles, templates and the header and footer.
4. Inspect the front-page template and its reusable patterns; configure the homepage as appropriate for your WordPress installation.

No Composer or npm installation is required for the supplied theme.

## Architecture

```text
assets/images/       Hero, app and network concept artwork
docs/                Original full-page design reference
parts/               Header and footer template parts
patterns/            Five reusable PHP block patterns
templates/           Front page, index, single, page and 404 templates
functions.php        Editor stylesheet and frontend stylesheet setup
theme.json           Global design settings and styles
style.css            Theme metadata and responsive styling
screenshot.png       Bundled concept preview
readme.txt           Original WordPress theme metadata and notes
```

The front-page template composes the five patterns using `wp:pattern` references rather than embedding all section markup directly. The Site Editor provides the native editing experience. The patterns resolve bundled artwork using `get_theme_file_uri()` and `esc_url()`.

## Validation

Repository preparation checked the original ZIP integrity, all six PHP files with `php -l`, JSON syntax in `theme.json` and block attributes (with dynamic PHP asset URLs substituted for static parsing), balanced block comment nesting and image integrity. All these static checks passed. WordPress activation, Site Editor block validation, browser rendering and accessibility testing have not been performed in this environment.

## Demo limitations

This is a concept theme, not an operational charging platform. The station search, network map and mobile app promotion are illustrative; links may use `#` placeholders. Statistics and marketing copy are demo content, not verified business metrics. A real locator, payments, live station availability or app integration would require separate implementation.

## Attribution and licensing

Portfolio repository maintained by [Josiah Chinedu Gerald](https://github.com/josiahking). The original AI-assisted theme metadata credits OpenAI; that attribution is preserved in the imported source. The original `readme.txt` declares GPL-2.0-or-later for the theme. Bundled artwork is derived from the original concept mockup; independent asset licensing has not been verified. Review artwork rights before commercial redistribution.
