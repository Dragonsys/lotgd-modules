# Email String Creator

`esc.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A tool for megausers that makes one string of all players' e-mail addresses, separated by commas, to paste into a
mail program for a mass message. You choose the order (by account number, or random) and a limit (blank or 0 means
all). Each address appears once, even when several accounts share it, and blank addresses are left out.

## Installing on Resurrection
1. Copy `esc.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `esc` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'esc'` to `resurrection_bundled_modules()` and
   `'esc' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The tool appears as Email String Creator
   in the staff navigation for megausers.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/esc/esc.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The players' addresses are private. Only a megauser opens either page (a staff member with only some flags is
  refused). The list is made by a form (POST with a one-use token), never by a link, and the order and the limit are
  checked (anything else is refused).
- The list is shown once on a page that is not stored: it is not kept in the saved copy of the page that the game
  replays, and an answer sent twice shows no second list. A line in the game log records who made a list and how many
  addresses it held, never the addresses.
- The SQL (it sorted a `DISTINCT` list by a column that was not in it, which current MariaDB refuses) now groups by
  address and orders by each address's first account; the order, the random seed and the limit are bound values.
- Addresses are separated by a comma and a space, with no trailing comma; the debug line that printed the SQL is gone.

## Limits on Resurrection
- The module refuses to hand the list to anyone but a megauser by design; there is no setting to relax this.
- A very long list is one long line in the page; copy it with the mouse as the original expected.

## Original
The unconverted module and its documentation: [`classic-lotgd/esc.php`](../../classic-lotgd/esc.php),
[`docs/modules/esc.md`](../../docs/modules/esc.md).
