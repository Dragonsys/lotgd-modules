# Gem Trading (Buying and Selling)

`gemverkauf.php` · **Category:** General · **Version:** 2.0.1 · **Author:** Oliver Wellinghoff

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
The gypsy in the village buys and sells gems for gold from one stock shared by every player. In her tent she says how many gems she has and whether she is buying. A player can buy 1, 2 or 3 gems
(3500 - 10 x stock, 7300 - 20 x stock and 11000 - 32 x stock gold) and sell one gem (1180 - 4 x stock gold) while the stock is below her limit and the player has sold fewer than the daily maximum.
Buying lowers the stock and selling raises it, so prices follow it. The module was translated from German.

## Installing on Resurrection
1. Unzip `gemverkauf.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `gemverkauf.php` in `modules/`, its banner and `LICENSE` in `assets/gemverkauf/` and this README in
   `docs/gemverkauf/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `gemverkauf` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'gemverkauf'` to `resurrection_bundled_modules()` and
   `'gemverkauf' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Default |
|---|---|---|
| menge | How many gems are in stock (shared; whole number from 0 to 100) | 10 |
| max | Up to what stock level the gypsy buys (0 to 100) | 50 |
| maxuser | How many times a day one player can sell (0 to 100) | 3 |

| Player preference | Description | Default |
|---|---|---|
| menge | Times sold today (reset at each new day) | 0 |

## Changes from the original
- Version raised from 1.01 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gemverkauf/gemverkauf.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`. The support folder `modules/gemverkauf/` (a hook dispatcher, one file for each hook and one for each trade) is merged into `gemverkauf.php`.
- **Translated from German into English:** the module name, the setting and preference labels, the gypsy's talk, the nav links and both trade pages. The file is saved as UTF-8 (the original was Latin-1).
- **PHP 8 fatal error fixed.** `$_GET[op]`, `$_GET[menge]` and `$_GET[subop]` were bare words; buying and selling never ran. The page now reads `op` (`buy` or `sell`) and the amount (`n`, 1 to 3) through the game's input
  helper and refuses anything else; the original built a file name from `op`, which is gone.
- The hook dispatcher returned `func_get_args()` (the hook name and the arguments in one array) instead of the arguments, which damaged the `newday` arguments for later modules. The hooks return `$args`.
- **Trading is a form, not a link.** The nav link opens a page that shows the offer and a button; the trade is a POST with the game's tokens, so a link, a reload or a copied form cannot trade twice. The trade runs on the locked
  account, the stock row and the player's count are read again under the lock, and a form is refused when the price it showed is out of date.
- **No sale without a gem.** The original let a player with no gem sell up to the daily maximum and go into negative gems. The sell link is shown only to a player who has a gem, and the trade checks the gem, the stock limit and
  the daily count again. Gold and gems cannot go below 0.
- The price comes from the live stock, not from the stock written in the link (which could be out of date after another player traded). A buy needs the stock to cover the amount and the gold to pay.
- The settings are bounded to 0-100 (a stock above about 100 would make the formulas negative); prices are never below 0.
- The daily limit text uses `>=` (at the limit the gypsy says "not today"); the original's third message, for level 15 players, could not be reached and is gone.
- The `newday` hook does not reset the count on an early resurrection, which is not a new day.
- Each trade is written to the debug log.
- The trade pages ("The Money Rolls") show their own banner picture (`assets/gemverkauf/scene.webp`) through the game's `scene` hook (Resurrection Enhanced 1.8.0 or later).

## Limits on Resurrection
- The banner needs the game's `scene` hook with the `file` key (Resurrection Enhanced 1.8.0 or later).
- The gypsy's own page (the seance) is the game's and keeps its look; this module adds its talk and links through the `gypsy` hook.
- The stock is shared by all players and changes only by trades and by an administrator; it does not refill by itself. It is not the same as the Gem Trader village event (`gemtrader`), which is a separate module.

## Original
The unconverted module and its documentation: [`classic-lotgd/gemverkauf.php`](../../classic-lotgd/gemverkauf.php), [`classic-lotgd/gemverkauf/`](../../classic-lotgd/gemverkauf/),
[`docs/modules/gemverkauf.md`](../../docs/modules/gemverkauf.md).
