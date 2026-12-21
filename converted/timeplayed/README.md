# Time Played Counter

`timeplayed.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds an "Estimated Time Played" row to every bio. On each page a signed-in player loads, the module adds the seconds
since that player's last page to a counter when the gap is shorter than the login timeout, and counts the hit. The
estimate multiplies the player's total page loads by the average time between counted hits (10 seconds per hit until
there are 100 counted hits) and adds the time counted. Players with few counted hits but many page loads show "Too
little data to build estimate."

## Installing on Resurrection
1. Unzip `timeplayed.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `timeplayed.php` in `modules/` and this README in `docs/timeplayed/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `timeplayed` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'timeplayed'` to `resurrection_bundled_modules()` and
   `'timeplayed' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. Player preferences (staff see them on the Accounts editor's module page): `countedtime` (seconds counted),
`countedhits` (hits counted), `lastcountedhit` (view only: time of the last hit).

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/timeplayed/timeplayed.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Missing preferences.** The `everyhit-loggedin` hook read `$prefs['lastcountedhit']`, `['countedtime']` and
  `['countedhits']` from the list of stored preferences, which has no entry for a player's first hit (fatal on PHP 8).
  They are read with a default of 0 and cast to numbers; a missing, zero, text or future last-hit time counts nothing
  and is replaced by the current time. The preferences are read and written with the module name given.
- `countedtime` was declared `float`, which Resurrection does not save from the settings and preference pages; it is
  now a whole number of seconds (`int`), which is what the module stores.
- In the bio, the page-hit count of the viewed player is read with a bound parameter and a player that no longer exists
  is handled; the time offset is added with `time() + seconds` instead of building a `strtotime("+N seconds")` string
  from a rounded float.

## Limits on Resurrection
- The module still writes up to three preferences on every page a signed-in player loads, as the original did.
- Hits in the same second as the last one are not counted.
- Staff editing their own counters on the Accounts editor's module page can get "This changed. Reload ... before acting" (a 409): their own page loads change the stored counters between the form and its save. Editing another player's counters is not affected.

## Original
The unconverted module and its documentation: [`classic-lotgd/timeplayed.php`](../../classic-lotgd/timeplayed.php),
[`docs/modules/timeplayed.md`](../../docs/modules/timeplayed.md).
