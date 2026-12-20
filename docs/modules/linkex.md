# Link Exchange

`classic-lotgd/linkex.php` · **Category:** Administrative · **Version:** 1.5 · **Author:** Rolland
**Requires:** None
**Source:** Link Exchange0.zip from dragonprime-reborn.ca

## Summary
A simple page listing up to ten partner websites (name, description, optional banner), linked from the login page, villages and/or the Shades.

## Resurrection compatibility
**Works on Resurrection v1.1.0, with one part lost.** Partner banner images from other sites are blocked by the Content Security Policy; the links work. The host can lift that block by turning the page security policy off (the `csp_mode` setting), but the policy is on by default. Details: Banner URLs are admin-entered external images (docs: banner1-10, showbN). Core sends `img-src 'self'` (src/Http/SecurityHeaders.php:19). Text links and descriptions are unaffected; banners hosted on the game's own server would still show. (Core file paths are in the Resurrection v1.1.0 source.)

## What it does
- Optional "Link Exchange" nav on the home page, in villages and in the Shades, each under a configurable nav heading.
- The page shows every link whose `showN` is on: site name as a link opening in a new window, description, and banner image if `showbN` is on. The return nav matches where it was opened from (login page, village, shades).
- Readable without logging in (`allowanonymous`).

## Settings
| Setting | Description | Default |
|---|---|---|
| home | Display nav on homepage | 0 |
| homenav | Nav section header on homepage | Other Info |
| village | Display nav in villages | 0 |
| villagenav | Nav section header in villages | Other |
| shades | Display nav in shades | 0 |
| shadesnav | Nav section header in shades | Other Info |
| show1 … show10 | Display link N | 0 |
| showb1 … showb10 | Display banner with link N | 0 |
| title1 … title10 | Website name | (empty) |
| url1 … url10 | Website URL | (empty) |
| banner1 … banner10 | Banner image URL | (empty) |
| desc1 … desc10 | Short description of site | (empty) |

## Player preferences
None.

## Hooks
- `footer-home`, `village`, `shades` – the Link Exchange nav when enabled.

## Database & files
None. Displays external URLs and banner images set by the admin.

## Notes
- Titles, URLs and descriptions are output as raw HTML (admin-entered, so this is intentional, but anything typed there is trusted). They are also passed through `output()` as the format string, so a `%` in a description can break the line.
- Opening the page with any other `op` (or anonymously with `op=village`) gives a page without a sensible return nav.
