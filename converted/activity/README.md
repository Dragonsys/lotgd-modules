# Activity Core

`activity.php` · **Category:** General · **Version:** 2.0 · **Author:** Daniel Kalchev

**Conversion status:** 🚧 Converted - Not Tested (Resurrection v1.1.0)

## What it does
A core for other modules: it keeps an `activity` preference for each character (activity turns) and refills it to
`daily` (default 20) each day. With `systemnewday` on (the default) the refill happens once per game day for
everyone; otherwise on each player's own new day. A mount's `ac` value (which may be negative) is added on each new day.

## Installing on Resurrection
1. Copy `activity.php` into the game's `modules/` folder.
2. Resurrection only installs modules on its bundled list. Add `'activity'` to `resurrection_bundled_modules()` and
   `'activity' => '2.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`.
   A Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| daily | Activity turns per day | 20 |
| systemnewday | Give activity turns on the system new day only | Yes |

Player preference: `activity`, the current activity number (default 0).

Mount preference (`prefs-mounts`): `ac`, change to activity from owning this mount, applied at new day (default 0).

## Changes from the original
- Version raised from 1.00 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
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
The unconverted module and its documentation: [`modules/activity.php`](../../modules/activity.php),
[`docs/modules/activity.md`](../../docs/modules/activity.md).
