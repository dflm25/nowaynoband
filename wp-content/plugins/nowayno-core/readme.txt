=== No Way No Core ===
Requires at least: 6.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Content model and blocks for the No Way No website.

== Description ==

* Post types: Releases (public, /musica/{slug}), Concerts, Band members, Videos.
  Fields are edited in the editor sidebar panel "Details".
* Blocks (category "No Way No"): Featured release, Concerts, Music videos, Brand logo.
* Block bindings source "nowayno/release" (keys: meta-line, type, year) for core blocks in Query Loops.
* Videos use a privacy-friendly lite embed: YouTube loads only after the visitor presses play.

== Development ==

npm install
npm run build     # compiles src/ into build/ (commit/deploy build/, not node_modules/)
npm run start     # watch mode
npm run lint:js && npm run lint:css
npm run plugin-zip

Translations: languages/nowayno-core-es_CO.po is the source of truth. Regenerate with
wp i18n make-mo languages && wp i18n make-php languages && wp i18n make-json languages --no-purge
