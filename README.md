# VoltGo — WordPress Block Theme

VoltGo is an AI-assisted portfolio prototype for a fictional electric-vehicle charging platform, built around native Gutenberg blocks and the WordPress Site Editor. The original theme was created in September 2026. It uses no third-party page builder or JavaScript build pipeline.

> **Source import pending:** The original theme archive has been recovered and statically reviewed. The complete source and artwork have not yet been transferred to this repository. This repository is not yet installable.

## Features

- Five reusable homepage patterns: hero, charging solutions, impact statistics, charging guide and app promotion, and charging network locator.
- Editable header and footer template parts, shared across five block templates.
- `theme.json` version 3 for global colour, fluid typography, spacing, layout and block styles.
- Responsive CSS with shared frontend and editor styling.
- PHP patterns resolve bundled assets using `get_theme_file_uri()` and `esc_url()`.
- Native WordPress blocks including cover, group, columns, navigation, image, buttons and search.

## Requirements

The original theme metadata specifies WordPress 6.6 or later, PHP 7.4 or later, and theme version 1.0.0. The bundled readme declares WordPress 6.8 as its tested-up-to version; this compatibility claim has not been independently reproduced during repository preparation.

## Installation (after source import)

1. Copy the theme directory containing `style.css`, `theme.json` and `templates/` into `wp-content/themes/`, or upload a ZIP of that directory through **Appearance → Themes**.
2. Activate **VoltGo Block Theme**.
3. Open **Appearance → Editor** to customise templates, header, footer and global styles.
4. Inspect the front-page template and configure the homepage as appropriate.

No Composer or npm installation is required for the supplied theme.

## Original source architecture

```text
assets/images/       Hero, app and network concept artwork
parts/               Header and footer template parts
patterns/            Five reusable PHP block patterns
templates/           Front page, index, single, page and 404 templates
functions.php        Editor stylesheet and frontend stylesheet setup
theme.json           Global design settings and styles
style.css            Theme metadata and responsive styling
screenshot.png       Bundled concept preview
readme.txt           Original WordPress theme metadata and notes
```

The front-page template composes five patterns through `wp:pattern` references.

## Validation

The recovered original ZIP passed integrity checks. All six PHP files passed `php -l`. JSON syntax, balanced WordPress block comment nesting, static block attributes and image integrity were checked successfully. Dynamic PHP asset URLs were substituted for static JSON parsing. WordPress activation, Site Editor block validation, browser rendering and accessibility testing have not been performed in this environment.

## Demo limitations

The station search, map, app promotion and statistics are illustrative. Links may use `#` placeholders. Real-time station data, payments and mobile app functionality are outside the theme's scope.

## Attribution and licensing

Portfolio repository maintained by [Josiah Chinedu Gerald](https://github.com/josiahking). The original AI-assisted theme metadata credits OpenAI; that attribution will be preserved in the source. The original `readme.txt` declares GPL-2.0-or-later. Bundled artwork is derived from the original concept mockup; independent asset licensing has not been verified. Review artwork rights before commercial redistribution.
