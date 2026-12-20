# Death

`death.php` · **Category:** Event · **Version:** 2.0.1 · **Author:** Night

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A random event in the forest, the village and the gardens (chance 50 each). One of two gruesome texts is shown; either
way the player's hitpoints are set to 0, they lose 15% of their experience, a news line describes the death, and a
"The Graveyard" link is added.

## Installing on Resurrection
1. Copy `death.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `death` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'death'` to `resurrection_bundled_modules()` and
   `'death' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/death/death.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- The 15% experience loss is rounded to an integer (`(int)round(...)`): `experience * 0.85` is a float. Experience
  stays at 0 or more (unsigned column).

## Limits on Resurrection
- The `travel` event hook is kept registered but never fires (it belongs to the Cities module, which Resurrection does
  not have). Harmless.
- As in the original, the player is never marked dead (`alive` stays true): they are left alive at 0 HP. Resurrection's
  `graveyard.php` sends a living player back to the village, so "The Graveyard" link leads there, and a forest search
  at 0 HP is refused in the game's frame ("Forest unavailable") until the player heals. Gold is not lost.
- The experience loss happens on village and gardens visits too, with chance 50; consider lowering the event chances.

## Original
The unconverted module and its documentation: [`classic-lotgd/death.php`](../../classic-lotgd/death.php),
[`docs/modules/death.md`](../../docs/modules/death.md).
