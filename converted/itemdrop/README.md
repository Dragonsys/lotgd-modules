# Item Drop Module

`itemdrop.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Turock

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Creatures killed by veteran players occasionally drop a rare weapon or armour that replaces the player's current one.
After each battle victory, a player with more than `weaponmindks` dragon kills who has not found a rare weapon this DK
has a 1 in `weaponchance` chance of one of 14 configurable weapons; armour works the same way. The find is equipped at
once and a news line is posted. A dragon kill clears the "found" flags so new items can drop again.

## Installing on Resurrection
1. Unzip `itemdrop.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `itemdrop.php` in `modules/` and this README in `docs/itemdrop/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `itemdrop` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'itemdrop'` to `resurrection_bundled_modules()` and
   `'itemdrop' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| armorchance | 1 in N chance for armour | int | 1000 |
| armormindks | Armour drops only above this many DKs | int | 1 |
| weaponchance | 1 in N chance for a weapon (its label says "armor") | int | 1000 |
| weaponmindks | Weapons drop only above this many DKs | int | 1 |
| armor1 ... armor14 | Rare armour names | text | Golden Hauberk, Mithril Plate, ... |
| armor1def ... armor14def | Rare armour defense | int | 17-20 |
| armor1value ... armor14value | Rare armour value | int | 15000-19500 |
| weapon1 ... weapon14 | Rare weapon names | text | Shortsword Sting, Sword of Torm, ... |
| weapon1atk ... weapon14atk | Rare weapon attack | int | 16-19 |
| weapon1value ... weapon14value | Rare weapon value | int | 16000-22000 |

| Preference | Description | Type | Default |
|---|---|---|---|
| userhasweapon | Found a rare weapon this DK | bool | 0 |
| rareweaponname / rareweaponatk / rareweaponvalue | Details of the found weapon | text / int / int | none / 0 / 0 |
| userhasarmor | Found rare armour this DK | bool | 0 |
| rarearmorname / rarearmordef / rarearmorvalue | Details of the found armour | text / int / int | none / 0 / 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/itemdrop/itemdrop.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Removed `require_once("common.php");` at the top of the file (the game has already loaded it; a module file must
  not load the game's entry file).
- Dropped the closing `?>` at the end of the file.
- Cast the chance and minimum-DK settings to integers (`e_rand()` calls `round()`, which throws a TypeError on `''`
  in PHP 8).
- Cast each item's attack/defense and value to integers before they go into the player's weapon and armour fields,
  and the names to strings.
- Item names are cut to 50 characters (the `weapon` and `armor` account columns hold 50; a longer name set in the
  settings would make the page die on strict MariaDB).
- The new attack and defense totals are kept at 0 or more with `max(0, ...)` (unsigned columns on strict MariaDB).

## Limits on Resurrection
- `battle-victory` fires on every kind of victory (not only forest fights), as in 1.1.2.
- Unchanged from the original (listed in the doc's Notes): the drop replaces the current gear even if it is better; the
  minimum DK check is "greater than"; default armour #5 is named "Mithril Sword"; the `weaponchance` label says
  "armor".

## Original
The unconverted module and its documentation: [`classic-lotgd/itemdrop.php`](../../classic-lotgd/itemdrop.php),
[`docs/modules/itemdrop.md`](../../docs/modules/itemdrop.md).
