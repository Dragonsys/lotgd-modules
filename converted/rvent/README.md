# Random Events

`rvent.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A flavour forest event with five short scenes (a rabbit hole, a wounded peasant, an abandoned wagon, bandits robbing
travellers, the sheriff's posse). The text and a small reward (1-3 gold or favor, or the loss of a turn) depend on
whether the player is good, evil or neutral according to the alignment module; without that module every player is
neutral.

## Installing on Resurrection
1. Unzip `rvent.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `rvent.php` in
   `modules/` and this README in `docs/rvent/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rvent` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rvent'` to `resurrection_bundled_modules()` and
   `'rvent' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rvent/rvent.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- `$alignment`, `$good` and `$evil` were undefined when the alignment module is not active (an undefined variable is
  fatal on Resurrection). They now start at 0, which keeps every player neutral, as the original's comparisons of
  undefined values did. With alignment active they are read as integers.
- The rabbit hole's lost turn never takes turns below 0 (`turns` is unsigned on strict MariaDB).
- The roll is 1-10, but the cases were 1/7, 2/7, 3/8, 4/9 and 5/10: a 6 showed an empty event and the second 7 was
  never reached. The peasant case is now 2/6, so each of the five events has the same 1 in 5 chance.

## Limits on Resurrection
- Resurrection does not ship the alignment module, so unless you add a converted one every player gets the neutral
  text and reward.
- As in the original, `case 7` is listed twice (the peasant scene only appears on a roll of 2) and a roll of 6 shows
  nothing. Left unchanged, as it does not break anything.

## Original
The unconverted module and its documentation: [`classic-lotgd/rvent.php`](../../classic-lotgd/rvent.php),
[`docs/modules/rvent.md`](../../docs/modules/rvent.md).
