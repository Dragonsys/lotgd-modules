# Homepagenotifier

`homepagenotifier.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds an announcement and, optionally, three "top player" lines to the login (home) page. With the stats on it shows
the player with the most dragon kills, the player with the most gold (in hand plus in the bank) and the player with
the most gems in hand; locked accounts and staff hidden from the leaderboard are left out. After the stats it prints
the admin's own text, if one is set. Colour codes and HTML are allowed in the text.

## Installing on Resurrection
1. Unzip `homepagenotifier.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `homepagenotifier.php` in `modules/` and this README in `docs/homepagenotifier/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `homepagenotifier` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'homepagenotifier'` to `resurrection_bundled_modules()` and
   `'homepagenotifier' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| hometext | The text shown on the login page (empty shows none); end a line with a backtick and the letter n for a line break | empty |
| showstats | Show the most-dragon-kills, richest and most-gems players | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/homepagenotifier/homepagenotifier.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php`, added the entry guard and removed the closing `?>`.
- **SQL:** the three queries wrote a `WHERE` clause held in a variable into the SQL text; the clause is now written out
  in each query and the leaderboard-hiding mask is a bound parameter (`db_query_cached()` takes the values).
- Each stats line is printed only when its query found a player (with no eligible account the original read a key of
  `false`, a PHP 8 warning).
- `hometext` is a `textarea` setting, which holds up to 4096 characters; a `text` setting holds only 255.
- Reworded the settings note about line breaks so it no longer contains a lone backtick, and wrote "HTML" in capitals.
- Removed an unused `global $session`.

## Limits on Resurrection
- HTML in the text is still passed through, but the game's Content Security Policy blocks inline style, scripts,
  event attributes and anything loaded from another site, so such parts of the text do not work.
- The stats are only cached when the game's data cache (`usedatacache`) is on, for 15 minutes, as in the original;
  the module never clears them.
- The install and uninstall messages ("Notifier Module - Installed") are kept.
- The module sets `override_forced_nav` although it has no page of its own (harmless, as in the original).

## Original
The unconverted module and its documentation: [`classic-lotgd/homepagenotifier.php`](../../classic-lotgd/homepagenotifier.php),
[`docs/modules/homepagenotifier.md`](../../docs/modules/homepagenotifier.md).
