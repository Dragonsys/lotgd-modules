# Lodge DK Point Reset

`lodgedkpointreset.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points the player takes back all spent dragon points and spends them again on the game's
own Dragon Points page. The price is `pointscost` (default 500) times the number of resets already made plus one, so it
rises with each reset. The offer shows how the points are spread over attack, defense, forest fights and hitpoints.

## Installing on Resurrection
1. Copy `lodgedkpointreset.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `lodgedkpointreset` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'lodgedkpointreset'` to `resurrection_bundled_modules()` and
   `'lodgedkpointreset' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| pointscost | Donation points for the first reset (times resets + 1 after that) | 0 to 1000 in steps of 50 | 500 |

| Preference | Description | Type | Default |
|---|---|---|---|
| resets | How often the player has used it | whole number 0-1000000 | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lodgedkpointreset/lodgedkpointreset.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`; the colour code was removed from the author text.
- **The reset really resets, and the bonuses do not double.** The original called a server function that does not exist in
  Resurrection. The reset now takes the stats the points gave back (5 maximum hitpoints per hitpoints point, 1 attack, 1
  defense; never below 1 maximum hitpoint or 0 attack and defense), holds the current hitpoints to the new maximum, and
  removes the points from the list. The player spends them again on the game's Dragon Points page, and the stats come
  back exactly, once. Forest fights are paid each new day from the list.
- **Resetting is a POST that spends the points correctly** (scope `lodgedkpointreset-reset`): one-use token bound to the stats
  and the list shown, points and "something to reset" rechecked on the locked account, refusals with a way back, a negative
  price counted as 0, the reset written to the debug log. The price rises with each reset.
- **The Shinobi extra stats (strength, intelligence, wisdom, dexterity, constitution) were dropped from the display.** The
  table shows attack, defense, forest fights and hitpoints only, plus the count of points of other kinds.
- Points of any other kind (from other modules) stay spent and are named in the offer; if they are all that is left, nothing
  is offered.
- The Lodge entry is always a link (the original greyed it out with an empty link, which the game does not draw); the page says
  what is missing. There is no level rule, as in the original.

## Limits on Resurrection
The original's `pointsdesc` hook was commented out and stays unregistered, so the points list does not mention this item (the
code for it is kept). Points spent on something other than hitpoints, attack, defense or forest fights are kept.

## Original
The unconverted module and its documentation: [`modules/lodgedkpointreset.php`](../../modules/lodgedkpointreset.php),
[`docs/modules/lodgedkpointreset.md`](../../docs/modules/lodgedkpointreset.md).
