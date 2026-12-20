# Vending Machine

`vending.php` · **Category:** Village Specials · **Version:** 1.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village random event: the player finds a vending machine in the village square. If they have the price (default 50
gold) they can buy a soda, once a day per player; otherwise they can only walk off. A purchase has one of five results
(1 in 5 each): the can explodes (lose maximum hitpoints / level hitpoints), a gem in the can, 1-3 extra forest turns,
the machine pays out the price x level in gold, or a mountain of cans crushes the player (hitpoints set to 1, all gold
lost, news line).

## Installing on Resurrection
1. Unzip `vending.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `vending.php`
   in `modules/` and this README in `docs/vending/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `vending` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'vending'` to `resurrection_bundled_modules()` and
   `'vending' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Cost of a soda from the vending machine | int | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| count | Has the player had a soda today | bool | 0 |

## Changes from the original
- Version raised from 0.3 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/vending/vending.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`$count=get_module_pref("count","vending");return ($count?0:50);`), which Resurrection refuses at runtime. The event
  is now registered with `"return 50;"`, and a `collect-events` hook gives it, on every draw, 0 once the player has
  bought a soda today and 50 otherwise, then shares the draw out among the events again as the game's
  `module_collect_events()` does. A blocked event stays at 0.
- **Exploding can.** The hitpoint loss is now a whole number and leaves at least 1 hitpoint. In the original it could
  take the player to 0 or below without the module killing them (the Notes of the module's doc page list this).
- **Buying.** The buy step now checks the gold again and, if the player no longer has the price, shows a line and walks
  away instead of taking the gold below 0 (an unsigned column the database refuses). Nothing is taken in that case.
- The `cost` setting is read as a whole number and kept at 0 or more; the can's hitpoint figure, the gold payout and
  the level are whole numbers. Every `get_module_pref()`/`set_module_pref()` names the module.

## Limits on Resurrection
- The chance shown in the module's event list is the registered 50; the chance used is 0 or 50, set by the
  `collect-events` hook.
- The crushing outcome is as in the original: it does not kill, it leaves the player on 1 hitpoint with no gold.
- After the soda the event shows no links of its own: the player is back on the village page.

## Original
The unconverted module and its documentation: [`classic-lotgd/vending.php`](../../classic-lotgd/vending.php),
[`docs/modules/vending.md`](../../docs/modules/vending.md).
