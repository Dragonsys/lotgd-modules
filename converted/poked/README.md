# Poked

`poked.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Robert

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event: someone pokes the player and runs off. A quarter of the time it is one of five named people
(set in the settings, default Seth, Violet, Cedrik, Ramius and Sir Robert), which makes a news line and has an
effect: 1 in 5 each the player gains `reward` charm, loses `reward` hitpoints (only if they have more than that) or
finds `reward` gold; otherwise nothing happens. The other times a fairy, a small boy or a goblin pokes them, with no
effect.

## Installing on Resurrection
1. Unzip `poked.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `poked.php` in
   `modules/` and this README in `docs/poked/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `poked` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'poked'` to `resurrection_bundled_modules()` and
   `'poked' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| name1 - name5 | Names of the people who can poke the player | text | `` `6Seth``, `` `%Violet``, `` `3Cedrik``, `` `4Ramius``, `` `&Sir Robert`` |
| reward | Charm, gold or HP gained or lost | range 1-10 | 1 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/poked/poked.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The effects now apply.** `poked()` did not declare `global $session`, so in 1.1.2 the charm, gold and hitpoint
  changes went to a local variable and were lost (and the HP check always read 0, so it always said "being poked had
  no effect"). It now declares it, so the named poker's effect happens as the texts say: +`reward` charm,
  -`reward` hitpoints (only when the player has more than `reward`, so never below 1), or +`reward` gold.
- `reward` is cast to an integer (settings are stored as text; PHP 8 refuses text in arithmetic).
- The settings are read with the module named in `get_module_setting()`; `$who` starts empty.
- The news line passes the two names as arguments (`addnews("... %s ... %s", $name, $who)`) instead of putting them
  into the format text, so a `%` in a name cannot break it.

## Limits on Resurrection
- None known. As in the original, the hitpoint loss only happens to a player with more than `reward` hitpoints.

## Original
The unconverted module and its documentation: [`classic-lotgd/poked.php`](../../classic-lotgd/poked.php),
[`docs/modules/poked.md`](../../docs/modules/poked.md).
