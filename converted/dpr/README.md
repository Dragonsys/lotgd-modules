# Dread Pirate Roberts

`dpr.php` · **Category:** Multi Specials · **Version:** 2.0.1 · **Author:** Deedee, built with Module Builder by Lonny Luberts

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A short village random event: the Dread Pirate Roberts barrels through the village square. Running away does nothing.
Nodding to him is a gamble: with the set chance he does not recognise the player and throws 1-3 gems to the ground;
otherwise he takes gold equal to a set percentage of one of the player's stats (maximum hitpoints by default), at most
all the gold on hand.

## Installing on Resurrection
1. Unzip `dpr.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `dpr.php` in
   `modules/` and this README in `docs/dpr/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dpr` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dpr'` to `resurrection_bundled_modules()` and
   `'dpr' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| basestat | Stat the gold loss is based on (charm, maximum hitpoints, dragon kills, attack, defense) | enum | maxhitpoints |
| baseperc | Percent of that stat taken as gold | range 0-100, step 5 | 50 |
| chance | Percent chance for the good outcome | range 0-100, step 5 | 50 |

There are no player preferences.

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dpr/dpr.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file; added `require_once("lib/http.php")`.
- **Event chance.** 1.1.2 registered the village event as `return (is_module_active('cities')?0:100);`, which
  Resurrection refuses at runtime (only a plain number is accepted). The village event is now registered with
  `"return 100;"`, and a `collect-events` hook sets its chance to 0 while the Cities module is active (never on
  Resurrection) and 100 otherwise, then shares the draw out among the events again as the game's
  `module_collect_events()` does. A blocked event stays at 0.
- **Dragonkills option (breaking on PHP 8).** The enum value was spelled `dragonKills`, which is not an account field,
  so the stat read was an undefined array key (fatal on Resurrection; in 1.1.2 it silently took no gold). The option is
  now `dragonkills`, a game that stored the old spelling is read as the new one, and any value that is not one of the
  five account fields falls back to maximum hitpoints.
- `rand(1,3)` for the gems is now `e_rand(1,3)` (SonarQube php:S2245).
- The settings are cast to numbers (they are stored as text), the gold taken is a whole number kept between 0 and the
  gold on hand, and the gem and gold changes use whole numbers.
- The return links use `village.php?`: the event's link base is taken from the page that runs it, and falls back to
  `village.php?`.

## Limits on Resurrection
- The `travel` event is kept registered but never fires: travel events belong to the Cities module, which
  Resurrection does not have. Only the village event works.
- The good-outcome roll is still 0-100 against `chance`, so it is slightly above the configured percentage, as in the
  original.
- Choosing "Dragonkills" now really takes gold (a percentage of the player's dragon kills); in 1.1.2 that choice took
  none because of the typo.

## Original
The unconverted module and its documentation: [`classic-lotgd/dpr.php`](../../classic-lotgd/dpr.php),
[`docs/modules/dpr.md`](../../docs/modules/dpr.md).
