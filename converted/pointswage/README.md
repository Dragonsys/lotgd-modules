# Points Wage

`pointswage.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Red Yates

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Pays staff (or anyone) a regular wage in donator points. Staff set a `wage` and an optional `reason` on a player's
module preferences in Accounts. A server-wide counter advances once per game day; every `period` game days (28 by
default) each player with a non-zero wage gets that many points added to their donation total and an in-game mail,
"You have received N donation points for <reason>." Only accounts with the Donation Editor flag may save anyone's
preferences for this module.

## Installing on Resurrection
1. Unzip `pointswage.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `pointswage.php` in `modules/` and this README in `docs/pointswage/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pointswage` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pointswage'` to `resurrection_bundled_modules()` and
   `'pointswage' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| period | How many game days between each payday | int | 28 |
| day | Day in period (the counter) | int | 0 |

| Preference | Description | Type | Default |
|---|---|---|---|
| wage | Donation Points Wage | int | 0 |
| reason | Reason For Wage | string (no type given; Resurrection reads it as a string) | wages |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pointswage/pointswage.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Removed the colour code from the author (`` `$Red Yates ``): Resurrection shows the author as plain escaped text.
- The `SELECT` and the `UPDATE` now bind their values (`?` placeholders) instead of pasting the account id and wage
  into the SQL; the id and wage are cast to integers.
- A negative wage can no longer push `donation` below 0: the update is `GREATEST(0, CAST(donation AS SIGNED) + ?)`.
  `donation` is unsigned and strict MariaDB refuses a negative value (which would stop the daily run); 1.1.2 on
  non-strict MySQL stored 0 in that case too.
- Cast `day` and `period` to integers before counting and comparing (module settings are strings).
- `superuser` is read with `?? 0` (the daily run has no signed-in player); `lib/systemmail.php` is required before
  `systemmail()` is used.

## Limits on Resurrection
- The `validatesettings` hook no longer fires on Resurrection (its registration is kept and is harmless), so the
  module's own settings (`period`, `day`) can be changed by any staff member who may edit module settings, not only
  Donation Editors. The `validateprefs` guard on players' wage preferences still works.
- The `newday-runonce` hook runs in Resurrection's daily maintenance, once per game day, inside a transaction.
- Negative wages are still paid (they subtract points, down to 0), as in the original.
- The pay notice is in-game mail (`systemmail()`); a player who chose email notices gets one through the game's own
  mail function, as with any system mail.

## Original
The unconverted module and its documentation: [`classic-lotgd/pointswage.php`](../../classic-lotgd/pointswage.php),
[`docs/modules/pointswage.md`](../../docs/modules/pointswage.md).
