# The Graveyard Clock

`graveclock.php` · **Category:** Graveyard · **Version:** 2.0.1 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows dead players, in the graveyard description, how long it is until the next game day, using the `newDayStr`
text (for example "A sinister demon hangs upon the door, chanting that the new day and freedom is in 5h, 12m, 03s
(real time)"). Each player can turn it off with a preference.

## Installing on Resurrection
1. Copy `graveclock.php` and the `graveclock/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `graveclock` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'graveclock'` to `resurrection_bundled_modules()` and
   `'graveclock' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| newDay | Show the time till new day? | bool | Yes |
| newDayStr | Text, with `%s` where the time goes | string | `` `@A sinister demon hangs upon the door, chanting that the new day and freedom is in `$%s `` |

| Preference | Description | Type | Default |
|---|---|---|---|
| showTime | See the time till the next new day in the Graveyard | bool | Yes |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/graveclock/graveclock.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- **Behaviour change (bug fix):** the hook read the preference `showTime`, but the module declares `user_showTime`,
  so the clock never showed and the module did nothing. It now reads the declared preference (named `showTime` again since the options page, see below), so the clock shows in the
  graveyard for every player who has not turned it off.
- The `graveclock/` folder holds only the original `readme.txt`, copied unchanged.
- **Player options page.** Resurrection's Preferences page refuses every module preference a player posts, so while
  this module was active nobody could save Preferences. The player preference lost its `user_` prefix
  (`user_showTime` → `showTime`) and moved to the module's own page, `runmodule.php?module=graveclock&op=options`: a POST form with a one-use
  action token, linked as "Graveyard clock" under "Module Options" on Preferences. Installing or reinstalling the module
  moves each player's stored value to the new name.

## Limits on Resurrection
- As in the original, the `newDay` setting is never read; use the player preference to hide the clock.
- The time is printed with `date()` on the next new day's timestamp counted from today's midnight, as the core's own
  About page does, so it reads as hours, minutes and seconds left (the time to the next game day is always under a day).

## Original
The unconverted module and its documentation: [`classic-lotgd/graveclock.php`](../../classic-lotgd/graveclock.php),
[`classic-lotgd/graveclock/`](../../classic-lotgd/graveclock/), [`docs/modules/graveclock.md`](../../docs/modules/graveclock.md).
