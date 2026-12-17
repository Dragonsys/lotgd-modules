# Energy Potion

`energypotion.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 30) a player drinks a potion that usually gives one extra forest
fight. A roll of 0-100 decides: at or below `zchance` (10) nothing happens; up to `zchance` + `echance` (30) the player
gets 2 fights and a further `echance`% chance for each remaining slot up to `fcount` (3); anything else gives 1 fight.
There is no daily limit.

## Installing on Resurrection
1. Copy `energypotion.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `energypotion` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'energypotion'` to `resurrection_bundled_modules()` and
   `'energypotion' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| fcost | Donation cost for buying the potion | whole number 0-1000000 | 30 |
| fcount | Most fights one potion can give | whole number 1-20 | 3 |
| zchance | Percent chance for 0 fights | whole number 0-100 | 10 |
| echance | Percent chance for an extra fight | whole number 0-100 | 20 |

| Preference | Description | Type | Default |
|---|---|---|---|
| numbought | How many potions the player has bought over time | whole number | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/energypotion/energypotion.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly.** The original's "Yes" page drank the potion and took the points
  on any visit to its address and never checked the points, so a direct link gave fights without points, over and over.
  The Lodge link now opens the offer with one button, a form with the game's one-use action token (scope
  `energypotion-buy`). The purchase, the roll and the turns run in `resurrection_player_mutation()` and check again, on
  the locked account, that the player has the points. A bare GET of the confirming address, a form sent twice, a form
  from before the points were spent elsewhere, and a forged post change nothing.
- A form pressed after the game day has rolled over is refused: the new day sets the day's fights afresh, so the
  potion's fights would have been lost.
- **The points list now shows the potion.** The hook was registered as `pointsdesc` but the code handled
  `pointsdescr`, so the line never appeared; it is handled under the right name and counts once (the original would
  have counted twice).
- The result is held to the `fcount` limit: the original's 2-fight band ignored it (a maximum of 1 still gave 2).
- A price of 0 or less still sells nothing, as in the original ("a hard time understanding you"); the `fcost` setting
  is now a whole number from 0 to 1000000, and the other three are bounded the same way.
- The purchase and the fights gained are written to the debug log. The `debug("Val: ...")` lines were dropped.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/energypotion.php`](../../modules/energypotion.php),
[`docs/modules/energypotion.md`](../../docs/modules/energypotion.md).
