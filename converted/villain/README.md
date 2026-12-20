# The Villain's Cave

`villain.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Christian Rutsch, inspired by Talisman, improved by Elessa

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The player is knocked out in the forest and wakes up tied to a table in the cave of Balufac, a would-be world ruler
who insists on explaining his evil plan. One of four outcomes follows (1 in 4 each): the bonds come loose and the
player escapes (losing a forest fight); the player challenges him and presses the self-destruct button (the larger of
500 or 1-5% of current experience, and a news line); villagers free the player (1-3 charm lost, or all gold if the
player has no charm); or Balufac succeeds and the player dies (all gold on hand and 10% experience lost).

## Installing on Resurrection
1. Unzip `villain.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `villain.php`
   in `modules/` and this README in `docs/villain/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `villain` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'villain'` to `resurrection_bundled_modules()` and
   `'villain' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| forest | Base chance in forest | range 5-100 | 100 |
| travel | Base chance during travel (unused on Resurrection, see Limits) | range 5-100 | 100 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/villain/villain.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered computed chances (`return get_module_setting(...)`), which Resurrection refuses
  at runtime. The forest event is now registered with the plain chance `"return 100;"`, and a new `collect-events`
  hook gives it, on every draw, the `forest` setting as its chance, as 1.1.2 did. It then shares the draw out among
  the events again exactly as the game's `module_collect_events()` does. An event the game has blocked stays at 0.
  The travel event is registered with `"return 100;"` (it never fires, see Limits).
- **The death** stays the event's own, as the bundled Glowing Stream event kills (alive off, hitpoints 0, all gold on
  hand lost, 10% experience lost, a "Daily news" link that takes the dead player on to the Shades, event ended). The
  experience loss is rounded to a whole number (a float in an integer column is a PHP 8 deprecation, fatal here).
- The lost forest fight in the "loose bonds" outcome is taken only when the player has one (turns is unsigned on
  strict MariaDB; the doc's Notes).
- The experience bonus is a whole number. `op` and `type` are read as text; the first page also answers `op=search`.
- Removed the colour codes and line breaks from the author text (shown escaped on Resurrection).

## Limits on Resurrection
- The `travel` event is kept registered but never fires: travel events belong to the Cities module, which
  Resurrection does not have. The `travel` setting is therefore unused.
- The event chance shown in the module's event list is the registered 100; the chance actually used is the `forest`
  setting, set by the `collect-events` hook.
- The intro picks its "thrill/suicide" text from the search `type` in the URL. Resurrection's forest search is a form
  and the event's first page is opened by the "Continue encounter" link, which carries no `type`, so the cautious
  intro is always shown. As in the original, the "in the depth of the forest" wording of the other intro never shows.
- The death is the module's own, not the forest's: no "slain in the forest" news line, and the fixed 10% experience
  loss of the original rather than the game's `forestexploss` setting.

## Original
The unconverted module and its documentation: [`classic-lotgd/villain.php`](../../classic-lotgd/villain.php),
[`docs/modules/villain.md`](../../docs/modules/villain.md).
