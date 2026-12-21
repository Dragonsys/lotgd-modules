# Lady or Gentleman

`ladyorgent.php` · **Category:** Village Specials · **Version:** 2.0.1 · **Author:** Qwyxzl

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A village event: a gentleman (seen by female players) or a lady (seen by male players) passes through the square, and
may drop a green dragon ornament or earring. The player can leave it, or pick it up and then return it (news line,
chance of +1 alignment, chance of a gem as a reward) or keep it (news line, chance of -1 alignment, chance the item
holds a gem). The drop chance is a flat `chance`% when `dkmax` is 0, otherwise it falls from 100% at `dkmin` dragon
kills to 0% at `dkmax`. A gem blocks further drops until the next new day.

## Installing on Resurrection
1. Unzip `ladyorgent.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `ladyorgent.php` in `modules/` and this README in `docs/ladyorgent/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `ladyorgent` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'ladyorgent'` to `resurrection_bundled_modules()` and
   `'ladyorgent' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkmin | DK at which drops start (int) | 0 |
| levelmin | Level (at exactly `dkmin` DKs) at which drops start (range 1–15) | 1 |
| dkmax | DK at which drops stop, 0 for never (int) | 0 |
| chance | Drop chance if `dkmax` = 0 (range 5–100) | 50 |
| gemchance | Chance of a gem if the item drops (range 5–100) | 100 |
| align | Chance of an alignment change, if the alignment module is active (range 5–100) | 50 |

| Preference | Description | Default |
|---|---|---|
| gotreward | Has player received a gem today? (bool) | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ladyorgent/ladyorgent.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- `$rewardmessage` was appended to (`.=`) before it existed, an undefined-variable warning that is fatal on
  Resurrection on every run of the event; it is now initialised to `""` first.
- Settings and the `gotreward` pref are cast to integers before comparisons (PHP 8: an empty value no longer compares
  as 0).
- `gotreward` is set to `0`/`1` instead of `false`/`true` (stored as `""`/`"1"` before; same meaning, and `0` fits the
  bool type the Accounts editor checks).

## Limits on Resurrection
- The alignment change needs the `alignment` module, which Resurrection does not bundle; without it that part is
  skipped (as the original does when it is not installed).
- The `changesetting` hook is registered but not handled (as in the original); harmless, kept.
- `does_item_drop()` keeps its unprefixed global name; another module defining the same function would clash (none in
  this collection does).
- With the defaults, keeping the item is as rewarding as returning it (doc Notes); unchanged.

## Original
The unconverted module and its documentation: [`classic-lotgd/ladyorgent.php`](../../classic-lotgd/ladyorgent.php),
[`docs/modules/ladyorgent.md`](../../docs/modules/ladyorgent.md).
