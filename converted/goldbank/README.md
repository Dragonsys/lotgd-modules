# Displays Gold in Bank Stat

`goldbank.php` · **Category:** Stat Display · **Version:** 2.0.1 · **Author:** Frederic Hutow

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Shows the player's bank balance in brackets after their gold under Personal Info in the character stats, e.g.
`120 (5000)`. Nothing is added for dead players or for a bank balance of 0 or less.

## Installing on Resurrection
1. Unzip `goldbank.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `goldbank.php` in `modules/` and this README in `docs/goldbank/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `goldbank` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'goldbank'` to `resurrection_bundled_modules()` and
   `'goldbank' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/goldbank/goldbank.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.

## Limits on Resurrection
- Resurrection's character panel is drawn from the stats rows; check that the changed Gold row shows the bracketed
  balance there.

## Original
The unconverted module and its documentation: [`classic-lotgd/goldbank.php`](../../classic-lotgd/goldbank.php),
[`docs/modules/goldbank.md`](../../docs/modules/goldbank.md).
