# The Strange Rock

`rock.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Lurch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A small forest event with no choices: the player trips over a strange rock. One time in four it is full of gold
(level x 15 gold); one time in four the thrown rock bounces off a tree into the player's head, costing a charm point,
with a news line; otherwise the player leaves it or nothing more happens.

## Installing on Resurrection
1. Unzip `rock.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts `rock.php` in
   `modules/` and this README in `docs/rock/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `rock` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'rock'` to `resurrection_bundled_modules()` and
   `'rock' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That
   skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rock/rock.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- The charm point is taken only if the player has one. Charm is an unsigned column: strict MariaDB refuses a negative
  value and the page dies (1.1.2 on non-strict MySQL stored 0).
- Removed the event's extra `page_header()` call (no title): it renamed the forest page to the game's default title
  while the event showed.
- The gold find's debug log line was `debuglog("Recieved %s gold ...", $gold)`: debuglog() takes no format values, so the
  text kept a literal `%s` and the amount was stored as the log's target player. The amount is now in the text and
  the line has no target.
- A roll of 4 (of 1-4) showed only the opening text; it now ends like the 3 (leaving the rock), so gold and charm
  keep their 1 in 4 chances.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`classic-lotgd/rock.php`](../../classic-lotgd/rock.php),
[`docs/modules/rock.md`](../../docs/modules/rock.md).
