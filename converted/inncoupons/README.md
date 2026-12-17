# Inn Coupons

`inncoupons.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 30) a player buys coupons for ten free stays at the inn. At the inn's
room page a player holding coupons gets an extra choice to show a coupon instead of paying for the room, which uses one stay.

## Installing on Resurrection
1. Copy `inncoupons.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `inncoupons` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'inncoupons'` to `resurrection_bundled_modules()` and
   `'inncoupons' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| cost | Donation points for ten free stays | whole number 0-1000000 | 30 |

| Preference | Description | Type | Default |
|---|---|---|---|
| availablestays | Inn stays the player has left | whole number 0-1000000 | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/inncoupons/inncoupons.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly.** The original's confirm link bought on any visit to its address
  without rechecking the points. The Lodge link now opens the offer with one button, a form with the game's one-use action
  token (scope `inncoupons-buy`). The purchase runs in `resurrection_player_mutation()` and checks the points again on the
  locked account; a bare GET, a form sent twice, a form from before the points were spent elsewhere, and a forged post
  change nothing. A negative price counts as 0.
- **Using a coupon is a POST too.** The original's room link used a stay and signed the player out on a plain GET. The coupon
  page now shows one button (scope `inncoupons-room`); the press uses one stay and sets up the room exactly as the game's own
  room purchase does (room paid, signed out, the inn as location, the restore page, a new sign-in generation).
- A coupon is refused, and no stay is used, when the player is dead, has no stay left, has already paid for a room today, a
  new game day is due, or the form is stale. The stays never go below 0.
- The inn's room page shows the coupon choice only when the player has stays and no room is paid for yet.
- Stays that an older version kept in the player's `donationconfig` (`innstays`) are added to the preference, not
  overwritten by it, and moved over when the player buys or uses a coupon. Looking at the page changes nothing, and a
  damaged `donationconfig` is read as empty instead of failing.
- The purchase and every coupon use are written to the debug log.

## Limits on Resurrection
None known.

## Original
The unconverted module and its documentation: [`modules/inncoupons.php`](../../modules/inncoupons.php),
[`docs/modules/inncoupons.md`](../../docs/modules/inncoupons.md).
