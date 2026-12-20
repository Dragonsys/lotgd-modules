# City Events (Elves)

`cityevents2b.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** eph

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Eight flavour events for one chosen village, written for an Elven race city, picked at random with equal odds: a
squirrel bites the player (-3 hitpoints), an elven wizard and a faerie quarrel, a dryad appears (an Elf player gets the
"Dryad's Favour" buff, attack x1.02 for 15 rounds, kept over new days), a lost white rabbit is returned to a girl
(+1 charm), an apple festival, elves fishing, and the elven queen or king passing by (+1 forest turn, news line). One
event finds an illegible spell scroll with three choices: cast it (+1 turn, or lose a gem, or +300 gold), try to sell
it (lose 1 charm with a news line, +1 gem, or +1 alignment) or throw it away.

## Installing on Resurrection
1. Unzip `cityevents2b.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `cityevents2b.php` in `modules/` and this README in `docs/cityevents2b/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `cityevents2b` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'cityevents2b'` to `resurrection_bundled_modules()` and
   `'cityevents2b' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cityevents2bloc | The village where the events happen (its name) | string, 25 | the game's village name |

There are no player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/cityevents2b/cityevents2b.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **Removed the self-download block.** The file began with `if ($_GET['op']=="download")`, which reads an undefined
  key (fatal on PHP 8 whenever the module is loaded without an `op`) and printed the module's own source. It is gone.
- **Event chance.** 1.1.2 registered the village event with a computed chance
  (`require_once(...); return cityevents2b_test();`), which Resurrection refuses at runtime. The event is now
  registered with `"return 100;"`, and a `collect-events` hook gives it, on every draw, the chance
  `cityevents2b_test()` gives (100 when the player is in the chosen village, else 0), then shares the draw out among
  the events again as the game's `module_collect_events()` does. A blocked event stays at 0.
- **Setting type.** `cityevents2bloc` had the type `location`, which Resurrection does not support (it would make the
  module unconfigurable). It is now a text setting of up to 25 characters (the longest a stored location holds), with
  the game's village name as the default. The `changesetting` hook still follows a rename of the village.
- The squirrel's bite (-3 hitpoints) leaves at least 1 hitpoint, so a player is never left alive with 0 or fewer.
- The alignment pref read is cast to a whole number before the +1 is added.

## Limits on Resurrection
- Resurrection has no Cities module, so there is only one village and the player is always in it. The events fire
  there whenever `cityevents2bloc` equals the village's name (the default, and kept in step if the village is renamed);
  if an administrator types any other name, the event never fires.
- The Dryad's Favour buff goes to a player whose race is "Elf", which Resurrection's bundled Elf race module provides.
- The alignment change needs the `alignment` module (and only happens while it is active).
- As in the original, casting the scroll's "gem sludge" outcome takes a gem only if the player has more than 1, and
  otherwise says they had no gems.

## Original
The unconverted module and its documentation: [`classic-lotgd/cityevents2b.php`](../../classic-lotgd/cityevents2b.php),
[`docs/modules/cityevents2b.md`](../../docs/modules/cityevents2b.md).
