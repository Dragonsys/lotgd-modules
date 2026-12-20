# Dragon PowerUp

`dragonup.php` · **Category:** Dragon · **Version:** 2.0.1 · **Author:** Kevin Hatfield changes by Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
For players with two or more dragon kills, the Green Dragon is replaced by one of five named variants, picked at
random, with its own name, weapon and changed stats (more or fewer hitpoints, level 17, or lower attack). The player is
told "It's not the Green Dragon... it is the X", and the choice is written to the debug log.

## Installing on Resurrection
1. Unzip `dragonup.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `dragonup.php` in `modules/` and this README in `docs/dragonup/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dragonup` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dragonup'` to `resurrection_bundled_modules()` and
   `'dragonup' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| dragonone | Dragon #1 name | text | Green Dragon of Kemsley |
| dragononew | Dragon #1 weapon | text | Ravaging Claws |
| dragontwo | Dragon #2 name | text | Green Dragon of the Keep |
| dragontwow | Dragon #2 weapon | text | Blinding Poison |
| dragonthree | Dragon #3 name | text | Green Dragon of the North |
| dragonthreew | Dragon #3 weapon | text | Freezing Winds |
| dragonfour | Dragon #4 name | text | Green Dragon of Kemsley |
| dragonfourw | Dragon #4 weapon (labelled "Name") | text | Fiery Breath of Despair |
| dragonfive | Dragon #5 name | text | Green Dragon of Lorz |
| dragonfivew | Dragon #5 weapon (labelled "Name") | text | Diseased Breath |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragonup/dragonup.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Removed the HTML link from the author text (author text is shown escaped).
- Cast the player's hitpoints and dragon kills and the dragon's health and attack to integers before arithmetic, with
  `?? 0` for the dragon's fields; the name and weapon are cast to strings.

## Limits on Resurrection
- Kept as in the original: variants 2 and 3 can make the dragon easier than normal, and variant 3's attack can be a
  fraction (dragon kills / 2); the battle code accepts that. The dragon is not an account row, so the unsigned-column
  rule does not apply; its health stays positive (the base dragon has at least 300).
- The weapon labels for dragons 4 and 5 still say "Name", as in the original.

## Original
The unconverted module and its documentation: [`classic-lotgd/dragonup.php`](../../classic-lotgd/dragonup.php),
[`docs/modules/dragonup.md`](../../docs/modules/dragonup.md).
