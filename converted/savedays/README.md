# Save Days

`savedays.php` · **Category:** General · **Version:** 2.0.1 · **Author:** ShinobiIceSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives players extra forest turns for game days they missed. Each system new day counts one more day for every
account; at the player's own new day they get a set number of turns for each day missed (not counting today), up to a
maximum. Players can opt out of the bonus.

## Installing on Resurrection
1. Unzip `savedays.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `savedays.php` in `modules/` and this README in `docs/savedays/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `savedays` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'savedays'` to `resurrection_bundled_modules()` and
   `'savedays' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| turns | Turns gained for each missed day | 10 |
| maxturns | Most turns gained at one new day | 50 |

| Preference | Description | Default |
|---|---|---|
| daysmissed | Days counted since the player's last new day | 0 |
| reject | Opt out of extra turns for missed days (set on the "Saved days" page under Preferences → Module Options) | No |

## Changes from the original
- Version raised from 1.00 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/savedays/savedays.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **One statement for every account.** The original's `newday-runonce` ran an UPDATE, then a SELECT whose subquery used
  the unprefixed table name `module_userprefs` (broken on servers with a table prefix), then one INSERT listing every
  account without a row (which can exceed `max_allowed_packet` on a big server). It is now a single
  `INSERT INTO <prefix>module_userprefs ... SELECT ... FROM <prefix>accounts ON DUPLICATE KEY UPDATE`, with the table
  names through `db_prefix()` and the values bound: an account without a row gets 1, every other account one more day
  (a stored value that is not a number restarts at 1 instead of stopping the new day on strict MariaDB).
- **Opting out no longer banks a bonus.** The original kept counting missed days for players who opted out and only
  reset the count for those who took the bonus, so a player who later opted back in got the capped bonus at once. The
  count is now reset at every new day, whether or not the player takes the bonus.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The preference lost its `user_` prefix
  (`user_reject` → `reject`) and moved to the module's own page, `runmodule.php?module=savedays&op=options`: a POST
  form with a one-use action token, linked as "Saved days" under "Module Options" on Preferences. Installing or
  reinstalling the module moves each player's stored value to the new name.
- Settings and preferences are read as integers with the module's name; turns gained are kept at 0 or more.

## Limits on Resurrection
- The count runs in the `newday-runonce` hook, which Resurrection runs once per game day inside its daily maintenance
  (in a transaction).
- New accounts get their first row at the next system new day, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/savedays.php`](../../classic-lotgd/savedays.php),
[`docs/modules/savedays.md`](../../docs/modules/savedays.md).
