# commentblock Module

`commentblock.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Cuts down moderation work on a small server (it was written for tournament play) by hiding some social areas. In the
village it removes the Curious Rock and Clan Halls links; in the inn it removes "Converse with patrons" while the
`clanblock` setting is on; and it blocks the Grassy Field and Dark Horse Tavern comment sections.

## Installing on Resurrection
1. Unzip `commentblock.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `commentblock.php` in `modules/` and this README in `docs/commentblock/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `commentblock` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'commentblock'` to `resurrection_bundled_modules()` and
   `'commentblock' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php`
   instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| clanblock | Block Clans Nav? (bool; actually switches the inn's "Converse with patrons", see below) | 1 |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/commentblock/commentblock.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- Read `$args['section']` in the `blockcommentarea` hook with `?? ''` (defensive; the game always passes it).

## Limits on Resurrection
- As in the original, the `clanblock` setting switches the inn's "Converse with patrons" link, while the Clan Halls
  link is always hidden. This is the original's behaviour and was kept unchanged.
- Only links are hidden: the Curious Rock, the clan halls and the inn conversation still open if reached another way.
- Resurrection has no Grassy Field (it came with modules it does not bundle), so that block only matters if such a
  module is added; the Dark Horse Tavern's etchings (`darkhorse`) are blocked.

## Original
The unconverted module and its documentation: [`classic-lotgd/commentblock.php`](../../classic-lotgd/commentblock.php),
[`docs/modules/commentblock.md`](../../docs/modules/commentblock.md).
