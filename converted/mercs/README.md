# Mercenaries

`mercs.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Talisman

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event from the 1.1 core: a covered wagon full of mercenaries. For a number of gems (default 1) the player
hires one of seven mercenaries at random (Paladin, Blind Troll, Drunk Dwarf, Ranger, Elf Archer, Knight or Pikeman),
who fights at their side as a buff for 3 to 18 rounds. Hiring is limited per day (default 2). A player who agrees but
has too few gems is attacked and loses 9% of their hitpoints (never below 1).

## Installing on Resurrection
1. Unzip `mercs.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `mercs.php` in
   `modules/` and this README in `docs/mercs/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `mercs` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'mercs'` to `resurrection_bundled_modules()` and
   `'mercs' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Number of gems charged | int | 1 |
| dailyuses | How many can be bought in a day (0 = unlimited) | int | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| gotmerc | Mercenaries hired today | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/mercs/mercs.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The event chances were computed (`return (is_module_active('cities')?0:100);` for the forest, the reverse for
  travel), which Resurrection refuses at runtime. Resurrection has no Cities module, so the forest event is registered
  with the plain chance `"return 100;"` (what the original gave without Cities), and the travel event (0 without
  Cities, and travel events never fire here) is no longer registered.
- Settings and the pref are cast to integers (`get_module_setting()` returns text); the gem cost is at least 0, so
  the gem count cannot go negative.
- The hitpoint loss is a whole number (`round()` returned a float) and never negative (a player at 0 hitpoints lost
  -1, that is, gained one).
- `get_module_pref()`/`set_module_pref()` name the module.

## Limits on Resurrection
- None known. As in the original, hiring again replaces the current mercenary buff.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/mercs.php`](../../classic-lotgd/mercs.php),
[`docs/modules/mercs.md`](../../docs/modules/mercs.md).
