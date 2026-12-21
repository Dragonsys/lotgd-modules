# Lightning Rod

`lightningrod.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Lightbringer, tweaked by Enderandrew

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A harsh forest event: lightning strikes the player's weapon, and what happens depends on the player's spirits for the
day. In Resurrected, Very Low or Low spirits the player dies and loses 5% of their experience; in Normal spirits they
survive but lose all remaining forest turns; in High spirits they survive with 5% of their hitpoints only if they were
above 95% health, otherwise they die; in Very High spirits they find level × 25–75 gold and lose one turn.

## Installing on Resurrection
1. Unzip `lightningrod.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `lightningrod.php` in `modules/`, the `lightningrod/` folder in `modules/` and this README in `docs/lightningrod/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lightningrod` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lightningrod'` to `resurrection_bundled_modules()` and
   `'lightningrod' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. No player preferences.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lightningrod/lightningrod.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- Removed the `<br>` from the author text (author text is shown escaped); it reads "Lightbringer, tweaked by Enderandrew".
- The red colour code before "Very Low", "Low", "High" and "Very High" was written `` `$Very `` inside double-quoted
  strings, so PHP read `$Very`, `$Low` and `$High` as (undefined) variables. On PHP 8 under Resurrection that warning
  is fatal; the `$` is now escaped. **Visible change:** the spirits word now shows in red as the author meant; in 1.1.2
  the word was swallowed (the text read "`` ` Low ``" or similar).
- The 5% experience loss is rounded to a whole number (`(int)round(...)`); the original stored a float in an integer
  column.
- The hitpoints left in High spirits and the gold found in Very High spirits are cast to integers.
- The turn lost in Very High spirits never takes turns below 0 (the `turns` column is unsigned on strict MariaDB).
- The support folder's `readme.txt` is copied unchanged.

## Limits on Resurrection
- None known. The event is very punishing (chance 100, death in most spirits); consider lowering its chance in the
  module's event settings. The news text's pronouns are wrong as in the original ("found only him charred remains").

## Original
The unconverted module and its documentation: [`classic-lotgd/lightningrod.php`](../../classic-lotgd/lightningrod.php),
[`classic-lotgd/lightningrod/`](../../classic-lotgd/lightningrod/),
[`docs/modules/lightningrod.md`](../../docs/modules/lightningrod.md).
