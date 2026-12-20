# EquipmentAvailability

`availability.php` · **Category:** Equipment Modifications · **Version:** 2.1.0 · **Author:** Christian Rutsch

**Conversion status:** ✅ Converted (Resurrection Enhanced)

## What it does
Gives the weapon and armor shops a limited, server-wide stock for each item strength (1 to 15). Each purchase uses up
one; an item with no stock is shown as "currently not available" and the shop says to check again tomorrow. When stock
is below 50, players with more than 2 dragon kills see "(only N left!)" and a higher price. Once per game day each
stock is raised by half its maximum (220 for strength 1, down to 80 for strength 15), and the new stocks are written to
the game log.

## Installing on Resurrection
1. Unzip `availability.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `availability.php` in `modules/` and this README in `docs/availability/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `availability` 2.1.0 is on the game's
   compatible module list, and the Modules page installs it only while each of its PHP files is the tested one (line
   ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection
   itself, which installs only its bundled modules, add `'availability'` to `resurrection_bundled_modules()` and
   `'availability' => '2.1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead.
   That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| weapon1 … weapon15 | How many weapons of each strength are currently available | int | 190, 180, … 50 |
| armor1 … armor15 | How many armors of each strength are currently available | int | 190, 180, … 50 |
| purchasesame | Are players allowed to purchase equipment they already own? | bool | 1 |

| Preference | Description | Type | Default |
|---|---|---|---|
| prices | Last valid prices (the prices the player was last shown; serialised) | viewonly | (empty) |

## Changes from the original
- Version raised from 1.0 to 2.0, the download link left blank, and "Converted by Eric Baugh" added to the author.
- Version 2.0.1 sets the download link to this module's zip on GitHub (<https://github.com/Dragonsys/lotgd-modules/raw/master/converted/availability/availability.zip>). Nothing else changed from the tested 2.0.
- Version 2.1.0 leaves items of a strength it does not stock alone. It stocks only strengths 1 to 15, and it used to mark
  any other item "currently not available", so the rare items of `elis_rareweapons` and `elis_rarearmors` (strength
  16 to 30) could never be bought while this module was active.
- Added the entry guard and removed the closing `?>`.
- The `modify-weapon` and `modify-armor` hooks are registered at priority 2147483646 instead of `INT_MAX-1`. On 64-bit PHP `INT_MAX-1` is larger than the hook table's `priority` column (a signed 32-bit integer), so the install failed on a strict database; 2147483646 still runs them last.
- **Bug fixed: `purchasesame` now works.** The code read a setting `allowpurchase` that does not exist (always empty),
  so players could never buy an item of the strength they already had, whatever the setting said (the doc's Notes).
  It now reads `purchasesame`: on (the default) allows it, off shows "You already have a weapon (armor) of this
  strength." in place of the price and offers no buy button.
- **Buying is a POST on Resurrection.** The shops now buy only through their own POST form; a GET of the old
  `weapons.php?op=buy` address just shows the shop. The module now treats such a GET as the shop's list, as the shop
  does. Without that, a restored buy page would have used up one stock of every affordable item it listed.
- On the purchase the shop calls the module's hook once, inside its locked purchase transaction; the module reverts the
  price to the one the player was shown and uses up one stock there, as before.
- `$price` was left unset on some paths (out of stock, players with 2 or fewer dragon kills) and then read, a fatal
  notice on Resurrection; it now starts as the item's price (the saved price is the same as before).
- Stocks, strengths, prices and the trade-in value are cast to integers; the raised price is rounded to a whole number.
- The saved `prices` preference is read with `unserialize()` limited to plain values, and an empty one is an empty list.

## Limits on Resurrection
- As in the original, a stock is used up when the purchase is checked, just before the shop completes it (both now in
  one transaction, so a failed purchase uses up nothing).
- As in the original, the restock maximum (220 … 80) is higher than the install defaults (190 … 50).
- Items of strength above 15 (rare items from other modules) have no stock, no "(only N left!)" note and no raised
  price.
- The "(only N left!)" note and the higher price apply only to players with more than 2 dragon kills, as before.

## Original
The unconverted module and its documentation: [`classic-lotgd/availability.php`](../../classic-lotgd/availability.php),
[`docs/modules/availability.md`](../../docs/modules/availability.md).
