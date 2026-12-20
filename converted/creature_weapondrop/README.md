# Creature Weapon and Armour Drop

`creature_weapondrop.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** MarcTheSlayer

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives creatures a named weapon and armour (set per creature in the creature editor) that they can drop when the player
kills them. Each drop has its own chance. A dropped item that is better than the player's (a higher attack or defence)
replaces the player's weapon or armour: its name, its attack or defence (the player's attack or defence changes by the
difference) and, if set, its value. Drops only happen for players with at least a set number of dragon kills.

## Installing on Resurrection
1. Unzip `creature_weapondrop.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `creature_weapondrop.php` in `modules/` and this README in `docs/creature_weapondrop/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `creature_weapondrop` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'creature_weapondrop'` to `resurrection_bundled_modules()` and
   `'creature_weapondrop' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

Each creature's drop is set in the creature editor: edit a creature, then open the module's entry under the editor's
module links ("Weapon/Armour Drop").

## Settings
| Setting | Description | Default |
|---|---|---|
| mindks | Dragon kills a player needs before drops happen | 10 |
| onlyonce | At most one weapon drop and one armour drop per battle (with several foes) | No |

| Creature preference | Description | Default |
|---|---|---|
| weaponname | Weapon name (up to 40 characters) | (empty: no weapon drop) |
| weaponatk | Weapon attack (0-30) | 0 |
| weaponvalue | Weapon value (0 keeps the player's current value) | 0 |
| armourname | Armour name (up to 40 characters) | (empty: no armour drop) |
| armourdef | Armour defence (0-30) | 0 |
| armourvalue | Armour value (0 keeps the player's current value) | 0 |
| chance | Chance of each drop (%) | 5 |

## Changes from the original
- Version raised from 1.0.0 to 2.0.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creature_weapondrop/creature_weapondrop.zip>). Nothing else changed from the tested 2.0.0.
- Added the entry guard; dropped the closing `?>`. Removed the install and uninstall messages.
- **Armour defence fixed.** The code read `$prefs['armordef']`, but the creature preference is `armourdef`, so armour
  drops never improved defence. It now reads `armourdef`.
- **Only a better item is taken.** The original replaced the player's weapon or armour name (and value) on every drop,
  even with a worse item: only the stats were kept. Now a dropped item replaces the player's only when its attack
  (defence) is higher than the player's weapon damage (armour defence); otherwise the text says the creature drops it
  but it is no better, and the player leaves it. Because of this, a drop with attack/defence 0 (the original's
  "leave blank to use the player's values", a rename only) is never taken; the field labels now say so. Asking the
  player instead was not possible: the drop happens inside the forest's fight, which has no page for a question.
- **Only real creatures drop items.** The hook now runs only for forest and graveyard fights and creature ids of the
  creatures table (1 to 2147483646). Masters, PvP victims, the Green Dragon and module-made foes (id 2147483647)
  carry no creature preferences; a master's id could have matched an unrelated creature's preferences.
- The preferences query binds its values (`?` placeholders); the creature id from the hook is read with `?? 0`.
- PHP's `mt_rand()` became the game's `e_rand()`.
- The "once per battle" flags are a static array consulted when the setting is on (the original declared `static`
  inside an `if`, after assigning the same names).
- Attack and defence are kept at 0 or more while the old item's bonus is taken off; item names are cut to the
  50 characters the account columns hold; values are integers.
- The creature editor's notes lost their colour codes (a label must not hold them). The `int` preferences cannot be
  blank on Resurrection (a blank is refused); 0 has the same meaning.
- The attack, defence and value labels say what the notes say ("taken only if higher than the player's", "0 keeps the
  player's"): Resurrection's creature editor shows no notes (found in live testing).

## Limits on Resurrection
- **Creature preferences work:** Resurrection's creature editor (`creatures.php`) lists each module's `prefs-creatures`
  and saves them with typed checks (`lib/typed_editor.php`).
- Creatures added by other modules or events have no creature row, so they never drop items (as before, their ids
  had no preferences).
- The drop is decided after each foe is killed, inside the forest's fight; the text shows on the fight's result.

## Original
The unconverted module and its documentation: [`classic-lotgd/creature_weapondrop.php`](../../classic-lotgd/creature_weapondrop.php),
[`docs/modules/creature_weapondrop.md`](../../docs/modules/creature_weapondrop.md).
