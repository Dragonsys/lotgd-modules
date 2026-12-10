# Garden of Honor

`midgargarden.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Gilwen

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small decorative village location. A "Garden of Honor" link in the village's fight section leads through an
entrance to the garden, where players can read a "white rock" inscription honouring the village chief, or sit on the
benches, which hold a 30-line commentary area (section `midgargarden`). The rock text ends with the placeholder
"Enter name of village chief", which the readme (`midgargarden/gardenofhonor.txt`) says admins should edit in the
source.

## Installing on Resurrection
1. Copy `midgargarden.php` and the `midgargarden/` folder into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `midgargarden` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'midgargarden'` to `resurrection_bundled_modules()` and
   `'midgargarden' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| midgargardenloc | Where do the gardens appear? (village name) | the game's village name |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/midgargarden/midgargarden.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Translated the German settings title and label to English ("Midgar Gardens - Settings", "Where do the gardens
  appear? (village name)"); the originals also had mis-encoded umlauts.
- `midgargardenloc` was type `location` (a select of the Cities module's places), which Resurrection does not save
  (the module could not be configured); it is now `text`, holding the village name, with the same default.
- Removed `require_once("common.php")` from the top of the file (the game has already loaded it; loading it again from
  the upgrade command would be wrong).
- The `changesetting` hook's `setting`, `old` and `new` keys are read with `?? ''`.
- The `` `9 `` colour code on the garden's "light blue forget-me-nots" is not a colour in 1.1.2 or Resurrection and
  printed as text; it is now `` `! `` (light blue).

## Limits on Resurrection
- The `newday` hook is registered but the module does nothing with it (as in the original); harmless, kept.
- The rock still reads "Enter name of village chief" until you edit that line in `midgargarden_run()`.
- The commentary section is not added to the Moderation list (no `moderate` hook, as in the original).
- The module reads an undeclared pref `looktoday` it never uses (as in the original); it reads back empty, harmlessly.

## Original
The unconverted module and its documentation: [`modules/midgargarden.php`](../../modules/midgargarden.php),
[`modules/midgargarden/`](../../modules/midgargarden/), [`docs/modules/midgargarden.md`](../../docs/modules/midgargarden.md).
