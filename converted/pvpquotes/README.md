# PvP Quotes

`pvpquotes.php` · **Category:** PVP · **Version:** 2.0.1 · **Author:** Oliver Brendel inspired by XChrisX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets players write taunts for attackers who lose to them. Each player can enter quotes, separated by `;`, in their
preferences. When an attacker loses a PvP fight, one random quote from the defender's "defeat" list is shown: "The
last words you hear are: "<quote>"". Bold, italic and centre codes are stripped. The "win" quotes are read but never
shown (that output is commented out in the original).

## Installing on Resurrection
1. Unzip `pvpquotes.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `pvpquotes.php` in `modules/` and this README in `docs/pvpquotes/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pvpquotes` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pvpquotes'` to `resurrection_bundled_modules()` and
   `'pvpquotes' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Player preferences:

| Preference | Description | Default |
|---|---|---|
| user_win | Quotes shown to the enemy when you attack and defeat them (separated by `;`); never shown | (empty) |
| user_defeat | Quotes shown to the enemy when they attack you and you defeat them (separated by `;`) | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pvpquotes/pvpquotes.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The stored quotes are cast to text before `stripslashes()` (an unset preference is `null`, which PHP 8.4 reports as
  deprecated, fatal on Resurrection).
- The defender's id is read with `?? 0` and cast to an integer, and the chosen quote with `?? ""`.

## Limits on Resurrection
- The quote is player text shown to another player through `output_notl()`: colour codes work, HTML is escaped.
- Test in a live game: give a character a "defeat" quote in Preferences, then attack it in PvP with a weaker character
  and lose; the quote shows on the defeat page.

## Original
The unconverted module and its documentation: [`classic-lotgd/pvpquotes.php`](../../classic-lotgd/pvpquotes.php),
[`docs/modules/pvpquotes.md`](../../docs/modules/pvpquotes.md).
