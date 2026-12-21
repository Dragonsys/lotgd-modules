# Core Program Nav Mover

`coremove.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** DaveS, idea by bodinxx

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Moves core village links (Forest, Slay Other Players, Mercenary Camp, Hunter's Lodge, Weaponry, Armor, Bank, Gypsy
Tent, Clan Halls, Curious Looking Rock, Gardens, Inn, Stables) into another village nav section: City Gates, Blades
Boulevard, Market Street or Tavern Street. For each location switched on, the original link is removed and re-added
under the chosen heading as `<file>.php?1`, so the block does not catch the new link.

## Installing on Resurrection
1. Unzip `coremove.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `coremove.php` in `modules/` and this README in `docs/coremove/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `coremove` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'coremove'` to `resurrection_bundled_modules()` and
   `'coremove' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
Each location has an on/off setting (`bool`, default 0) and a destination (`enum`: 1 City Gates, 2 Blades Boulevard,
3 Market Street, 4 Tavern Street; default 1).

| Setting | Description | Default |
|---|---|---|
| forest / move1 | Move Forest nav? / to | 0 / 1 |
| pvp / move2 | Move Slay Other Players nav? / to | 0 / 1 |
| mercenarycamp / move3 | Move Mercenary Camp nav? / to | 0 / 1 |
| lodge / move4 | Move Hunter's Lodge nav? / to | 0 / 1 |
| weapons / move5 | Move Weaponry nav? / to | 0 / 1 |
| armor / move6 | Move Armor nav? / to | 0 / 1 |
| bank / move7 | Move Bank nav? / to | 0 / 1 |
| gypsy / move8 | Move Gypsy Tent nav? / to | 0 / 1 |
| clan / move9 | Move Clan Halls nav? / to | 0 / 1 |
| rock / move10 | Move Curious Looking Rock nav? / to | 0 / 1 |
| gardens / move11 | Move Gardens nav? / to | 0 / 1 |
| inn / move12 | Move Inn nav? / to | 0 / 1 |
| stables / move13 | Move Stables nav? / to | 0 / 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/coremove/coremove.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- `move1`, `move2` and `move3` defaulted to 1 (City Gates), a value their lists did not offer, so the default did not fit
  its type. Added "1, City Gates" to those three lists. The default destination is unchanged (City Gates); admins can
  now also pick it explicitly.

## Limits on Resurrection
- The branches for the Cities module (capital vs. other cities) stay in the code but never run: Resurrection has no
  Cities module, so every location (1 to 13) is handled.
- As in the original, a moved link is re-added even where the village would not show it (Slay Other Players with PvP
  turned off, Clan Halls with clans turned off, the Mercenary Camp when the game hides it); the page itself still
  applies its own checks.
- The Inn's label uses the `innname` game setting only on a "1.1.1 Dragonprime Edition" install; on Resurrection it
  shows "The Boar's Head Inn".
- Moved links carry `?1` (for example `forest.php?1`), as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/coremove.php`](../../classic-lotgd/coremove.php),
[`docs/modules/coremove.md`](../../docs/modules/coremove.md).
