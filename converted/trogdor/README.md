# Trogdor the Burninator

`trogdor.php` · **Category:** Forest Specials · **Version:** 2.0.1 · **Author:** Chris Vorndran

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A joke forest event (a nod to Homestar Runner's Trogdor): the player finds a shimmering light in a clearing and can
investigate it or walk away. Investigating draws Trogdor: 1 time in 3 he burninates the player (they die, their burn
count goes up and a news line is posted), otherwise it is his birthday and he gives them a gem. A Hall of Fame page,
**BURNiNATiON Ranks**, lists the 25 most-burninated players.

## Installing on Resurrection
1. Copy `trogdor.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `trogdor` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'trogdor'` to `resurrection_bundled_modules()` and
   `'trogdor' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

| Preference | Description | Type | Default |
|---|---|---|---|
| burn | Times this player has been burninated | int | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/trogdor/trogdor.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The death** is the event's own, as the bundled Glowing Stream event kills: `alive` off, hitpoints 0, the event
  ended and a news line. As in the original, no gold or experience is lost (the joke text is kept). The original's
  "Return to the Shades" link is now "Daily News", which takes the dead player on to the Shades, as the game's own
  event deaths do.
- **Hall of Fame:** the query binds the module and preference names as parameters (no values in SQL text). The table
  uses the game's grid classes instead of `width` and `bgcolor` (refused by the Content Security Policy), and
  `<big>` became the `larger` presentation class. Header labels are escaped; names and counts are passed to
  `output_notl()` as arguments instead of being written into the format string. The player's own row is highlighted
  by account id instead of by name. A Hall of Fame page with an unknown `op` now offers "Return to HoF" instead of
  leaving the player with no link.
- `increment_module_pref()` names the module; the event roll is cast to an integer; `op` is read as text.

## Limits on Resurrection
- The death is the module's own, not the forest's: no "slain in the forest" news line, and no gold or experience loss,
  as in the original. With chance 100 and a 1-in-3 death on Investigate, consider lowering the event's chance.
- As in the bundled events, the choices stay GET links (the brief's rule 7 allows that for events).

## Original
The unconverted module and its documentation: [`modules/trogdor.php`](../../modules/trogdor.php),
[`docs/modules/trogdor.md`](../../docs/modules/trogdor.md).
