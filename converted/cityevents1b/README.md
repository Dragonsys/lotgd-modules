# City Events 1b (Toki)

`cityevents1b.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** eph

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Eight flavour events for one chosen village, written for a Toki (rabbit) race city, picked at random with equal odds.
Most are only text: children playing (+3 hitpoints), a dragon flying over, a Clover Festival (Toki players get a
"Lucky Clover" buff, defence x1.02 for 15 rounds, kept over new days), a dove spoiling the player's armour (-1 charm),
smugglers who carry a carrot (news line), a family digging a burrow, and a white Toki with a pocket watch. One event
finds a lost bag with three choices: search for the owner (costs a forest turn if the player has one; then a gem,
100 gold, or a good deed and +2 alignment with a news line), loot it (a gem or 300 gold, each with -1 alignment and a
news line, or the bag bites for half the player's current hitpoints), or leave it.

## Installing on Resurrection
1. Unzip `cityevents1b.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `cityevents1b.php` in `modules/` and this README in `docs/cityevents1b/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `cityevents1b` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'cityevents1b'` to `resurrection_bundled_modules()` and
   `'cityevents1b' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cityevents1bloc | The village where the events happen (its name) | string, 25 | the game's village name |

There are no player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/cityevents1b/cityevents1b.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Removed the self-download block.** The file began with `if ($_GET['op']=="download")`, which reads an undefined
  key (fatal on PHP 8 whenever the module is loaded without an `op`) and printed the module's own source. It is gone.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`require_once(...); return cityevents1b_test();`), which Resurrection refuses at runtime. The event is now
  registered with `"return 100;"`, and a `collect-events` hook gives it, on every draw, the chance
  `cityevents1b_test()` gives (100 when the player is in the chosen village, else 0), then shares the draw out among
  the events again as the game's `module_collect_events()` does. A blocked event stays at 0.
- **Setting type.** `cityevents1bloc` had the type `location`, which Resurrection does not support (it would make the
  module unconfigurable). It is now a text setting of up to 25 characters (the longest a stored location holds), with
  the game's village name as the default. The `changesetting` hook still follows a rename of the village.
- The dove (-1 charm) can no longer take charm below 0 (`charm` is an unsigned column; the database refuses a negative
  value). The bag's bite (half the current hitpoints) leaves at least 1 hitpoint.
- The alignment pref read is cast to a whole number before the +2/-1 is added.

## Limits on Resurrection
- Resurrection has no Cities module, so there is only one village and the player is always in it. The events fire
  there whenever `cityevents1bloc` equals the village's name (the default, and kept in step if the village is renamed);
  if an administrator types any other name, the event never fires.
- The Clover Festival buff goes only to a player whose race is named "Toki". Resurrection's bundled races are Human,
  Dwarf, Elf and Troll, so unless a Toki race module is installed everyone sees the flavour text only.
- The alignment changes need the `alignment` module (and only happen while it is active); without it the bag events
  still run with no alignment effect.
- As in the original, a player who searches for the owner loses a forest turn only if they have one.

## Original
The unconverted module and its documentation: [`classic-lotgd/cityevents1b.php`](../../classic-lotgd/cityevents1b.php),
[`docs/modules/cityevents1b.md`](../../docs/modules/cityevents1b.md).
