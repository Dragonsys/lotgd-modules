# Extra Turns

`extraturns.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** Turock

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 25) a player buys a vial worth 10 forest fights, which is stored.
From the forest the player can use a stored vial whenever they like to add 10 fights to the day. There is no daily
limit on using vials. The Lodge's points list shows the price.

## Installing on Resurrection
1. Copy `extraturns.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `extraturns` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'extraturns'` to `resurrection_bundled_modules()` and
   `'extraturns' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Donation points for 10 extra turns | whole number 0-1000000 | 25 |

| Preference | Description | Type | Default |
|---|---|---|---|
| totalexturns | How many extra turns the player has stored | whole number | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/extraturns/extraturns.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly.** The original's confirm page added the vial and took the points
  on any visit to its address and never checked the points, so a direct link gave vials without points, over and over.
  The Lodge link opens the offer with one button, a form with the game's one-use action token (scope
  `extraturns-buy`). The purchase runs in `resurrection_player_mutation()` and checks again, on the locked account, that
  the player has the points. A bare GET of the confirming address, a form sent twice, a form from before the points
  were spent elsewhere, and a forged post change nothing.
- **Using a vial is a POST as well.** The original's "use" link added 10 turns on every visit and subtracted 10 from the
  store without looking at it, so a direct link, or the last vial reused, gave turns for nothing and drove the store
  negative. The forest link opens a page with one button (scope `extraturns-use`); pressing it checks on the locked
  account that the player is alive and has a vial. A form pressed after the game day has rolled over is refused (the new
  day sets the fights afresh and would eat the vial). A store of fewer than 10 turns gives what is there and ends at 0
  instead of going negative.
- **The balance is kept in the declared preference.** The original read and wrote an undeclared preference called
  `extraturns` while declaring `totalexturns`, which stayed 0 (the user editor showed the wrong value). The module now
  uses `totalexturns` throughout; a balance an old installation left in `extraturns` is not carried over.
- A price set below 0 behind the settings page's back counts as 0; `cost` is now a whole number from 0 to 1000000.
- Buying and using a vial are written to the debug log.
- The unused empty `extraturns_runevent()` was dropped (no event is registered).
- The confirmation page now also shows the new balance of stored turns.

## Limits on Resurrection
- The "Use 10 Extra Turns" link is added at the end of the forest's navigation (the `forest` hook), without a heading of
  its own, as in the original.

## Original
The unconverted module and its documentation: [`modules/extraturns.php`](../../modules/extraturns.php),
[`docs/modules/extraturns.md`](../../docs/modules/extraturns.md).
