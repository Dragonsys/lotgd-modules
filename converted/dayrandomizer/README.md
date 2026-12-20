# Day Randomizer

`dayrandomizer.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** DaveS

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Once each game day, with a chance the admin chooses (Never, 1 in 20, 1 in 10, 1 in 4, 1 in 2, Always), it sets the
game's "game days per real day" (`daysperday`) to a random value between `shortday` and `longday`; otherwise it sets it
back to `standardday`. Players see "A strange power causes the length of a day to change." at their new day while the
length differs from the usual one.

## Installing on Resurrection
1. Unzip `dayrandomizer.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dayrandomizer.php` in `modules/` and this README in `docs/dayrandomizer/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dayrandomizer` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dayrandomizer'` to `resurrection_bundled_modules()` and
   `'dayrandomizer' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| shortday | "Most number of days per day" (one end of the random range, 1–6) | 4 |
| longday | "Fewest number of days per day" (other end of the range, 1–6) | 4 |
| random | Chance of the day being randomized (enum: 100 Never, 20 Very Rare, 10 Rare, 4 Common, 2 Very Common, 1 Always) | 4 |
| standardday | Usual number of days per day (1–6) | 4 |

With the defaults (both ends 4) nothing ever changes; set `shortday` and `longday` to different values.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dayrandomizer/dayrandomizer.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- **Behaviour change:** the three day settings now run 1 to 6 instead of 1 to 12, and every value the module writes is
  held to 1–6. Resurrection's Game Settings page throws "Invalid game-day configuration." for any `daysperday` outside
  1–6, so a value of 7 to 12 would break that page. Added a note saying so to the settings.
- Cast the settings to integers before arithmetic, comparison and `e_rand()` (PHP 8: `''` in arithmetic is a TypeError).

## Limits on Resurrection
- The module writes the core `daysperday` setting directly, skipping the confirmation Resurrection's Game Settings
  page asks before changing it. Resurrection warns that a change "usually moves the game's date, so every player gets
  a new day at their next page". The same was true on 1.1.2, but Resurrection's daily maintenance and new day are
  stricter about the game date, so a changing day length is untested here: try it on a test server first and watch
  for extra or missed new days.
- The module overwrites `daysperday` every game day, so set the usual length here (`standardday`), not on the Game
  Settings page.
- The labels of `shortday` and `longday` are swapped relative to their names, as in the original; the order does not
  matter.

## Original
The unconverted module and its documentation: [`classic-lotgd/dayrandomizer.php`](../../classic-lotgd/dayrandomizer.php),
[`docs/modules/dayrandomizer.md`](../../docs/modules/dayrandomizer.md).
