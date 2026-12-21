# Realm Flavor

`realmflavor.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A text-only forest event (chance 10) that shows one of 20 short atmospheric scenes: noises, dragon tracks, a raiding
party, fairies playing and so on. It has no effect on the player. The names some scenes use (a building, two groups
of warriors, an evil woman, a creature, friendly creatures, a spellcaster) are settings, so they can fit the realm.

## Installing on Resurrection
1. Unzip `realmflavor.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `realmflavor.php` in `modules/` and this README in `docs/realmflavor/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `realmflavor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'realmflavor'` to `resurrection_bundled_modules()` and
   `'realmflavor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Default | Description |
|---|---|---|---|
| `building` | text | `` `^Elf Treehouse `` | Name of an abandoned building |
| `name1` | text | `` `6Dwarf Knights `` | A race's knights (plural) |
| `name2` | text | `` `@Troll Warriors `` | A race's warriors (plural) |
| `name3` | text | `` `3old Gypsy woman `` | The realm's evil female |
| `name4` | text | `` `@Basilisk `` | A deadly foul creature |
| `name5` | text | `` `%Fairies `` | Friendly joyful creatures (plural) |
| `spellcaster` | text | `` `3Druid `` | A spellcaster |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/realmflavor/realmflavor.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- Nothing else needed changing.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/realmflavor.php`](../../classic-lotgd/realmflavor.php),
[`docs/modules/realmflavor.md`](../../docs/modules/realmflavor.md).
