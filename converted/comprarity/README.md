# Companions Rarity

`comprarity.php` · **Category:** Companions · **Version:** 2.0.1 · **Author:** Iori, based on Mount Rarity by Red Yates

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Makes each mercenary camp companion available only on some days. Once a day the module rolls 1 to 100 for every active
companion; a roll above the companion's rarity makes it unavailable for that game day. In the camp an unavailable companion
cannot be hired, and is either hidden or listed as "unavailable today".

## Installing on Resurrection
1. Unzip `comprarity.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `comprarity.php` in `modules/` and this README in `docs/comprarity/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `comprarity` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'comprarity'` to `resurrection_bundled_modules()` and
   `'comprarity' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| showout | List the companions that are out today as "unavailable today" (off: hide them) | 0 |

Companion settings, on a "Companions Rarity" tab of each companion in the companion editor:

| Setting | Description | Default |
|---|---|---|
| rarity | Percentage chance of the companion being available each day (1 to 100) | 100 |
| unavailable | Is the companion unavailable today (set by the daily roll) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/comprarity/comprarity.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; the companion settings are read and written with the module's name given, so they are never mixed up with another module's.
- The camp reads the name, costs and description of every listed companion after the module has changed them. The original removed
  those keys with `unset()`, which stops the camp page with an error on PHP 8; they are now emptied (name and description) or set to 0 (costs).
- The module only changes the mercenary camp's list and hire. A staff member who uses "Take" in the companion editor
  gets the companion as it is, even when it is out of stock today.
- Hiring is refused for a companion that is out today. The hire link was only hidden in the original, so a hire page or form kept
  from earlier could still hire it, at the price the page showed. The camp now answers "That companion is not available today.
  Nothing was changed." and takes nothing. This is an addition of mine.

## Limits on Resurrection
- A companion that is out today is not listed at all (or is listed without a link); players who already have it keep it.
- The roll runs with the daily maintenance (`newday-runonce`, from `cron.php` or the web cron).

## Original
The unconverted module and its documentation: [`classic-lotgd/comprarity.php`](../../classic-lotgd/comprarity.php),
[`docs/modules/comprarity.md`](../../docs/modules/comprarity.md).
