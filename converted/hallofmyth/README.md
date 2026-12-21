# Hall of Myths

`hallofmyth.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Zachery Delafosse

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event at a temple altar. The player may pray (more forest fights, 5–10% more experience, hitpoints set to
twice the maximum, or rarely all forest fights lost), offer all their gold (taken, multiplied by 1.2, or turned into
gems while keeping the gold), or sacrifice themselves (one in four get a randomly named 16–20 damage weapon and full
hitpoints, with a news line; the rest are left with 1 hitpoint and no forest fights). Running away does nothing.

## Installing on Resurrection
1. Unzip `hallofmyth.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `hallofmyth.php` in `modules/` and this README in `docs/hallofmyth/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `hallofmyth` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'hallofmyth'` to `resurrection_bundled_modules()` and
   `'hallofmyth' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/hallofmyth/hallofmyth.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- The blessed gold (gold × 1.2), the gems from the gold offering and the experience from praying are cast to integers
  after rounding (`round()` returns a float; a float stored in an integer field is a PHP 8 deprecation).
- When the sacrifice swaps the weapon, the old weapon's damage is taken off attack with a floor of 0 (`attack` is
  unsigned and strict MariaDB refuses a negative value). For any normal character attack already includes the weapon's
  damage, so nothing changes in play.

## Limits on Resurrection
- The event calls `page_header("Hall of Myths")` itself, as in 1.1.2; the forest has already started its page, so this
  only renames the page.
- After the last choice the event adds no links, so the game clears the event and shows the forest below it, as 1.1.2
  did.
- The balance notes in the module's documentation (a 16–20 damage weapon on a 25% roll; the gold-to-gems result keeps
  the gold) are kept as the author wrote them.

## Original
The unconverted module and its documentation: [`classic-lotgd/hallofmyth.php`](../../classic-lotgd/hallofmyth.php),
[`docs/modules/hallofmyth.md`](../../docs/modules/hallofmyth.md).
