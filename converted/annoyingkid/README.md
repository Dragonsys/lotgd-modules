# Annoying Kid

`annoyingkid.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Eric, edited by Zach, SUPER IDIOT!

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A one-page joke event in the forest: a warrior shoves a whining kid, and the player either picks up a dropped gem or
is knocked into a ditch. With `gemsgain`% chance (default 45) the player gains 1 gem; otherwise they lose 1 forest
turn, if they have any.

## Installing on Resurrection
1. Copy `annoyingkid.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `annoyingkid` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'annoyingkid'` to `resurrection_bundled_modules()` and
   `'annoyingkid' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| gemsgain | Chance to gain a gem (otherwise lose a turn), 0-100 | range 0-100 | 45 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/annoyingkid/annoyingkid.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- Cast `gemsgain` to an integer before comparing it with the roll.
- The turn loss was already guarded (`turns > 0`), so `turns` never goes below 0.

## Limits on Resurrection
- The `travel` event (weight 20) never fires: it belongs to the Cities module, which Resurrection does not have. Its
  registration is kept because it is harmless.
- The forest event keeps its weight of 100, as common as the most common forest events.

## Original
The unconverted module and its documentation: [`classic-lotgd/annoyingkid.php`](../../classic-lotgd/annoyingkid.php),
[`docs/modules/annoyingkid.md`](../../docs/modules/annoyingkid.md).
