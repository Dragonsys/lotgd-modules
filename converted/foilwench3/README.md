# Foil Wench Part 3

`foilwench3.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** DaveS, NightBorn; based on FoilWench

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Foilwench variant: an old woman offers to show the player her huge "wand". If the player agrees, she hits them with
it: their specialty goes up one level but their hitpoints drop to 1. She only offers while the player's specialty
level is below a configurable cap, and the event happens at most once a day. Players without a specialty are turned
away.

## Installing on Resurrection
1. Unzip `foilwench3.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `foilwench3.php` in `modules/` and this README in `docs/foilwench3/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `foilwench3` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'foilwench3'` to `resurrection_bundled_modules()` and
   `'foilwench3' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| points | Specialty skill level at which Foil Wench stops offering | int | 10 |
| forest | Chance to encounter in the forest | range 1-100 | 100 |

| Preference | Description | Type | Default |
|---|---|---|---|
| done | Has met Foil Wench today | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/foilwench3/foilwench3.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- Removed the leftover debug output that showed the player "Uses: N" and "Name: <specialty module>".
- The forest event chance was computed (`require_once(...); return foilwench3_chance();`), which Resurrection refuses
  at runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `foilwench3_chance()` gave in 1.1.2: the `forest` setting, or 0 once met today. It then
  shares the draw out among the events again exactly as the game's `module_collect_events()` does. An event the game
  has blocked stays at 0.
- The specialty module's name (from `specialtymodules`) and the specialty colour are read with defaults: a specialty
  whose module is not active has neither, and the plain array read was a PHP 8 warning. Without a module name the
  skill counts as 0, so the offer is made, as the original's empty pref read did.
- The skill and the `points` setting are compared as integers (`get_module_pref()` returns text).
- The `done` pref's default was empty (`bool|`); it is now `bool|0` (Resurrection checks a default against its type).
- `get_module_setting()`/`set_module_pref()` name the module.

## Limits on Resurrection
- The skill check reads the specialty module's `skill` pref. Resurrection's three bundled specialties (Dark Arts,
  Mystical Powers, Thieving Skills) all store their level there, and `increment_specialty()` raises it through their
  `incrementspecialty` hook. A third-party specialty module that keeps its level under another name always reads as 0,
  so the offer is always made (as in the original).
- The event chance shown in the module's event list is the registered 100; the chance actually used is the `forest`
  setting (or 0 after the event today), set by the `collect-events` hook.
- As in the original, `done` is set as soon as the event starts, so declining still uses up the day's encounter.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/foilwench3.php`](../../classic-lotgd/foilwench3.php),
[`docs/modules/foilwench3.md`](../../docs/modules/foilwench3.md).
