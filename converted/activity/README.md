# Activity Core

`activity.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Daniel Kalchev

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A core for other modules: it keeps an `activity` preference for each character (activity turns) and refills it to
`daily` (default 20) each day. With `systemnewday` on (the default) the refill happens once per game day for
everyone; otherwise on each player's own new day. A mount's `ac` value (which may be negative) is added on each new day.

## Installing on Resurrection
1. Copy `activity.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `activity` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'activity'` to `resurrection_bundled_modules()` and
   `'activity' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| daily | Activity turns per day | 20 |
| systemnewday | Give activity turns on the system new day only | Yes |

Player preference: `activity`, the current activity number (default 0).

Mount preference (`prefs-mounts`): `ac`, change to activity from owning this mount, applied at new day (default 0).

## Changes from the original
- Version raised from 1.00 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/activity/activity.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Behaviour fix:** with `systemnewday` on (the default) the `newday-runonce` hook refilled only the one player
  whose request happened to run it, so nobody else was ever refilled (listed as broken in the doc's Notes). On
  Resurrection that hook runs from the daily maintenance with no player signed in, where the old
  `set_module_pref()` would have failed. It now sets the `activity` preference of every character to `daily` with
  one bound query (inserting the preference where a character has none), and updates the copy cached for this request.
- The info entry `"vertxtloc">""` was a comparison, not an array entry; now `"vertxtloc"=>""`.

## Limits on Resurrection
- The refill in system-new-day mode now reaches every character, including ones that never had the preference; that is
  what the setting describes, but it differs from what 1.1.2 actually did.

## Original
The unconverted module and its documentation: [`classic-lotgd/activity.php`](../../classic-lotgd/activity.php),
[`docs/modules/activity.md`](../../docs/modules/activity.md).
