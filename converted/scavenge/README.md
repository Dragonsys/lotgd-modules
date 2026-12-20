# Scavenger

`scavenge.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Copied and Pasted by Sneakabout

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard special in which a dead player can loot a pit of bodies (gems, gold and favour, or a bite, a lost soul, a
zombie pit and a wraith), and a village event in which a wraith comes back to reward or punish the player (the living) for
what they did there. Many outcomes of the pit end the day's tormenting (soul points and torments to 0). Terror from
the wraith weighs on the player's fights for a day or more as a buff at the new day. If the player has the Dark Arts module's
skill, they can banish a vengeful wraith.

## Installing on Resurrection
1. Unzip `scavenge.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `scavenge.php` in `modules/` and this README in `docs/scavenge/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `scavenge` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'scavenge'` to `resurrection_bundled_modules()` and
   `'scavenge' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| villagechance | Raw chance of the wraith appearing in the village | range 0-100, step 5 | 20 |
| gravechance | Raw chance of the pit appearing in the graveyard | range 0-100, step 5 | 20 |

| Preference | Description | Type | Default |
|---|---|---|---|
| terror_wraith | Wraith curse level | int | 0 |
| seen_wraith | Wraith visit pending (1 bad, -1 good) | int | 0 |

## Changes from the original
- Version raised from 1.25 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/scavenge/scavenge.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`. Every preference and setting call names the module.
- **The event chances.** The original registered both events with `"return get_module_setting(...);"`, which Resurrection
  refuses (an event chance must be a plain number). Both are registered with `return 100;`, and the `collect-events` hook gives
  each the chance of its setting (`gravechance` for the graveyard's draw, `villagechance` for the village's, told apart by
  the page that asks) and shares the draw out again as the game does.
- The rolls were wrapped in `round(e_rand(...), 0)`, which gives a float where a whole number is meant (a deprecation as an
  array key and in the `%` text); they are plain `e_rand()` calls. The zombie bite's soul point roll started from a float.
- **A text bug in the gem find.** `` `%%s gems `` printed a literal `%s`; the number is now given to the text.
- Torments (roll 6-7), turns (village rolls 3-9) and charm no longer go below 0 (the game's columns refuse a negative
  value); the bite leaves a soul with at least 1 soul point (a soul that has 0 or 1 is left as it is) and the lost soul's
  +5 soul points stop at the most a soul can hold (5 x level + 50) without lowering a soul that is already above it;
  experience x1.2 and x0.95 are whole numbers.
- **Dying of fear** only emptied the hitpoints and left the player "alive" (the text says dead); the player is now dead
  (`alive` false, hitpoints 0) with the Daily News link, as the text says.
- The event ends (`specialinc` is cleared) on every way out of the pit: the original left the event open after an outcome
  that offered no choice, so the pit scene came back at the player's next visit to the graveyard. The village "Approach the Ghostly
  Figure" address used again after the visit says only that there is a farmer here, and takes nothing.
- The torn-apart outcomes share two helper functions instead of nine copies of the same lines.

## Limits on Resurrection
- The Dark Arts banishing needs the `specialtydarkarts` module (not part of this change); without it the wraith's face
  always kills a terrified player.
- The choices in the events ("Search the Bodies", "Flee the Pit", ...) are links in the event page, as in the original;
  repeating them is made harmless by the checks above.

## Original
The unconverted module and its documentation: [`classic-lotgd/scavenge.php`](../../classic-lotgd/scavenge.php),
[`docs/modules/scavenge.md`](../../docs/modules/scavenge.md).
