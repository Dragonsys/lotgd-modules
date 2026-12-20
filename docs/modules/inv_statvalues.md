# Stat changing values for items

`classic-lotgd/inv_statvalues.php` · **Category:** Inventory · **Version:** 1.0 · **Author:** Christian Rutsch
**Requires:** inventory 2.0
**Source:** itemsystem.zip from dragonprime-reborn.ca

## Summary
An item-system add-on that lets items raise attack, defense and max hitpoints while equipped.

## What it does
- Adds three item properties in the Item Editor: attack, defense and max hitpoints bonuses.
- When an item is equipped (`equip-item`), its bonuses are added to the player; when unequipped (`unequip-item`), they are subtracted.
- At dragon kill (`dk-preserve`) the bonuses of all equipped items are subtracted so the reset stats stay correct.

## Settings
None.

## Player preferences
None. Item object prefs (`prefs-items`):

| Preference | Description | Default |
|---|---|---|
| attack | Attack bonus | 0 |
| defense | Defense bonus | 0 |
| maxhitpoints | Max hitpoints bonus | 0 |

## Hooks
- `equip-item` – add bonuses.
- `unequip-item` – remove bonuses.
- `dk-preserve` – remove bonuses of equipped items.

## Database & files
Reads the `inventory` table (unprefixed name in the DK query).

## Notes
- The hooks trust the item id they are given and do not check that the player owns it. Combined with inventorypopup (which accepts any URL) this allows unlimited stat gains; see that module's doc. Combined with the equip bug in inventory/inventorypopup, players also lose stats for other players' equipped items.
- The dragon-kill query uses the table name `inventory` without `db_prefix`, and does not clear the `equipped` flag, so after the DK the items are still marked equipped without their bonus.
- The debug log only fires when all three bonuses are non-zero (`&&` instead of `||`).
- Uses `each()` (removed in PHP 8). Sets `override_forced_nav` but has no run function.
