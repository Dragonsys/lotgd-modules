# RSS News Feeds Display Nav

`classic-lotgd/rss_nav.php` · **Category:** General · **Version:** 1.2 · **Author:** Eric Stevens, modified by Oliver Brendel
**Requires:** rss 1.2 (Oliver Brendel's modified RSS module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Adds an "RSS News Feeds" link to the village that opens a page explaining the game's RSS feeds and linking to them. Companion to the `rss` module.

## Resurrection compatibility
**Not planned for conversion.** It needs `rss`, which is not planned.

## What it does
- **Village**: under "Other", adds "RSS News Feeds" when the rss module's `show_on_about` setting is on.
- **Info page**: short explanation of RSS with a Google search link, then popup navs for each enabled feed in the rss module: Daily News (`do_news`), Who's Online (`do_online`), MoTD (`do_motd`). Each points to `runmodule.php?module=rss&feed=...`.

## Settings
None.

## Player preferences
None.

## Hooks
- `village` – adds the nav.

## Database & files
None. External link: a Google search for "rss information".

## Notes
- The `requires` entry is written as "description|version" instead of LotGD's "version|description", so the version check is against the text "Rss Module modified by Oliver Brendel". The repo's `rss.php` is version 1.1, but it has all the settings this module reads (`show_on_about`, `do_news`, `do_online`, `do_motd`).
- `villagenav()` is called without `require_once("lib/villagenav.php")`; it works only if something else already loaded that file.
- `rss_nav_xmlencode()` is never used.
- The "Login Page" branch for logged-out users is unreachable because the module does not allow anonymous access.
