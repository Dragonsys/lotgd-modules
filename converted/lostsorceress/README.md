# Lost Sorceress

`lostsorceress.php` · **Category:** Forest Specials · **Version:** 3.0.1 · **Author:** shadowblack

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A forest event: the player meets a lost young sorceress and can help her to the village, leave her, or rob her. Helping
can bring gold, gems, a hit point, charm, a forest fight or a Strength Potion buff; robbing brings one of many random
results (gold, gems, potions good and bad, magic dust that can heal, weaken, enrage, give experience or kill, or favor
with Ramius). With the alignment module active and `affect` on, helping raises alignment, robbing lowers it and leaving
her moves an evil or good player toward neutral.

## Installing on Resurrection
The alignment effects need the converted Alignment Core (`alignment`); without it the event runs without them.

1. Unzip `lostsorceress.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `lostsorceress.php` in `modules/` and this README in `docs/lostsorceress/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lostsorceress` 3.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lostsorceress'` to `resurrection_bundled_modules()` and
   `'lostsorceress' => '3.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| buff1 | Strength Potion survives new day | 0 |
| buff2 | Weakness Potion survives new day | 0 |
| buff3 | Berserk Rage survives new day | 0 |
| affect | Event affects alignment (if the alignment module is active) | 1 |
| alignbad | Alignment lost for robbing | 1 |
| aligngood | Alignment gained for helping | 1 |
| alignneut | Alignment moved toward neutral for leaving | 1 |

No player preferences.

## Changes from the original
- Version raised from 2.0 to 3.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 3.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lostsorceress/lostsorceress.zip>). Nothing else changed from the tested 3.0.
- Added the entry guard; removed the closing `?>`.
- The unconditional `require_once("./modules/alignment/func.php")` at the top of the file (a fatal error without the
  alignment module's folder; the doc's Notes) is gone. `modules/alignment/func.php` is loaded only inside the three
  branches that change alignment, which already run only while the alignment module is active. No `requires` entry:
  alignment stays optional, as in the original.
- The alignment is read with `get_align()` (an integer, the midpoint for a stored "none"; `"none" + 1` was a TypeError
  on PHP 8), and the thresholds and the `align*` settings are cast to integers. The `alignneut` reads name the module.
- The colour codes were removed from the three buff setting labels (Resurrection prints them as text in a label).
- Values that cannot go below 0 on strict MariaDB (unsigned columns) are kept at 0 or more: the vial that loses a
  forest fight (the doc's Notes: no floor there), the vials that lose a hit point or a charm point, and the magic dust
  that takes 1 or 5-10 maximum hit points. The dust cases that already floored turns at 0 do it in one step.
- The dust's "lose 1 permanent hit point" line passed the undefined `$hploss` to `output()` (an undefined variable is
  fatal on Resurrection); the extra argument is removed (the text has no placeholder).
- Death by the dust keeps experience a whole number (`(int)round(experience * 0.9)`).

## Limits on Resurrection
- The `cities` check (capital/city wording) never matches on Resurrection, which has no Cities module; the village
  wording is used, as without Cities in 1.1.2.
- The robbery text ("you have some fun with the sorceress") and the "loose" typos are kept as written; some admins may
  find the robbery text inappropriate.
- The death result (dust, 1 in 160 robberies) kills the player inside the event as in 1.1.2, with its own news line and
  losses (10% experience, all gold on hand), not the forest's.

## Original
The unconverted module and its documentation: [`classic-lotgd/lostsorceress.php`](../../classic-lotgd/lostsorceress.php),
[`docs/modules/lostsorceress.md`](../../docs/modules/lostsorceress.md).
