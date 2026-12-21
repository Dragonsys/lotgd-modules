# Abigail the Street Hawker

`abigail.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Shannon Brown, changes by Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A random village or gardens encounter: Abigail, an elf peddler, offers a gift (picked by the player's sex) for the
player's partner. Buying it costs a few gems; if the partner is a real player they get a system mail about it. On the
next new day the partner's note arrives: the gift was liked (+2 charm) or not (-2 charm, never below 0). Shouting at
Abigail sends her away for 10 game days. Other modules can add gift names through the `abigail-gifts` hook.

## Installing on Resurrection
1. Unzip `abigail.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `abigail.php`
   in `modules/` and this README in `docs/abigail/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `abigail` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'abigail'` to `resurrection_bundled_modules()` and
   `'abigail' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

It requires the `lovers` module (a Resurrection bundled module), which supplies the partner's name.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Number of gems the gift costs | int | 2 |
| charmchance | Chance (percent) that the partner likes the gift | range 5-100, step 5 | 80 |

| Preference | Description | Type | Default |
|---|---|---|---|
| bought | Bought a gift today (also blocks the event) | bool | 0 |
| trinket | Last gift offered | string, 60 | boots |
| liked | Partner's verdict: 1 liked, -1 disliked, 0 none | int -1 to 1 | 0 |
| angry | Days Abigail stays away after being shouted at | int | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/abigail/abigail.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Event chance.** 1.1.2 registered both events (village and gardens) with a computed chance
  (`$bought?0:50`), which Resurrection refuses at runtime. They are now registered with `"return 50;"`, and a
  `collect-events` hook gives the event 0 once the player has bought or shouted today, else 50, then shares the draw
  out among the events again as the game's `module_collect_events()` does. A blocked event stays at 0.
- **Preference types.** `trinket` was declared with the type `boots` (the default value written where the type goes),
  which makes the module unconfigurable on Resurrection; it is now `string,60|boots`. `liked` was declared `bool` but
  stores -1; it is now `int,-1,1`.
- `get_partner(true)` ran (with a database query) on every hook call; it now runs only in the `newday` hook, which is
  the only place it was used. Every preference and setting read names the module and is cast to a whole number.
- The event's sex lookup, the gem/charm arithmetic and the partner's id for the mail are cast to whole numbers.
  Removed the unused `$gemword` variable.
- The event's link base falls back to `village.php?` when none is given; the gardens event returns to `gardens.php?`.
- The mail to the partner is sent with the game's `systemmail()` as before (in-game mail, no email of its own).

## Limits on Resurrection
- As in the original, the "Walk Away" link shown when the player has too few gems leads back to the village without
  printing the "you wander sadly away" text (the event is already cleared on that page).
- As in the original, the choices are plain GET links (rule 7 allows that for random events). A purchase is paid
  once: after it the event is cleared, so reloading the link shows the village.
- The `abigail-gifts` hook is the module's own: other modules can still add gifts through it, but none of
  Resurrection's bundled modules do.

## Original
The unconverted module and its documentation: [`classic-lotgd/abigail.php`](../../classic-lotgd/abigail.php),
[`docs/modules/abigail.md`](../../docs/modules/abigail.md).
