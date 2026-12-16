# Village Stocks

`stocks.php` · **Category:** Village · **Version:** 2.0.1 · **Author:** Eric Stevens

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
A flavour item in the capital's village description: a set of stocks next to the stables, empty or holding the player
who was caught last. Pressing "Examine Stocks" frees whoever was in them and traps the player who pressed it (the
stored `victim`). The trapped player reads a description of being mocked by children when they next see the village.
Nothing else happens: being "stuck" changes text only. When a player is trapped, the module calls the hook
`stocksenter` for other modules.

## Installing on Resurrection
1. Copy `stocks.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `stocks` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'stocks'` to `resurrection_bundled_modules()` and
   `'stocks' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| victim | Who is in the stocks (account id) | text | empty (nobody) |

No player preferences.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/stocks/stocks.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>`.
- **Examining the stocks is a POST.** 1.1.2 changed the stored victim on the GET of `village.php?op=stocks`, handled
  inside the village description (rewriting `REQUEST_URI` to hide the `op`). "Examine Stocks" is now a button in a form
  with the game's one-use action token, which posts to the module's own page (`runmodule.php?module=stocks`). That page
  shows the original's text for the case (empty stocks, freeing the previous victim, or already stuck), calls
  `stocksenter`, stores the new victim and offers the way back to the village. A GET of the page just returns to the
  village. The `REQUEST_URI` rewriting is gone.
- **Empty `victim` on PHP 8.** The setting is empty while nobody is in the stocks, and `"" == 0` is false on PHP 8, so
  the original treated the empty stocks as occupied by account "", ran a query that found nothing and read a missing
  `name` (a fatal warning). `victim` is now read as a whole number everywhere.
- The victim's name query binds the account id instead of pasting it into the SQL; a deleted account shows a blank name
  instead of an undefined array key. The name is cached as before (`stocks`).
- Every `get_module_setting()`/`set_module_setting()` names the module. The setting label now says "(account id)".

## Limits on Resurrection
- **The `namechange` hook never fires** (it is not one of the game's hooks), so a victim's rename does not clear the
  cached name early; the cache only exists when the game's data cache is on, and it expires after 15 minutes. The
  registration is kept, harmless. The `dragonkill` hook still clears it.
- The result of examining shows on its own short page (with the village link), not inside the village description as in
  1.1.2.
- The hook `stocksenter` has no listener among the converted modules.
- If the victim's account is deleted, the stocks text shows a blank name (as in the original).

## Original
The unconverted module and its documentation: [`modules/stocks.php`](../../modules/stocks.php),
[`docs/modules/stocks.md`](../../docs/modules/stocks.md).
