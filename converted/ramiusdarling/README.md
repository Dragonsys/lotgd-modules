# Ramius' Darling

`ramiusdarling.php` · **Category:** Graveyard · **Version:** 2.0.1 · **Author:** Twilight

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Puts a gravestone in the Land of the Shades (the graveyard's main page) and on the Rock: it names the player who has been brought back by the god of the dead the most times, with the number of
resurrections, and gives that player the title "Ramius' Darling". The title uses the game's setting for the death overlord's name.
The module was translated from German. The original's German support notes carry personal e-mail addresses, so they are not staged.

## Installing on Resurrection
1. Copy `ramiusdarling.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ramiusdarling` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ramiusdarling'` to `resurrection_bundled_modules()` and
   `'ramiusdarling' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.00 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ramiusdarling/ramiusdarling.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.00 to 2.0 when it is shipped, the download link kept as the game's "core_module" marker, and "Converted by Eric Baugh" added to the author.
- Added the entry guard; dropped the closing `?>`; removed the leftover debug output of the query and the unused `require_once` lines.
- **Translated from German into English:** the gravestone text and the title. The file is saved as UTF-8 (the original was Latin-1). The module name "Ramius' Darling" stays. The colour code in the author's name is gone.
- The title no longer has the god's name written into it: it follows the game's death overlord setting, with the possessive made correct for a name that ends in "s".
- The query uses a bound value and skips locked accounts and the staff the game's leaderboards hide (the original would have named a hidden staff account or a banned player). A tie goes to the older account.
- When nobody has been resurrected yet, nothing is printed (the original showed a gravestone for a player with zero resurrections).

## Limits on Resurrection
- Resurrections are counted by the game's own resurrection by the god of the dead. A player brought back by another module (for instance an escape from the Land of the Shades) does not add to the count.
- The player's own title is not changed; the module only shows the gravestone.

## Original
The unconverted module and its documentation: [`classic-lotgd/ramiusdarling.php`](../../classic-lotgd/ramiusdarling.php),
[`docs/modules/ramiusdarling.md`](../../docs/modules/ramiusdarling.md).
