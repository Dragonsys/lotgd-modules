# Offering Special

`offering.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village random event: a bizarrely dressed woman asks the player for a gold "offering" for the overlord of the dead.
The amount grows with the player: `round(max(1, dragon kills x 10) x level x max(1, 5000 - max hitpoints) / 20000)`
gold. Paying gives favor with the overlord (15, or 10 for a player with more than 30 dragon kills). A player without
enough gold is sent away, and "Walk away" does nothing. The event can show up to 6 times a day.

## Installing on Resurrection
1. Unzip `offering.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `offering.php` in `modules/` and this README in `docs/offering/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `offering` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'offering'` to `resurrection_bundled_modules()` and
   `'offering' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| seen | Times the offering special was shown today | int | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/offering/offering.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`$seen>5?0:10`), which Resurrection refuses at runtime. It is now registered with `"return 10;"`, and a
  `collect-events` hook gives it 0 once the player has seen it more than 5 times today, else 10, then shares the draw
  out among the events again as the game's `module_collect_events()` does. A blocked event stays at 0.
- **Preference type.** `seen` was declared `bool` but is used as a counter (the doc's Notes list this); a bool cannot
  hold the count when staff open the player's preferences, so it is now `int`.
- The gold amount (`round()` returns a float) and the `seen` count are cast to whole numbers, `deathpower` is added
  to as a whole number, and every pref read and write names the module.

## Limits on Resurrection
- As in the original, a low-level or low-dragon-kill player's amount can round to 0 gold, so the favor is free.
- The choices are plain GET links to `village.php` (rule 7 allows that for random events). The gold is paid once:
  after it the event is cleared, so reloading the link shows the village.

## Original
The unconverted module and its documentation: [`classic-lotgd/offering.php`](../../classic-lotgd/offering.php),
[`docs/modules/offering.md`](../../docs/modules/offering.md).
