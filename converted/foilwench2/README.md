# Foil Wench Part 2

`foilwench2.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** DaveS, XChrisX; based on FoilWench

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A variant of the core Foilwench forest event. For one gem, Foilwench lets the player look into her bucket, and the
player's specialty uses for the day are restored (instead of the specialty level being raised). Players without a
specialty are turned away by fairies. The event happens at most once a day.

## Installing on Resurrection
1. Unzip `foilwench2.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `foilwench2.php` in `modules/` and this README in `docs/foilwench2/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `foilwench2` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'foilwench2'` to `resurrection_bundled_modules()` and
   `'foilwench2' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| forest | Chance to encounter in the forest | range 1-100 | 100 |

| Preference | Description | Type | Default |
|---|---|---|---|
| done | Has met Foilwench today | bool | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/foilwench2/foilwench2.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- The forest event chance was computed (`require_once(...); return foilwench2_chance();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `foilwench2_chance()` gave in 1.1.2: the `forest` setting, or 0 once met today. It then
  shares the draw out among the events again exactly as the game's `module_collect_events()` does. An event the game
  has blocked stays at 0.
- **The specialty refresh.** The original called each specialty module's `_dohook("newday", ...)` function directly,
  setting the global `$mostrecentmodule` by hand so the module's prefs were saved under its name, and put that global
  back with a typo (`$mostrecenmodule`), so it was never restored. It now runs each specialty module's `newday` hook
  through `modulehook("newday", array(), false, <module>)` (only that module's hook), which sets and restores the
  module name itself and skips a specialty module that is not active. Output is still suppressed (with the game's
  `set_block_new_output()`), and `$session` is still put back afterwards, so only the prefs those hooks save are kept.
  Both are restored in a `finally` block, so an error cannot leave the page's output switched off.
- The specialty colour is read with a default (`` ?? "`7" ``; a specialty whose module is not active has no colour; PHP 8 warning).
- The `done` pref's default was empty (`bool|`); it is now `bool|0` (Resurrection checks a default against its type).
- The setting and the pref are cast to integers; `set_module_pref()` in the `newday` hook and the event names the
  module.

## Limits on Resurrection
- Checked against Resurrection's three bundled specialties (Dark Arts, Mystical Powers, Thieving Skills): each
  registers `specialtymodules` and its `newday` hook only prints a message and sets its `uses` pref
  (skill / 3, plus the game's `specialtybonus` for the player's own specialty), so the refresh gives exactly a new
  day's uses for every specialty. A third-party specialty module whose `newday` hook does more than set prefs would
  have that extra work run too (its changes to `$session` are undone, its database writes are not), as in 1.1.2.
- The event chance shown in the module's event list is the registered 100; the chance actually used is the `forest`
  setting (or 0 after the event today), set by the `collect-events` hook.
- As in the original, `done` is set as soon as the event starts, so declining still uses up the day's encounter.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/foilwench2.php`](../../classic-lotgd/foilwench2.php),
[`docs/modules/foilwench2.md`](../../docs/modules/foilwench2.md).
