# Athletics Club

[Try it in WordPress Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/melbos/athletics-club/main/blueprint.json): the theme with sample pages, in your browser, nothing to install.

![Athletics Club, Classic design](screenshot.png)

Block theme for recreational running and athletics clubs. Four designs to choose from in
**Appearance → Editor → Styles**: Classic, Light, Dark, City. A club's own logo, photos and texts go
in a child theme, never in this theme.

## Architecture

Like the Sage themes of apotheke.com / apotheken-websites.de, adapted to a block theme:

| Layer | Where | Naming |
|---|---|---|
| PHP, object oriented | `app/` (namespace `AthleticsClub`, PSR-4, `composer.json`) | one class per job: `Theme`, `Setup`, `Assets`, `Designs`, `Sections`, `Submenu`, `DesignContent`, `Patterns` |
| Sections | `app/Sections.php`, `resources/scripts/editor/sections.js` | every part of a page is a core Group block with BEM classes; one section, several **variants** (class `b-<name>--<variant>`). No block types of its own: WordPress.org themes may not register blocks. |
| SCSS, ITCSS + BEM | `resources/styles/` → `public/css/` | `b-` blocks (sections), `c-` components, `o-` objects, `u-` utilities, `is-`/`has-` states |
| JS, ES modules | `resources/scripts/` → `public/js/` | one module per component in `components/`; `js-` classes are hooks only |

A section's classes: `wp-block-group c-block b-hero b-hero--light`. Its elements: BEM element + the component they
are, e.g. `b-hero__title c-title`. The design in use comes from the active style
(`settings.custom.design`); its tokens are `settings.custom.ui` (`--wp--custom--ui--*`), used by
the hand-written blocks and components.

The four homepages, headers and footers are generated from the design canvases by
`design-to-components.py` (in the development folder): `patterns/*-<design>.php` and
`resources/styles/{blocks,components}/generated/`. Change the design and generate again; do not
edit those files by hand. The theme's patterns are made with the profile `theme`: English text from
`content-en.json`, every string translatable, stock photos and generic page links. The profile
`club` writes the club's own patterns to its child theme.

## Build

```sh
brew install dart-sass
bin/build          # once
bin/build --watch  # while working on styles
```
