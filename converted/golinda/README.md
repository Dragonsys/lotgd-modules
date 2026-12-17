# Golinda

`golinda.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** JT Traub, slightly modified by Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge perk: a healer, Golinda, who charges a fraction of the normal healer's gold price (`costpercent`, 50% by
default) for a daily fee in donation points (`points`, 50 by default). The fee is charged with the day's first potion;
later potions the same day cost gold only. Her price is the normal healer's formula, including the `healmultiply` hook
(so a Healer Discount token applies). A paid-up player also gets a "Visit Golinda (already paid)" link in the forest's
Heal section, and the normal healer's link can be hidden there. Points spent on an older version of Golinda
(`donationconfig['healer']`) are refunded on a visit to the Lodge or to Golinda.

## Installing on Resurrection
1. Copy `golinda.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `golinda` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'golinda'` to `resurrection_bundled_modules()` and
   `'golinda' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| points | Donation points for a day's visits | whole number 0-1000000 | 50 |
| costpercent | Golinda's price as a percentage of the normal healing cost | range 0-100 step 5 | 50 |
| blockhealer | Hide the healer's link in the forest for a player who has paid today | yes/no | No |

| Preference | Description | Type | Default |
|---|---|---|---|
| paidtoday | Has the player already paid the donation points today | yes/no | No |

## Changes from the original
- Version raised from 1.1 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/golinda/golinda.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying a potion is a POST that charges gold and points correctly.** The original healed, took the gold and charged
  the fee on any visit to its "buy" address, never checked the points on that step (the receptionist's check on the page
  before it could be skipped by a direct link) and read the potion size from the address without checking it. A size
  below 0 paid the player gold (and cost hitpoints) and one above 100 healed past the maximum. Each potion is now a button of its own, a form with
  the game's one-use action token (scope `golinda-buy-<size>`). The purchase runs in `resurrection_player_mutation()` and
  checks again, on the locked account, that the player is alive and hurt, has the day's fee unless it was paid, and has
  the gold, then takes the gold, heals and charges the fee. Sizes other than 100 and 90 down to 10 are refused. A bare GET
  of the purchase address, a form sent twice, a form from before the points were spent or the player was healed,
  died or the game day changed, and a forged post change nothing.
- The healer's room and the purchase address now apply the receptionist's check themselves: a player with fewer than
  the fee's points who has not paid today is turned away there too.
- A form pressed after the game day has rolled over is refused (the day's payment starts again at the new day, so the
  fee would have been charged for nothing).
- Too little gold is shown in words with the potions offered again, nothing charged, as in the original.
- The "Complete Healing" link carried no `from=forest`, so a heal bought from the forest returned to the Lodge; it
  keeps `from=forest` now and the way back stays in the forest.
- The `from` value is limited to `forest`; any other value means the Lodge.
- The old-version refund reads `donationconfig` through the game's `ScalarState` reader (no objects, no errors on damaged
  data) and runs only on a visit that shows a page, never while a purchase is being made.
- Level, hitpoints, gold and points are cast to whole numbers before any arithmetic, and `costpercent` and the multiplier from `healmultiply` are held to 0
  or more. A potion on a full-health or over-healed player is refused.
- The purchase of the day's fee is written to the debug log, with the gold.
- `points` is now a whole number from 0 to 1000000.

## Limits on Resurrection
- `blockhealer` hides the forest's healer link through `blocknav()`, which works on Resurrection's forest menu.
- The Healer's Hut can still be visited from the village; only the forest link is hidden.
- The companion module `golinda_eznav` (a separate module) is not part of this conversion.

## Original
The unconverted module and its documentation: [`modules/golinda.php`](../../modules/golinda.php),
[`docs/modules/golinda.md`](../../docs/modules/golinda.md).
