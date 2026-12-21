# Grave of Dragons

`graveofdragons.php` · **Category:** Graveyard Specials · **Version:** 2.0.1 · **Author:** Nightwind

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event: the dead player finds a cavern full of dragon bones under an obelisk. Entering needs soul points
above 0, and searching needs at least one grave fight. A search can turn up a beast that takes a share of the soul
points (and grave fights), a dark altar (take the gold and lose all favour, or pray for favour at the cost of all but
one soul point), a guide's bag of gold, buried gold and gems, a skull that frightens the player into losing favour,
two gems from a skull's eye sockets, or nothing.

## Installing on Resurrection
1. Unzip `graveofdragons.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `graveofdragons.php` in `modules/` and this README in `docs/graveofdragons/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `graveofdragons` 2.0.1 is on the
   game's compatible module list, and the Modules page installs it only while each of its PHP files is the tested one
   (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On
   Resurrection itself, which installs only its bundled modules, add `'graveofdragons'` to
   `resurrection_bundled_modules()` and `'graveofdragons' => '2.0.1'` to `resurrection_bundled_module_versions()` in
   `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so
   add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| mingold | Minimum gold found while searching | range 10-100, step 5 | 50 |
| maxgold | Maximum gold found while searching | range 150-500, step 10 | 200 |
| mingems | Minimum gems found while searching | range 1-5 | 2 |
| maxgems | Maximum gems found while searching | range 1-10 | 4 |
| lethality | Percent of soul points the beast takes (the altar's favour is this + 10) | range 10-100, step 10 | 50 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/graveofdragons/graveofdragons.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Cast every setting to an integer before `e_rand()` or arithmetic (an empty string is a TypeError in PHP 8), and the
  gold, gem and favour rolls to integers (`e_rand()` returns a float when both ends are equal).
- The soul points the beast takes are rounded to an integer before they are subtracted (a float there would be stored
  in an integer column), and soul points and grave fights are kept at 0 or more (both are unsigned on strict MariaDB).

## Limits on Resurrection
- The event's choices stay GET links, as the bundled events' do.
- The doc's note that the player stays inside the event after surviving the beast does not apply here: Resurrection's
  `handle_event()` clears the event and shows the graveyard when an event adds no links.
- As in the original, gold found here is given to a dead player, who keeps it.

## Original
The unconverted module and its documentation: [`classic-lotgd/graveofdragons.php`](../../classic-lotgd/graveofdragons.php),
[`docs/modules/graveofdragons.md`](../../docs/modules/graveofdragons.md).
