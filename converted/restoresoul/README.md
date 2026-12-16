# Restore Soul from Graveyard

`restoresoul.php` · **Category:** Shades · **Version:** 2.0.1 · **Author:** SexyCook

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A dead player at the graveyard can pay favour to Ramius to have their soul points restored to the most a soul can hold
(5 x level + 50). The price is 10 favour for a soul with no soul points left, scaled down to the soul points missing. The link
"Restore Your Soul (N favor)" is on the graveyard page under "Ramius". A player without the favour is cursed and thrown out;
one whose soul is full is told off.

## Installing on Resurrection
1. Copy `restoresoul.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `restoresoul` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'restoresoul'` to `resurrection_bundled_modules()` and
   `'restoresoul' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
None.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/restoresoul/restoresoul.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`; the `require_once("common.php")` at the top (the game has already loaded
  it) was removed, and `lib/villagenav.php` is loaded for the way back a living visitor gets.
- **The restore is a POST.** The original's page took the favour and filled the soul as soon as the link was followed (it did
  check that the soul was low and the favour enough), so the address could be used by anyone who knew it, by a living
  player, and again after any change in between. The link now opens a page that names the price, with one button,
  "Restore Your Soul (N favor)", a form with the game's one-use action token (scope `restoresoul-restore`), run in
  `resurrection_player_mutation()`. It checks again that the player is dead, the soul is below the most and the favour covers
  the price, and sets the soul points to exactly the most (never above). A bare GET, a form sent twice, a form from before
  the favour, the soul points or the level changed, one from before a new day and a forged post change nothing.
- The link is shown only to a dead player at the graveyard page itself (`footer-graveyard` also runs on the torment's
  fight pages and in events): not while a torment is in progress or an event is open, and only when the price is above 0
  (the original's `$act != "attack"` test is gone, as `$act` is not set by the game).
- The price and the most are whole numbers; a soul with more than the most (a level that went down) is counted as full.
- The page's own "Look for Something to Torment" link was removed: the graveyard's search is a form, not a link, in
  Resurrection, so the link would only show the graveyard page again. The page offers the Graveyard, the list of warriors, the Shades and the
  Mausoleum.
- A living visitor is turned away.

## Limits on Resurrection
- The game's Mausoleum has its own "Restore Your Soul" (the same price formula), so this module's link on the graveyard
  page is a second way to the same thing.

## Original
The unconverted module and its documentation: [`modules/restoresoul.php`](../../modules/restoresoul.php),
[`docs/modules/restoresoul.md`](../../docs/modules/restoresoul.md).
