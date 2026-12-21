# Modify Creature Stats

`creaturestats.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Adds fields to the creature editor so an admin can add or subtract hit points, attack, defence and gold for single
forest creatures without changing the base creature formula. When the creature is met in the forest, the amounts
are added (negative values subtract); gold cannot go below 0, and hit points, attack and defence not below 1. A gem
chance field is also offered (see Limits).

## Installing on Resurrection
1. Unzip `creaturestats.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `creaturestats.php` in `modules/` and this README in `docs/creaturestats/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `creaturestats` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'creaturestats'` to `resurrection_bundled_modules()` and
   `'creaturestats' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None. Creature preferences (creature editor, "Modify Creature Stats"):

| Preference | Description | Default |
|---|---|---|
| addhit | Add how many hit points? | 0 |
| addatk | Add how much attack? | 0 |
| adddef | Add how much defense? | 0 |
| addgold | Add how much gold? | 0 |
| addgem | Add how much chance to finding a gem from this creature? (no effect, see Limits) | 0 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/creaturestats/creaturestats.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- Each stored amount and each creature value is cast to an integer before adding (a stored value is text, and
  non-numeric text in arithmetic is a TypeError in PHP 8). The hook does nothing if the creature has no `creatureid`.
- The object preferences are read with the module named (`"creaturestats"`), not the most recent module.
- `alter-gemchance` reads `$args['type']` with `?? ''`: Resurrection passes only `chance`, so the original's
  `$args['type']` was an undefined key (fatal) on every forest victory.
- The editor notes have their colour codes and line breaks removed (setting labels must not use them), and the gem
  note says that the gem chance has no effect on Resurrection.

## Limits on Resurrection
- **Gem chance does nothing.** Resurrection's `forestvictory()` calls `alter-gemchance` with only `chance` (no `type`,
  no `creatureid`), like stock 1.1.x, so the module cannot tell which creature was killed and leaves the chance alone.
  The `addgem` field is still shown and saved. (Stock code also reads the chance as "1 in N", so adding to it would
  make gems rarer, not more common.)
- Hit points, attack, defence and gold work: they are applied in `creatureencounter`, which Resurrection fires from
  `buffbadguy()` for every creature a forest search finds.
- Test in a live game: in the creature editor give a level-1 creature `addhit` 100 and `addgold` 500, then search the
  forest at level 1 until you meet it; its hit points on the foe card should be about 100 higher.

## Original
The unconverted module and its documentation: [`classic-lotgd/creaturestats.php`](../../classic-lotgd/creaturestats.php),
[`docs/modules/creaturestats.md`](../../docs/modules/creaturestats.md).
