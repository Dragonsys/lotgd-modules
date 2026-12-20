# Thunder Storm

`thunderstorm.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event with no choices: the player is caught in a thunder storm and soaked to the bone. On a 1–6 roll they
may catch a cold (2 or 4, lasting `colddays` days) or the flu (3 or 5, lasting `fludays` days); on 1 or 6 nothing
happens. Each new day while ill, a cold costs `minloss` forest turns and the flu `maxloss`; both can apply at once,
and repeated storms add to the days left.

## Installing on Resurrection
1. Unzip `thunderstorm.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `thunderstorm.php` in `modules/` and this README in `docs/thunderstorm/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `thunderstorm` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'thunderstorm'` to `resurrection_bundled_modules()` and
   `'thunderstorm' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| minloss | range 1–10 | Turns lost per new day with a cold | 1 |
| maxloss | range 2–20 | Turns lost per new day with the flu | 3 |
| colddays | range 1–20 | How many days a cold lasts | 2 |
| fludays | range 1–20 | How many days the flu lasts | 4 |

| Preference | Type | Description | Default |
|---|---|---|---|
| hascold | bool | Has a cold (in fact counted alongside the days, never read) | 0 |
| cdaysleft | int | Days of cold left | 0 |
| hasflu | bool | Has the flu (in fact counted alongside the days, never read) | 0 |
| fdaysleft | int | Days of flu left | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/thunderstorm/thunderstorm.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed the closing `?>` at the end of the file.
- The settings and the days-left preferences are read as integers.
- The new-day turn loss now stops at 0 turns (`max(0, ...)`). The original could take turns below 0, which strict
  MariaDB refuses for the unsigned `turns` column (the page would die); non-strict MySQL stored 0, so play is the same.

## Limits on Resurrection
- `hascold` and `hasflu` are declared as `bool` but the module counts them up and down like the days left. They are
  never read, so this does nothing in play; on the Accounts page their checkbox may show a count as ticked.

## Original
The unconverted module and its documentation: [`classic-lotgd/thunderstorm.php`](../../classic-lotgd/thunderstorm.php),
[`docs/modules/thunderstorm.md`](../../docs/modules/thunderstorm.md).
