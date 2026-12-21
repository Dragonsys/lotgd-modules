# Block Core Programs

`coreblocker.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** DaveS, idea by Daddlertl and Nightborn

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets an admin hide chosen core village locations from the village navigation without editing core files. For each
location switched on (Gardens, Curious Looking Rock, Gypsy, Hall of Fame, Stables, Bank, Hunter's Lodge, Daily News,
Inn, List of Players, FAQ, Mercenary Camp, PvP) its village link disappears. Links to the same pages from other places
are not affected.

## Installing on Resurrection
1. Unzip `coreblocker.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `coreblocker.php` in `modules/` and this README in `docs/coreblocker/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `coreblocker` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'coreblocker'` to `resurrection_bundled_modules()` and
   `'coreblocker' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| gardens | Block the Gardens? | 0 |
| rock | Block the Curious Looking Rock? | 0 |
| gypsy | Block the Gypsy? | 0 |
| hof | Block the Hall of Fame? | 0 |
| stables | Block the Stables? | 0 |
| bank | Block the Bank? | 0 |
| inn | Block the Inn? | 0 |
| list | Block the List of Players? | 0 |
| faq | Block the Faq? | 0 |
| lodge | Block the Hunter's Lodge? | 0 |
| news | Block the Daily News? | 0 |
| mercenarycamp | Block the Mercenary Camp? | 0 |
| pvp | Block pvp? | 0 |

All are `bool`.

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/coreblocker/coreblocker.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
- Only the village links are hidden; other pages that link to the same places still reach them, as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/coreblocker.php`](../../classic-lotgd/coreblocker.php),
[`docs/modules/coreblocker.md`](../../docs/modules/coreblocker.md).
