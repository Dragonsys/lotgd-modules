# Gift for a Date

`gforadate.php` · **Category:** General · **Version:** 2.0.1 · **Author:** CortalUX

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives every player a gift of gems at their first new day within 24 hours after a date the administrator chooses, with
a reason the administrator writes. The number of players who get it can be limited. It also gives every player the
gift once on 10 May each year (the author's birthday); that is built into the code.

## Installing on Resurrection
1. Unzip `gforadate.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gforadate.php` in `modules/`, the `gforadate/` folder in `modules/` and this README in `docs/gforadate/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gforadate` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gforadate'` to `resurrection_bundled_modules()` and
   `'gforadate' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| gems | Gems in the reward (at least 1 is given) | 3 |
| maxUser | Maximum number of players to get the reward (0 = unlimited) | 0 |
| date | Start of the 24-hour gift window, as `YYYY-MM-DD HH:MM:SS` | today 00:00:00 (when the settings are first read) |
| count | Players so far (view only) | 0 |
| reason | The reason for the reward | `` `@Because!! `` |

| Preference | Description | Default |
|---|---|---|
| reward | Got the gem reward | No |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gforadate/gforadate.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The `date` setting used the `dayrange` type (a date picker), which Resurrection refuses, so the module could not be
  configured. It is now a text setting of up to 19 characters; type the date as `YYYY-MM-DD HH:MM:SS`
  (for example `2026-12-24 00:00:00`). A date that cannot be read gives no gift window.
- Settings and the preference are read as integers before they are compared or added (`''` and `null` compare
  differently on PHP 8, and `''` in arithmetic is a TypeError).
- **Behaviour change (bug fix):** the `maxUser` limit only worked for 0 or 1; any other value (such as 10) meant nobody
  got the gift (listed in the doc's Notes). The limit now works for any positive number. A negative value still gives
  no gift, as before.

## Limits on Resurrection
- As in the original: the 10 May gift cannot be switched off without editing the code; `count` is raised even for a
  player who already had the gift; and any new day outside the window resets `count` for everyone and the player's
  `reward` flag.
- The `gforadate/readme.txt` file is the author's original readme, kept unchanged; its installation steps are for
  1.1.x (use the steps above instead).

## Original
The unconverted module and its documentation: [`classic-lotgd/gforadate.php`](../../classic-lotgd/gforadate.php),
[`classic-lotgd/gforadate/`](../../classic-lotgd/gforadate/), [`docs/modules/gforadate.md`](../../docs/modules/gforadate.md).
