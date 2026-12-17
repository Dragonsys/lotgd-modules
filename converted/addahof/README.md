# Add-A-HoF

`addahof.php` · **Category:** Administrative · **Version:** 4.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the admin add up to eight pages to the Hall of Fame without writing code. Each page ranks the players by one
module preference: the admin names the module, the preference, the page's title, the column heading and the text of the
Hall of Fame link. A page lists the players whose stored value is above 0, highest first, a configurable number to a
page with page links.

## Installing on Resurrection
1. Copy `addahof.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `addahof` 4.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'addahof'` to `resurrection_bundled_modules()` and
   `'addahof' => '4.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
For each page 1 to 8: `hofN` (title of the page), `hofmodN` (the module's name, without `.php`), `hofprefN` (the
preference to rank by), `hofdescN` (what the preference stands for, the column heading) and `hofnavN` (the link in the
Hall of Fame; empty means no page). Page 1 is set to the example "Hardest Workers" (`jobs` / `jobexp`); the others are
empty. `pp`: listings per page (40).

## Changes from the original
- Version raised from 3.01 to 4.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 4.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/addahof/addahof.zip>). Nothing else changed from the tested 4.0.
- Added the entry guard and removed the closing `?>`.
- **Settings declarations.** The `hofN` and `hofmodN` settings had no comma before `text`, so the form showed "text" as
  part of the label (the doc's Notes). All 40 text settings now have the comma.
- **Nothing unsafe reaches a query.** The module and preference names were written unquoted into the SQL text. They are
  now bound values (`modulename = ? AND setting = ?`), and before a page is drawn the module name must be a plain module
  name (a letter, then letters, digits or underscore, up to 64) and the preference a plain name (letters, digits,
  underscore, up to 64); otherwise the page says "This Hall of Fame page is not set up" and runs no query. The page
  number and size are bound `LIMIT ?,?` values; the `type` must be a single digit 1 to 8 (it is also checked as text, so
  an array or "1 OR 1" is refused); a page number below 1 or text is read as page 1, and a page size below 1 as 1.
- **Escaping.** The column heading was written into the HTML as it came from the settings; the title, heading and link
  text are now printed as text (colour codes still work), and a lone backtick at the end of one is dropped (the game's
  text encoder stops on it).
- **Rows.** The total counts only preferences that belong to an existing account (it counted all of them, and the loop
  then read a missing row, fatal on PHP 8); ties are ordered by account number; an empty page shows a "None" row (the
  original defined the text but never used it). The page links use whole-number arithmetic.
- The table lost its `bgcolor` (refused by the Content Security Policy) and uses `resurrection_presentation('grid-fit')`.
  The page loads `lib/villagenav.php` itself, and a request that is not a Hall of Fame page (the original printed
  nothing but a footer, with no header) gets the same "not set up" page.

## Limits on Resurrection
- The two hint lines the original puts above the module and preference fields ("You need the actual name of the module without the php here", "You need the preference from the code here") are not shown on Resurrection's module settings page; the labels name what each field takes.
- The module and preference names are not checked against the installed modules: a name that does not exist gives an
  empty page ("None").
- The preference must be a number above 0 to be listed (as in the original); text values are ignored.

## Original
The unconverted module and its documentation: [`modules/addahof.php`](../../modules/addahof.php),
[`docs/modules/addahof.md`](../../docs/modules/addahof.md).
