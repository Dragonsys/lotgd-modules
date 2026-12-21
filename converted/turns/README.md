# Carry over turns

`turns.php` · **Category:** General · **Version:** 2.0.1 · **Author:** kickme

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Unused forest fights carry over to the next game day, up to a limit. Just before a new day the player's remaining
forest fights are saved; on the new day they are added to the fresh allotment with the message "You gain X forest
fights due to not using them yesterday!". The limit applies either to the number carried over (default, 200) or to the
total after carry-over.

## Installing on Resurrection
1. Unzip `turns.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `turns.php` in
   `modules/` and this README in `docs/turns/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `turns` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'turns'` to `resurrection_bundled_modules()` and
   `'turns' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| max | What the limit applies to: 0 the carried-over amount, 1 the total turns | 0 |
| amount | Maximum turns allowed | 200 |

| Preference | Description | Default |
|---|---|---|
| turns | Turns saved for carry-over (should be zero between days) | 0 |

## Changes from the original
- Version raised from 1.3.0 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/turns/turns.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard; dropped the closing `?>`.
- The `amount` setting, the game's turns setting, the saved turns and the player's turns are read as integers before
  arithmetic and comparisons (`''` in arithmetic is a TypeError on PHP 8).
- The player's forest fights are kept at 0 or more after the carry-over: a negative carry (from other modules'
  penalties, as the doc's Notes say) could otherwise go below 0, which strict MariaDB refuses in the unsigned `turns`
  column.

## Limits on Resurrection
- As in the original: in "Total" mode the module does nothing unless `amount` is above the game's forest fights per
  day, and with the default 200 players who skip days can bank many forest fights.
- It also carries turns over on a resurrection new day (Ramius), as 1.1.2's `newday-intercept` did.

## Original
The unconverted module and its documentation: [`classic-lotgd/turns.php`](../../classic-lotgd/turns.php),
[`docs/modules/turns.md`](../../docs/modules/turns.md).
