# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

A WordPress 7.1.5 install (PHP ≥ 7.4) for the band **No Way No**, site language Spanish (Colombia), `es_CO`. Git versions the whole site (core included) so it can be cloned onto a server; `.gitignore` excludes only `.env`, `.htaccess`, `wp-content/uploads`, caches and `node_modules` (the plugin's `build/` is versioned). `wp-config.php` is versioned and holds no secrets: it loads `.env` (one level above the web root first, then the root; real env vars win) with a small built-in parser, no Composer. Never put credentials in `wp-config.php`; add new settings to both `.env.example` and `wp-config.php`. Without `.env` the site answers 503 "Site not configured".

PHP comes from Laravel Herd (`~/Library/Application Support/Herd/bin/php`). WP-CLI and the `mysql` client are not installed.

Never edit WordPress core (`wp-admin/`, `wp-includes/`, root `wp-*.php`) or the stock `twentytwentyfive` theme. All custom work lives in the two packages below.

## Architecture: theme + companion plugin

- `wp-content/themes/nowayno/` is a block theme that handles **presentation only**: `theme.json` (design system), `templates/`, `parts/`, `patterns/`, `assets/`.
- `wp-content/plugins/nowayno-core/` holds the **content model and data-driven blocks**. Keep content here so it survives a theme change.
  - CPTs `nwn_release` (public, archive at `/musica/`), `nwn_event`, `nwn_member`, `nwn_video`. Meta keys are prefixed `nwn_` and registered with `show_in_rest` in `includes/meta.php`. They are edited in the editor sidebar panel built in `src/editor/index.js`.
  - Dynamic blocks in `src/{featured-release,events,videos,brand-logo}/` (`block.json` + `render.php`; the editor previews via ServerSideRender). The front-end JS uses the Interactivity API (`view.js`, `viewScriptModule`).
  - View models in `includes/data.php` (`get_release_data()` etc.). Templates render these arrays, not raw meta.
  - The block bindings source `nowayno/release` (PHP in `includes/blocks.php`, JS mirror in `src/editor/index.js`) shows formatted release data (`meta-line` → "EP · 2026") in core blocks inside Query Loops. Members use `core/post-meta` bindings directly.
  - Query Loop ordering is forced in `includes/queries.php`: releases by `nwn_release_date` (undated ones kept, sorted last), members by `menu_order`, plus the release archive's main query.
- Link previews (Open Graph + Twitter Card) are printed by the plugin in `includes/social.php`. Image order: the shared page's featured image (for the homepage, the "Inicio" page's) → full brand logo → core site logo → featured release cover (homepage) → site icon. It steps aside when Yoast, Rank Math, AIOSEO or SEOPress is active.
- Empty sections hide themselves on the front end (`includes/sections.php`): a `<section>` group containing `nowayno/videos` is dropped when there are no videos with a valid YouTube link, and so is the header menu link to its anchor. Add more blocks via `hideable_section_blocks()`. Videos are YouTube links only, never uploaded files.
- The theme degrades without the plugin: `inc/compat.php` shows an admin notice.

Non-obvious constraints:
- The core Query Loop only lists post types where `is_post_type_viewable()` is true. That's why `nwn_member` is `publicly_queryable` (with no rewrite; single views redirect home). A Query Loop over a non-viewable CPT silently falls back to `post`.
- Templates and parts are static HTML and can't be translated. Every piece of text sits in a PHP pattern (`parts/header.html` → `patterns/header.php`, `templates/404.html` → `patterns/template-404.php`, …). Keep templates free of literal text.
- The homepage is a **page** (static front page) built from the `nowayno/page-home` pattern; `templates/front-page.html` just renders `post-content`. Sections are separate patterns (`section-*.php`) with translatable anchors (`_x( 'music', 'section anchor' )` → `#musica`). The header nav uses the same anchors.
- Official logo: never generate or recreate it. The `nowayno/brand-logo` block stores the uploaded artwork in the options `nowayno_logo_full` and `nowayno_logo_symbol`. When neither is set, it falls back to the site title.
- Brand colors and WCAG AA: red `#EA2423` only passes as small text on pure black (4.78:1), not on `#0D0D0D`/`#171717`. Buttons use **black** text on red (white on red is 4.40:1, which fails).
- Motion: hidden reveal states apply only under `html.nwn-ready`, which `assets/js/motion.js` adds. The inline head flag skips motion when `prefers-reduced-motion` is set. Never animate opacity on the hero title or cover (they are the LCP elements).
- `min-height` on padded full-screen sections needs `box-sizing: border-box`.

## Commands

```sh
# Plugin (blocks + editor script)
cd wp-content/plugins/nowayno-core
npm install
npm run build          # src/ → build/ (+ build/blocks-manifest.php); build/ must ship
npm run start          # watch
npm run lint:js        # ESLint flat config in eslint.config.cjs (@wordpress/* are externals)
npm run lint:css
```

The theme has no build step. Its per-block CSS in `assets/css/blocks/{namespace}-{block}.css` auto-loads only where that block renders (`inc/assets.php`).

Translations: the `.po` files are the source of truth: `themes/nowayno/languages/es_CO.po` (domain `nowayno`) and `plugins/nowayno-core/languages/nowayno-core-es_CO.po` (domain `nowayno-core`). The `.mo`, `.l10n.php` and JS `.json` files are generated from them (WP-CLI: `wp i18n make-mo|make-php|make-json`). Source strings are English. The block.json title and description strings use the `block title` / `block description` contexts, pattern headers use `Pattern title` / `Pattern description`.

Local preview without a database: WordPress Playground (`npx @wp-playground/cli server --mount=<theme>:/wordpress/wp-content/themes/nowayno --mount=<plugin>:/wordpress/wp-content/plugins/nowayno-core`). It runs on SQLite and ignores the repo's `wp-config.php`/`.env`.
