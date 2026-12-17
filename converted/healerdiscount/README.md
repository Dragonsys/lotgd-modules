# Healer Discount

`healerdiscount.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** Billie Kennedy

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 50) a player buys a wooden token that gives a percentage discount
(default 5%) at the healer for a number of game days (default 5). Buying again stacks the days. While days remain, the
healer's price (the `healmultiply` hook) is reduced and the healer mentions the token. Each new day uses one day up,
with a message when the token is used up.

## Installing on Resurrection
1. Copy `healerdiscount.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `healerdiscount` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'healerdiscount'` to `resurrection_bundled_modules()` and
   `'healerdiscount' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| discount | Percentage off healing | whole number 0-100 | 5 |
| days | Days of discount per purchase | whole number 1-365 | 5 |
| cost | Cost in donation points | whole number 0-1000000 | 50 |

| Preference | Description | Type | Default |
|---|---|---|---|
| daysleft | Days of discount left | whole number | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/healerdiscount/healerdiscount.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly.** The original's confirm page re-checked the points, but took them
  on any visit to its address (a link, so a repeated or replayed visit paid again and again). The Lodge link opens the
  offer with one button, a form with the game's one-use action token (scope `healerdiscount-buy`). The purchase runs in
  `resurrection_player_mutation()` and checks again, on the locked account, that the player has the points. A bare GET
  of the confirming address, a form sent twice, a form from before the points were spent elsewhere, and a forged post
  change nothing. With too few points the offer is a refusal in words, with no button.
- **A discount over 100% could pay the player.** The multiplier was `1 - discount/100` with no limit, so a setting above
  100 made the healer's price negative and the healer paid gold out. The discount is now held to 0-100% in the code and
  the `discount` setting is a whole number from 0 to 100. `days` is 1-365 (a purchase of 0 days took points for
  nothing) and `cost` 0-1000000; a negative price stored behind the settings page's back counts as 0.
- The healer's line about the token ("The old one notices the special tolken you have...") is printed once per page.
  Resurrection asks for the healer's price several times on one page (the healer, Get Ready, Golinda), which printed it
  each time. The player's day count is read as a whole number.
- The settings had no title row; one was added ("Healer Discount Settings").
- The purchase is written to the debug log.

## Limits on Resurrection
- The `backpack` hook (the "small wooden nickle" line) is never fired by Resurrection, which has no backpack. The
  registration and the line are kept as in the original, harmlessly.
- The discount works wherever the game asks the healer's price through the `healmultiply` hook: the Healer's Hut, the
  Get Ready page and Golinda.

## Original
The unconverted module and its documentation: [`modules/healerdiscount.php`](../../modules/healerdiscount.php),
[`docs/modules/healerdiscount.md`](../../docs/modules/healerdiscount.md).
