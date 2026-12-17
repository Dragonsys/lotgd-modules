# Dragon points reset

`dragonpoints.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** ShadowRaven

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 1000) a level 15 player who has spent dragon points on hitpoints, attack,
defense or forest fights takes all of them back and spends them again on the game's own Dragon Points page. The points list
marks it "Limited time only" while the `limited` setting is on.

## Installing on Resurrection
1. Copy `dragonpoints.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `dragonpoints` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'dragonpoints'` to `resurrection_bundled_modules()` and
   `'dragonpoints' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Donation points for a reset | whole number 0-1000000 | 1000 |
| limited | Show the "Limited time only" mark in the points list | yes/no | yes |

| Preference | Description | Type | Default |
|---|---|---|---|
| times | How many times the player has reset | whole number 0-1000000 | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragonpoints/dragonpoints.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`; the colour code was removed from the author text.
- **The bonuses no longer double.** The original emptied the list of spent points and let the player spend them again, but
  spending adds the hitpoints, attack and defense again while the old ones stayed until the next dragon kill. The reset now
  takes the old bonuses back first: 5 maximum hitpoints for each hitpoints point, 1 attack for each attack point, 1 defense
  for each defense point (never below 1 maximum hitpoint, nor below 0 attack and defense), and the current hitpoints are
  held to the new maximum. Forest fights are paid each new day from the list, so removing the points is all that they need.
  Respending the same points gives back exactly the same stats.
- **Resetting is a POST that spends the points correctly** (scope `dragonpoints-reset`): the one-use token is bound to the
  stats and the list the offer was made on, and the level (15), the points and "something to reset" are rechecked on the
  locked account. A bare GET, a form sent twice, a stale form and a forged post change nothing. A negative price counts as 0.
  The offer says what will be taken back.
- Points of any other kind (added by other modules, whose effects cannot be undone here) stay spent and are named in the offer.
- The next page after a reset is the game's own Dragon Points page (the unspent points make a new day due), so the respend
  uses the game's own rules. The original's extra `lasthit` handling is not needed and was dropped.
- The Lodge entry shows only when the player has the points. The points list line was passing its text through `translate()`
  with an extra argument; it now formats the price.
- The reset is written to the debug log.

## Limits on Resurrection
Points spent on something other than hitpoints, attack, defense or forest fights are kept. The level 15 rule of the original
is kept.

## Original
The unconverted module and its documentation: [`modules/dragonpoints.php`](../../modules/dragonpoints.php),
[`docs/modules/dragonpoints.md`](../../docs/modules/dragonpoints.md).
