# Toji, the Breathless Trooper

`toji.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Jasper Croft

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player follows the smell of blood to a dead trooper, Toji, and can search his body or walk away.
A search rolls 1 to 10: gold or experience (scaled by level), a forest fight, permanent attack and/or defense points
(+2 to +3 in all, 4 chances in 10), or a penalty that damages the weapon, the armor or both by one point and renames
them "Damaged ...". The `limit` setting decides how often a player can meet Toji (once per dragon kill, once per day,
or no limit).

## Installing on Resurrection
1. Unzip `toji.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `toji.php` in
   `modules/` and this README in `docs/toji/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `toji` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'toji'` to `resurrection_bundled_modules()` and
   `'toji' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold | Minimum gold to find (× level) | range 200-300 | 200 |
| maxgold | Maximum gold to find (× level) | range 200-300 | 300 |
| minexp | Minimum experience to find (× level) | range 100-300 | 100 |
| maxexp | Maximum experience to find (× level) | range 500-1500 | 500 |
| limit | How often Toji can be met: 0 once per dragon kill, 1 once per day, 2 no limit | enum | **1** (was 2) |
| chance | Chance to meet Toji in the forest | range 0-100 | 100 |

| Preference | Description | Type | Default |
|---|---|---|---|
| done | Has Toji been met (reset by `limit`) | bool | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/toji/toji.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- Removed the colour code from the author (it is shown escaped).
- **`limit` now defaults to 1 (once per day).** With the original default 2 (no limit) and chance 100, players could
  meet Toji again and again and farm permanent attack and defense points (4 searches in 10 give +2 or +3). Once per
  day caps that gain at one search a day. An admin who wants the original behaviour can set `limit` back to 2.
- The forest event chance was computed (`require_once(...); return toji_chance();`), which Resurrection refuses at
  runtime. The event is now registered with the plain chance `"return 100;"`, and a new `collect-events` hook gives
  it, on every draw, the chance `toji_chance()` gave in 1.1.2 (the `chance` setting, or 0 once `done` is set). It then
  shares the draw out among the events again exactly as the game's `module_collect_events()` does. An event the game
  has blocked stays at 0.
- **The "Damaged" prefix** is kept, but the new name is cut so it fits the 50-character weapon/armor column (strict
  MariaDB refuses a longer name), without leaving a lone backtick from a cut colour code. The attack and defense
  losses are kept at 0 or more (unsigned columns).
- The `done` preference's default was empty; it is now 0 (a bool's default must fit its type).
- Settings and prefs are cast to integers before they are compared or multiplied (they are stored as text; `''` in
  arithmetic is a TypeError on PHP 8); the gold and experience rolls are cast to integers (`e_rand()` can return
  floats). The module is named in every `get_module_setting()`/`get_module_pref()`/`set_module_pref()`. `op` is read
  as text.

## Limits on Resurrection
- The event chance shown in the module's event list is the registered 100; the chance actually used is set by the
  `collect-events` hook from the `chance` setting and the `done` preference.
- With `limit` 0 or 1, `done` is set as soon as the player meets Toji, even if they walk away, as in the original.
- As in the original, buying new equipment removes the "Damaged" prefix, so the damage penalty can happen again later.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`classic-lotgd/toji.php`](../../classic-lotgd/toji.php),
[`docs/modules/toji.md`](../../docs/modules/toji.md).
