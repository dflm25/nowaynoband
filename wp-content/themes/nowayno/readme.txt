=== No Way No ===
Contributors: nowayno
Requires at least: 6.8
Tested up to: 7.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Official block theme for the band No Way No: dark industrial, editorial, poster-like.

== Description ==

Presentation only. Releases, concerts, band members, videos and their blocks come from the
companion plugin "No Way No Core" (wp-content/plugins/nowayno-core), which must be active.

= Setup =

1. Activate the "No Way No Core" plugin, then this theme.
2. Upload the official logo: Appearance → Editor → Patterns → Header / Footer, select the
   "Brand logo" block. Header uses the circular symbol, footer the full logo. Use the original
   artwork only (transparent PNG; SVG needs an SVG-upload plugin). Set the favicon in
   Settings → General → Site Icon (circular symbol).
3. Create a page "Inicio", choose the "Homepage" pattern from the page-pattern picker
   (or insert it from Patterns → No Way No: Pages), and set it as the static front page in
   Settings → Reading.
4. Add content under Music, Concerts, Band and Videos. Mark one release
   "Featured on the homepage" (MUTACIÓN). Add photos to the gallery on the homepage.
5. Replace booking@example.com (homepage booking section and footer) and add the social links in the footer.

= Design system =

* Colors, fonts, sizes and spacing: theme.json (brand palette only; custom colors disabled).
* Fonts (self-hosted, OFL): Barlow Condensed (display), Inter (body), IBM Plex Mono (labels, dates).
* Block styles: Label, Marquee (paragraph); Outline (heading); Red line, Sound wave (separator);
  Monochrome (image); Editorial mosaic (gallery); Ghost (button); Poster frame (group);
  Discography, Line-up (post template).
* Motion respects prefers-reduced-motion and never hides content when JavaScript is off.

= Translations =

languages/es_CO.po is the source of truth. After editing it, regenerate with WP-CLI:
wp i18n make-mo languages && wp i18n make-php languages

== Credits ==

Barlow Condensed, Inter and IBM Plex Mono: SIL Open Font License 1.1 (assets/fonts/*/OFL.txt).
