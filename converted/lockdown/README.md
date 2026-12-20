# Lockdown

`lockdown.php` · **Category:** Administrative · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A prank or punishment tool. Staff set the `lockdown` (permanent) or `templock` (until the next new day) preference on a
player in Accounts; while either is on, the player is killed and sent to the Shades whenever they enter the village,
open a staff page or reach the end of a bio. `templock` is cleared at the player's next new day.

## Installing on Resurrection
1. Unzip `lockdown.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `lockdown.php` in `modules/` and this README in `docs/lockdown/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lockdown` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lockdown'` to `resurrection_bundled_modules()` and
   `'lockdown' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| lockdown | Is this user on lockdown? | bool | 0 |
| templock | Is this user temporarily locked down | bool | 0 |
| count | This user has been locked down this many times | int | 0 |

## Changes from the original
- Version raised from 0.16 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lockdown/lockdown.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard and dropped the closing `?>`.
- Cast the `count` preference to an integer before incrementing it (incrementing `''` is deprecated in PHP 8.3+).
- **Behaviour change (bug fix):** `$sesssion['user']['alive'] = false` was a typo, so the player was never set dead;
  `shades.php` sends a living player back to the village, which redirected to the Shades again, an endless redirect
  loop. It now sets `$session['user']['alive'] = false`, so a locked-down player really ends up dead in the Shades
  (as the module's description intends).
- **Behaviour change (bug fix):** the `count` increment came after `redirect()`, which exits, so it never ran. It now
  runs before the redirect, so `count` really counts lockdowns.

## Limits on Resurrection
- On Resurrection the `superuser` hook fires on every staff page while the staff shell builds its navigation, so a
  locked-down staff member is sent to the Shades from any staff page, not only the Grotto.
- `lockdown_run()` is empty (as in the original); the module has no page of its own.

## Original
The unconverted module and its documentation: [`classic-lotgd/lockdown.php`](../../classic-lotgd/lockdown.php),
[`docs/modules/lockdown.md`](../../docs/modules/lockdown.md).
