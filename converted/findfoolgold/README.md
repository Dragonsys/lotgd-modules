# Find Fools Gold

`findfoolgold.php` · **Category:** Holidays|Forest Specials · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An April Fools' joke. On the day set in the settings, a forest search (and, less often, a village visit) tells the player they found a huge random amount of gold and gems. Continuing shows "Lirpa Loof! ;)" ("April Fool" backwards). Nothing is ever awarded.

## Installing on Resurrection
1. Copy `findfoolgold.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `findfoolgold` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'findfoolgold'` to `resurrection_bundled_modules()` and
   `'findfoolgold' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| foolsday | Day the joke appears (month-day, such as `4-1`) | 4-1 |

Preferences: none.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/findfoolgold/findfoolgold.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing tag.
- The day is now the `foolsday` setting (default April 1) instead of being fixed in the code. A setting that is not a month and a day never matches.
- The chance was worked out from the date on every draw (100 in the forest and 20 in the village on the day, else 0), which Resurrection refuses. The events are registered with those two plain numbers and a `collect-events` hook sets them to 0 on every other day. An event the administrator set to 0 stays off.
- The centred heading used the removed `<center>` tag. It is now a heading inside a `div` with the game's `rz-center` class.
- The random gold and gem amounts are cast to whole numbers before they are formatted.
- The `debug()` line with the date is kept.

## Limits on Resurrection
- The date check uses the server's date, not the game's date.
- The collect-events hook does not know which event type is being drawn, so the forest and village chances can only be switched off together, which is what the original did too.
- The Continue choice is a GET link, as the game's own random events use.

## Original
The unconverted module and its documentation: [`classic-lotgd/findfoolgold.php`](../../classic-lotgd/findfoolgold.php),
[`docs/modules/findfoolgold.md`](../../docs/modules/findfoolgold.md).
