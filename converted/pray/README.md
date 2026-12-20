# Praying to Ramius

`pray.php` · **Category:** Graveyard Specials · **Version:** 1.0.1 · **Author:** Steve McCorry, Cleaned by: Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A graveyard event where a dead player may stop and pray to Ramius. Praying gives a 2 in 3 chance to gain `favor`
favor (10 by default) and a 1 in 3 chance to lose that much, or all favor if the player has no more than that.
Choosing to move on does nothing.

## Installing on Resurrection
1. Unzip `pray.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `pray.php` in
   `modules/` and this README in `docs/pray/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `pray` 1.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'pray'` to `resurrection_bundled_modules()` and
   `'pray' => '1.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| favor | Favor gained or lost by praying to Ramius | int | 10 |

## Changes from the original
- Version raised from 0.1 to 1.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 1.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/pray/pray.zip>). Nothing else changed from the tested 1.0.
- Added the entry guard.
- Dropped the closing `?>` at the end of the file.
- Removed the `<br>` from the author text (author text is shown escaped).
- Cast the `favor` setting to an integer (a `''` setting is a TypeError in PHP 8 arithmetic).

## Limits on Resurrection
- Graveyard events only fire when the game's `gravechance` setting is above 0 (it defaults to 0); this was also true in 1.1.2.
- The choices stay GET links, as the bundled random events' do.

## Original
The unconverted module and its documentation: [`classic-lotgd/pray.php`](../../classic-lotgd/pray.php),
[`docs/modules/pray.md`](../../docs/modules/pray.md).
