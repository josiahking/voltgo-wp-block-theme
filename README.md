# VoltGo — WordPress Block Theme

VoltGo is a WordPress block-theme portfolio project based on an electric-vehicle charging website concept. Its design explores how a responsive marketing website can be built using the native WordPress block editor (Gutenberg) and Full Site Editing, with reusable content sections and a consistent visual system.

> **Repository status:** The original theme source archive has not yet been imported into this repository. This README describes the project design and intended source structure; the repository is not currently an installable WordPress theme.

## Project overview

The original project was developed in September 2026 around a fictional EV charging platform. The design includes a landing-page hero, charging solutions for drivers and businesses, sustainability statistics, a three-step charging guide, a mobile-app promotion and a charging-network section.

The station locator is a visual demonstration, not a live charging-station service. The project does not provide payment processing, real-time availability, or a charging backend.

## Gutenberg and Full Site Editing

The original project was designed around:

- Native WordPress core blocks and reusable block patterns.
- Global design settings and styles through `theme.json`.
- Editable header and footer template parts.
- Block-based page templates.
- Responsive layouts and consistent typography, spacing and colours.

## Source structure

After the original archive has been imported, the theme structure and requirements will be verified against the actual files. Key WordPress block-theme components include:

| Component | Purpose |
| --- | --- |
| `style.css` | Theme metadata and styles |
| `theme.json` | Global settings, styles and design tokens |
| `templates/` | Block-based page templates |
| `parts/` | Reusable template parts |
| `patterns/` | Reusable content sections |

## Installation and development

Once the source import is complete, the theme can be evaluated in a local WordPress installation. The installation package should contain a single theme directory with `style.css`, `theme.json` and its block templates. Activate the installed theme under **Appearance → Themes**, then use **Appearance → Editor** to inspect templates, template parts and global styles.

Exact WordPress and PHP compatibility, installation steps, screenshots and validation results will be documented after reviewing the original source archive. No compatibility or test result is asserted for the current repository.

## Author

[Josiah Chinedu Gerald](https://github.com/josiahking)

## Licensing

The source and image asset licensing will be documented after the original files have been reviewed.
