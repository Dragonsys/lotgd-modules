# Ambumule

`ambumule.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Jake Taft (Zanzaras)

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small flavour event: the village "ambulance", a mule and cart, runs into the player. On the first sighting of the
day one of three things happens (1 in 3 each): the player loses a set number of hitpoints (never below 1) with a news
line; or is run over and then patched up by a medic, healing a set number of hitpoints and, if that leaves them at full
health, gaining one forest turn (news line); or the crew checks them over and drives off. Later sightings the same day
only show the cart parked outside the inn.

## Installing on Resurrection
1. Unzip `ambumule.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `ambumule.php` in `modules/` and this README in `docs/ambumule/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ambumule` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ambumule'` to `resurrection_bundled_modules()` and
   `'ambumule' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| damage | Hitpoints lost when the AmbuMule runs over the player | int | 10 |
| heal | Hitpoints healed by the AmbuMule | int | 10 |
| rawchance | Raw chance of seeing the AmbuMule | range 10-90, step 5 | 40 |

| Preference | Description | Type | Default |
|---|---|---|---|
| sighted | Has the player met the AmbuMule today | bool | 0 |

## Changes from the original
- Version raised from 1.3 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ambumule/ambumule.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`require_once(...); return get_module_setting("rawchance","ambumule")`), which Resurrection refuses at runtime. The
  event is now registered with `"return 40;"` and a `collect-events` hook gives it, on every draw, the `rawchance`
  setting, then shares the draw out among the events again as the game's `module_collect_events()` does. A blocked
  event stays at 0.
- `ambumule_install()` now returns `true`.
- The settings and the `sighted` pref are cast to whole numbers (they are stored as text), and every
  `get_module_setting()`/`get_module_pref()`/`set_module_pref()` names the module.

## Limits on Resurrection
- The chance shown in the module's event list is the registered 40; the chance used is the `rawchance` setting, set
  by the `collect-events` hook.
- The medic's name comes from a hard-coded list (Ugarit, DeathScream, Goat, Wolff, players on the author's server),
  and outcome 3 prints a literal "<RPS>" clan name, as in the original. Edit the `$RPS` array to change the names.
- As in the original the heal outcome gives a turn to a player who was already at full health.
- The event shows no links of its own: after it the player is on the village page (the event ends with no navs).

## Original
The unconverted module and its documentation: [`classic-lotgd/ambumule.php`](../../classic-lotgd/ambumule.php),
[`docs/modules/ambumule.md`](../../docs/modules/ambumule.md).
