# Small Hut

`smallhut.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event, converted by its author from a 0.9.7 event. A player below maximum hitpoints may enter a small
hut; inside is an empty hut, bones, a hunter's gear, a sick woman, or a peasant woman who offers Dandelion tea. The tea
heals `minhp`, a random `minhp`-`maxhp`, all hitpoints, or nothing. A player at full hitpoints just walks on.

## Installing on Resurrection
1. Unzip `smallhut.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `smallhut.php` in `modules/` and this README in `docs/smallhut/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `smallhut` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'smallhut'` to `resurrection_bundled_modules()` and
   `'smallhut' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| minhp | range 1-20 | Minimum hitpoint gain | 1 |
| maxhp | range 2-50, step 2 | Maximum hitpoint gain | 10 |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/smallhut/smallhut.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; removed the closing `?>`.
- `minhp` and `maxhp` are read as integers, and the random gain is cast to an integer (`e_rand()` returns a float when
  both ends are equal).
- A player at full hitpoints was trapped: the event stayed pending, so "Return to Forest" showed the hut again every
  time. The event now ends there.

## Limits on Resurrection
None known. As in the original, the tea can heal slightly above maximum hitpoints, and "Return to Forest" is offered
while the tea is pending (going back to the forest then shows the hut again).

## Original
The unconverted module and its documentation: [`classic-lotgd/smallhut.php`](../../classic-lotgd/smallhut.php),
[`docs/modules/smallhut.md`](../../docs/modules/smallhut.md).
