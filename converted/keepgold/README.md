# Keep Money

`keepgold.php` · **Category:** Dragonkill · **Version:** 2.0.1 · **Author:** Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
At a dragon kill, before the game resets the account, it saves `howmuch` percent of the player's gold on hand (if
`gold` is on) and of their bank gold (if `bank` is on). After the reset it sets gold and bank to the saved amounts and
clears them. Both options are off by default, so nothing is kept until an admin turns them on.

## Installing on Resurrection
1. Unzip `keepgold.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `keepgold.php` in `modules/` and this README in `docs/keepgold/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `keepgold` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'keepgold'` to `resurrection_bundled_modules()` and
   `'keepgold' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| howmuch | Percent of gold kept after a dragon kill | int | 50 |
| gold | Keep gold on hand? | bool | 0 |
| bank | Keep gold in bank? | bool | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| gold | Saved gold (wiped right after the dragon kill) | hidden | 0 |
| bank | Saved bank gold (wiped right after the dragon kill) | hidden | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/keepgold/keepgold.zip>). Nothing else changed from the tested 2.0.
- Replaced the short open tag `<?` with `<?php` (doc Notes: with `short_open_tag` off the module did not load).
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast the `howmuch` setting, the player's gold and bank, and the saved prefs to integers (a `''` setting is a
  TypeError in PHP 8 arithmetic; `round()` returns a float).
- Gold on hand is kept at 0 or more (`max(0, ...)`): `gold` is unsigned and strict MariaDB refuses a negative value,
  which a negative `howmuch` would have stored. Bank gold is signed (debt), so it is unchanged: a player in debt keeps
  that share of the debt, as in the original.

## Limits on Resurrection
- As in the original, the `dragonkill` hook always overwrites gold and bank with the saved values (0 if an option is
  off), replacing any starting gold the game or another module set before it.

## Original
The unconverted module and its documentation: [`classic-lotgd/keepgold.php`](../../classic-lotgd/keepgold.php),
[`docs/modules/keepgold.md`](../../docs/modules/keepgold.md).
