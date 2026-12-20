# Random Quotes

`classic-lotgd/quotes.php` · **Category:** General · **Version:** 1.8.1 · **Author:** CortalUX, edited by Kickme
**Requires:** None (optional: emoticons)
**Source:** quotes0.zip from dragonprime-reborn.ca

## Summary
Shows a random quote in the page header or footer, with a quote editor and a way for staff to "quote" lines straight from commentary. The module bypasses forced navigation and its run page has no permission checks, which makes it exploitable by any logged-in player; do not enable it unpatched.

## What it does
- **Display**: a random stored quote ("Quote: ... - Author") is printed in the footer (`footer`, default on) and/or header (`header`), on every page (`epage`) or only in the village, Shades and home page. Players can turn it off with `user_squotes`. Emoticon codes are turned into images if the `emoticons` module is active.
- **Editor** (Grotto > Editors > Quote Editor, for `SU_EDIT_USERS`; also a "[Quote Editor]" link under the quote for them and for players with the `canadd` pref): list all quotes, add (popup), edit, delete one, or tick several and delete.
- **Quote from commentary**: for staff/`canadd` players a small icon (speech bubble or "Q", per `check_img`) appears before each commentary line; clicking it opens a popup to save that line as a quote.
- **Commentary overview** (`op=clist`): a copy of the core moderation view that shows commentary from every section (or a chosen `area`) with checkboxes to turn selected comments into quotes, plus section navs (village, grotto, shades, inn, MotD, clan halls, ...).
- Quotes are stored as one long string in the `quotes` module setting, separated by `|@&@|` (entries) and `|@^@|` (author/quote).
- Images `images/quotes.png` / `images/quotes.gif` are referenced but not included in this archive.

## Settings
| Setting | Description | Default |
|---|---|---|
| footer | Show on the footer of pages | 1 |
| header | Show on the header of pages | 0 |
| epage | Show on every page | 1 |
| index | Show on the index page (if not every page) | 1 |
| village | Show in the village (if not every page) | 1 |
| shades | Show in the Shades (if not every page) | 1 |
| quotes | Stored quotes (view only) | (empty) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| canadd | Can this user add quotes | 0 |
| user_squotes | Show random quotes | 1 |
| check_img | Quote icon: speech bubble (.gif), Q (.png), or none | 1 |

## Hooks
- `everyfooter`, `shades`, `village`, `footer-home`: footer quote.
- `everyheader`, `header-shades`, `header-village`, `header-home`: header quote.
- `superuser`: Quote Editor link.
- `viewcommentary`: adds the "quote this" icon for staff.
- `checkuserpref`: shows the prefs only to staff/`canadd` players.

## Database & files
No tables of its own (quotes in a module setting). Reads `commentary`, `accounts`, `clans`; its copied commentary view also randomly purges expired commentary like core does.

## Notes
- **Security (critical):** `override_forced_nav` is true and `quotes_run()` checks no permissions, so any logged-in player can open any op directly:
  - `op=clist&area=...` puts `area` unescaped into the commentary SQL (`WHERE section='$section'`): SQL injection. The default call even passes `"' or '1'='1"` to list all sections.
  - The same view lets any player read every commentary section, including the Grotto and all clan halls.
  - `op=commentquote` puts the POSTed `comment[]` keys unquoted into `WHERE commentid=$s`: SQL injection.
  - `op=save` / `esave` / `delete` / `multidelete` let anyone add, change or wipe quotes. Quote text is rendered with HTML allowed (`appoencode(..., true)` after `html_entity_decode`), so a player can store script that runs on every page for every user (stored XSS).
- In `csave` stage 1 the author is read from POST `author` while the form field is `qauth`, and the saved author uses an undefined `$quath`, so quotes saved from commentary have no author.
- `addnav()` in the `viewcommentary` hook is called with only a URL (a nav header), and `$name` there is undefined.
