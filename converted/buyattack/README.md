# Buy Attack

`buyattack.php` · **Category:** Lodge · **Version:** 2.0.1 · **Author:** Shannon Brown

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A Hunter's Lodge item: for donation points (default 500) a player buys a booster potion that adds 1 to the character's
attack until the next dragon kill. A player can buy at most five per dragon kill. The author's own header comment calls
the module unbalancing and advises against installing it.

## Installing on Resurrection
1. Copy `buyattack.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `buyattack` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'buyattack'` to `resurrection_bundled_modules()` and
   `'buyattack' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| attcost | Attack point cost in donation points | whole number 0-1000000 | 500 |
| attmax | Most attack points one player can buy per dragon kill (new, see Changes) | whole number 1-100 | 5 |

| Preference | Description | Type | Default |
|---|---|---|---|
| attcount | Number bought since the last dragon kill | whole number | 0 |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/buyattack/buyattack.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and dropped the closing `?>`.
- **Buying is a POST that spends the points correctly and keeps to the limit.** The original's confirm page took the
  points and added the attack on any visit to its address, and the limit of five was only checked on the page before it,
  so the confirm address could be visited again and again for as many potions as the points allowed. The Lodge link now
  opens the offer with one button, "Purchase", a form with the game's one-use action token (scope `buyattack-buy`). The
  purchase runs in `resurrection_player_mutation()` and checks again, on the locked account, that the player is under the
  limit and has the points. A bare GET of the confirming address, a form sent twice, a form from before the points were
  spent elsewhere or the limit was reached, and a forged post change nothing.
- **The count is reset at a dragon kill, as the author meant.** The `dragonkill` hook called `set_module_setting`
  instead of `set_module_pref`, so a player's count was never reset: five potions in a whole career. The hook now
  resets the player's preference (Resurrection sets attack back to the starting value at a dragon kill, so the bought
  points go with it).
- **The limit is a setting**, `attmax` (default 5, the original's fixed number). The points list and the page read it.
- A price set below 0 behind the settings page's back counts as 0; `attcost` is now a whole number from 0 to 1000000.
- The purchase is written to the debug log.
- The unused empty `buyattack_runevent()` was dropped (no event is registered).
- The preference label now says what it counts ("Number bought since the last dragon kill").

## Limits on Resurrection
- The warning about burning an orange candle (the `heidi` module) shows only if a module named `heidi` is active;
  Resurrection has none.

## Original
The unconverted module and its documentation: [`modules/buyattack.php`](../../modules/buyattack.php),
[`docs/modules/buyattack.md`](../../docs/modules/buyattack.md).
