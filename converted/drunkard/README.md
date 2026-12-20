# Drunkard

`drunkard.php` · **Category:** Inn Specials · **Version:** 2.0.1 · **Author:** JT Traub, with mods suggested by Jason Still

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
An inn event. A very drunk patron stumbles into the player. Most of the time his glass is empty, the player helps him to
a chair, the player's love interest smiles at the kindness, and the player gains a point of charm. Otherwise the ale
spills over the player, who loses a point of charm. The drunk shows up a limited number of times each day.

## Installing on Resurrection
1. Unzip `drunkard.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `drunkard.php` in `modules/` and this README in `docs/drunkard/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `drunkard` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'drunkard'` to `resurrection_bundled_modules()` and
   `'drunkard' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| spillchance | Chance in percent that the drunk spills his ale on the player | range 0-100 | 30 |
| maxseen | Times the drunk may appear to a player each day (0 = no limit) | int | 2 |

| Preference | Description | Type | Default |
|---|---|---|---|
| seen | Times the drunk was met today | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/drunkard/drunkard.zip>). Nothing else changed from the tested 2.0.
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author. The
  author text had an HTML line break; it is plain text now.
- Added the entry guard; dropped the closing `?>`. Every setting and preference call names the module.
- **The event's chance is computed again.** 1.1.2 registered the inn event with the chance "drunkard_chance()"; Resurrection
  accepts only a plain number there. The event is now registered with `return 100;` and the module's `collect-events`
  hook sets its chance for the player on every draw (100 until the day's limit is reached, then 0), then shares the
  draw out again, as the game does. The table of event chances shown to a developer on the inn page shows it.
- **A limit of 0 now means no limit**, as the setting's label says. The original's test (`seen < maxseen`) made 0 shut
  the drunk out for good.
- **The spill chance is the chance.** The original rolled 1 to 100 and spilled on a roll below the setting, so a setting
  of 30 spilled 29 times in 100 and a setting of 100 missed 1 time in 100. The roll now spills on a roll up to and
  including the setting.
- Charm is read and written as a whole number (it still never goes below 0).

## Limits on Resurrection
- Resurrection's inn only runs events when the game setting `innchance` (Game Settings, Events) is above 0; it is 0 by
  default, so nothing happens until an admin raises it. This is the game's own setting, not this module's.

## Original
The unconverted module and its documentation: [`classic-lotgd/drunkard.php`](../../classic-lotgd/drunkard.php),
[`docs/modules/drunkard.md`](../../docs/modules/drunkard.md).
