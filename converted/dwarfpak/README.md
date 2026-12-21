# Dwarf Pak

`dwarfpak.php` · **Category:** Forest Specials · **Version:** 3.0.2 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Seven small forest events about dwarves (or whoever the `nameset` setting names), shown in a fixed rotation: each time
the event fires, the player gets the next one (a sleeping dwarf, one stuck in a snare, a dazed one, a carcass, a dwarf
village where half your gold is stolen, one under a fallen tree, and remains under a tree). Most give a little gold.
With the Alignment Core module some outcomes depend on, and change, the player's alignment.

## Installing on Resurrection
The Alignment Core (`alignment`) is optional. Without it the player is treated as evil in the events that ask.

1. Unzip `dwarfpak.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dwarfpak.php` in `modules/` and this README in `docs/dwarfpak/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dwarfpak` 3.0.2 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dwarfpak'` to `resurrection_bundled_modules()` and
   `'dwarfpak' => '3.0.2'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldset | Gold to gain or lose (2-100); some events multiply it by the player's level | 20 |
| nameset | Who appears in these events | `` `6Dwarf `` |

| Player preference | Description | Default |
|---|---|---|
| event | Which of the 7 events comes next | 1 |

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.2 removes the `turnset` setting, which no event ever used (the module's behaviour is unchanged).
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dwarfpak/dwarfpak.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; removed the closing `?>`.
- Removed the stray `</a>` from the author.
- The note "The name setting can be whoever, dwarf is default" had a comma, which split it into a label and an
  unknown setting type, so the module could not be configured; the comma is now a dash.
- `nameset` is declared as `string` (it had an empty type, which the game reads as text anyway).
- **Alignment is optional and read through the converted Alignment Core.** With `alignment` active, the module loads
  `modules/alignment/func.php` and uses `get_align()` and the `evilalign`/`goodalign` settings (as integers); a +1 or
  -1 change is stored with `set_module_pref('alignment', get_align() ± 1, 'alignment')`. Without it, 1.1.2 read
  undefined variables (warnings, which stop the page on Resurrection) and so ran the evil branches; now the player is
  treated as evil (alignment 0, thresholds 33/66) and no alignment is changed (the original still wrote an
  `alignment` pref for a module that was not there).
- Without alignment the evil branch now runs in every event that asks. In 1.1.2 two events did more by accident,
  because `null >= null` is true: the dwarf village (event 5) printed both the evil and the good line, and the dwarf
  under the tree (event 6) took the good branch. Both pay the same gold either way (event 5 none, event 6
  level × `goldset`); only the text differs.
- Settings, the pref and gold amounts are cast to integers (`round()` returned floats; settings are text); the gold
  taken in the dwarf village is kept at 0 or more.
- Three texts built the dwarf's name into the format string (`"... $who"`); it is now passed as a `%s` argument, so a
  `%` in `nameset` cannot break the page. The printed text is the same.
- The dwarf village's theft line (event 5) ended with a lone colour backtick (`` `2!` ``), which Resurrection's output
  refuses (the page stopped with an error whenever 10 or more gold was stolen). The stray backtick is removed; the
  printed text is the same.

## Limits on Resurrection
- Without the Alignment Core the good and neutral outcomes never happen (the player always counts as evil), as in
  1.1.2 apart from the two accidents above.

## Original
The unconverted module and its documentation: [`classic-lotgd/dwarfpak.php`](../../classic-lotgd/dwarfpak.php),
[`docs/modules/dwarfpak.md`](../../docs/modules/dwarfpak.md).
