# Global Hitpoint Limits

`globalhp.php` · **Category:** Administrative · **Version:** 2.0.1 · **Author:** JT Traub

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Controls whether the extra maximum hit points a player has gained (from potions and similar) survive a dragon kill:
either none do, or only the ones no other module accounts for are dropped. It also gives megausers a one-time tool,
Reset Hitpoints: it sets every account's maximum hit points back to its level times ten, refunds gems for the extra
points bought, takes back the attack and defense gained from dragon points, clears all dragon points and gives every
player a new day to spend them again. The tool is destructive.

## Installing on Resurrection
1. Unzip `globalhp.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `globalhp.php` in `modules/` and this README in `docs/globalhp/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `globalhp` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'globalhp'` to `resurrection_bundled_modules()` and
   `'globalhp' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. The tool appears as Reset Hitpoints in
   the staff navigation for megausers.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Do any max hit points gained carry across dragon kills? (off: none do, and the next setting is ignored) | Yes |
| othercarry | Do unaccounted-for max hit points gained carry across dragon kills? | Yes |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/globalhp/globalhp.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard and removed the closing `?>`.
- The reset tool now asks twice: a preview lists every refund, a button opens a question on a page from the server,
  and only its answer runs the reset. Both are POST forms with one-use tokens, and only a megauser opens them. If an
  account changed between the preview and the answer, or the answer is sent again, nothing runs.
- The whole reset is one database transaction with every account locked first: all accounts are changed or none.
- The original refunded gems and took attack and defense back only from accounts whose maximum hit points differed
  from their level times ten, but cleared the dragon points of every account, so the others could spend the same
  points a second time and keep the attack and defense twice. Now the attack and defense bought with dragon points
  are taken back for every account whose points are cleared (never below zero).
- The refund arithmetic reads Cedrik's potion
  price and hit points per potion from the `cedrikspotions` module's settings (a missing module gives a price of 2
  and one hit point per potion, a gain of zero or less counts as one).
- Each account's dragon points are read with a safe unserialize, so a damaged value or an object in it cannot stop
  the reset or load a class. The attack and defense are taken back with signed arithmetic, because the database
  refuses to take more than an unsigned column holds (an account with fewer attack points than dragon points would
  otherwise stop the whole reset).
- Every account's `lasthit` is set to empty (the game's "never") together with its new day marker, so the new day
  comes at the next page; the original wrote the zero date, which strict databases refuse.
- Each refund is recorded in the debug log under the account's id.

## Limits on Resurrection
- The reset cannot be undone; take a database backup first.
- The `cedrikspotions` module is bundled with the game, so its prices are normally there; if you removed it the
  default price of 2 gems is used.
- The dragon kill hit point hook (`hprecalc`) works as before; no other part of the module runs during play.

## Original
The unconverted module and its documentation: [`classic-lotgd/globalhp.php`](../../classic-lotgd/globalhp.php),
[`docs/modules/globalhp.md`](../../docs/modules/globalhp.md).
