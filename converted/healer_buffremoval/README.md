# Healer removes bad buffs

`healer_buffremoval.php` · **Category:** Forest · **Version:** 2.0.1 · **Author:** Oliver Brendel

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Lets the healer's hut cure listed harmful buffs (poisons and the like) for gold. The admin lists which buffs count as
bad, by their buff key and a display name. At the bottom of the healer's page, for each listed buff the player has,
the healer offers a cure for `price` × the player's level gold. If the player cannot afford it the offer is greyed
out in the navigation.

## Installing on Resurrection
1. Copy `healer_buffremoval.php` into the game's `modules/` folder.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `healer_buffremoval` 2.0.1 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'healer_buffremoval'` to `resurrection_bundled_modules()` and
   `'healer_buffremoval' => '2.0.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Type | Description | Default |
|---|---|---|---|
| badbuffs | text | Bad buffs: `buffkey-Display name` pairs separated by `;` | `buffname-Poisonname;nextbuffname-Nextname` |
| price | int | Price per player level for each buff removal | 100 |

No player preferences. The default `badbuffs` is only an example: set the real buff keys (as the module that adds the
buff passes them to `apply_buff()`) before you activate it.

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/healer_buffremoval/healer_buffremoval.zip>). Nothing else changed from the tested 2.0.
- Added the entry guard; dropped the closing `?>` at the end of the file.
- **The cure is now a POST.** The original's "Buff Removal" nav link (`healer.php?removebuff=N`) took the gold and
  removed the buff on a GET of the healer's page. The healer's page now shows a "Remove X - N gold" button under each
  offer, a form with a one-use action token (`resurrection_content_form()`) bound to the buff and price it shows. The
  module's own page checks it (`resurrection_consume_action()`), re-checks that the player is alive, still has the
  buff and can pay, then takes the gold and strips the buff in `resurrection_player_mutation()` and shows the healer's
  "has been cured" line with a "Back to the Healer" link. A stale or refused request gets
  `resurrection_refuse_page()` with a way back to the healer. A GET of the module page changes nothing. An offer the
  player cannot afford stays greyed out in the navigation under "Buff Removal".
- The cure checks the buff is still there and the player still has the gold (the original relied on the link only
  being offered then).
- The helper `healer_getbadbuffs()` is renamed `healer_buffremoval_getbadbuffs()`: it lacked the module prefix, and
  another module declaring the same name would stop every page with a fatal error.
- The `badbuffs` and `price` settings are read as a string and an integer (a blank one would throw on PHP 8).

## Limits on Resurrection
- After a cure the player sees the module's page and clicks "Back to the Healer", instead of staying on the healer's
  page.
- A buff key containing a dash cannot be listed (the setting is split on `-`), as in the original.
- Which buffs are worth curing depends on the other modules you run; Resurrection's bundled game adds no poison buffs
  of its own, so test it with a buff from another module.

## Original
The unconverted module and its documentation: [`modules/healer_buffremoval.php`](../../modules/healer_buffremoval.php),
[`docs/modules/healer_buffremoval.md`](../../docs/modules/healer_buffremoval.md).
