# Equipment Buffs

`classic-lotgd/mysticalshop_buffs.php` · **Category:** Equipment Shop · **Version:** 1.3.1 · **Author:** Eth
**Requires:** mysticalshop 2.8
**Source:** mysticalshop_buffs0.zip from dragonprime-reborn.ca

## Summary
Add-on for the Equipment Shop (`mysticalshop`) that lets admins define combat buffs and attach one to each shop item. Owners of the item get the buff when they buy it and on every new day. The author warns it can be very unbalancing.

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for `mysticalshop`, which is not planned, and its author warns it can be very unbalancing.

## What it does
- Adds "Go to Buff Manager" to the Equipment Editor. The manager offers: Create New Buff, Add Buff to Item (pick item and buff from drop-downs; "none" removes it), View List of Buffs (edit/delete), View List of Items with Buffs, and instructions.
- The buff form covers name, round/wear-off/effect messages, rounds (-1 unlimited), attack/defense multipliers, invulnerable, regen, minions and min/max damage, lifetap, damage shield and badguy modifiers. Fields accept core dynamic-buff expressions such as `<charm>` or `round(<maxhitpoints>/10)`.
- For players: on purchase (`mysticalshop-buy`) and each new day the buffs of all owned items are applied (buff key = buff display name). On selling (`mysticalshop-sell-after`) and new day it tries to strip buffs of item slots the player no longer owns.

## Settings
None.

## Player preferences
None (reads the `mysticalshop` prefs).

## Hooks
- `mysticalshop-editor`: Buff Manager link.
- `mysticalshop-buy`: apply buffs.
- `mysticalshop-sell-after`: strip buffs.
- `newday`: strip, then re-apply buffs.

## Database & files
- Creates table `magicitembuffs` (buffid tinyint auto_increment, buffname, itembuff serialized). Adds column `buffid` to `magicitems`. Uninstall drops `magicitembuffs` only (the column stays).
- Helper `modules/mysticalshop/mysticalshop_buffs_func.php` (`mysticalshop_addbuff`, `mysticalshop_stripbuff`, `mysticalshop_buffs_form`). The archive copy is also at `modules/mysticalshop_buffs/mysticalshop/` with `readme.txt` (just "drop in and activate").

## Notes
- Stripping on sale does not work: `mysticalshop` resets the slot's item id to 0 before calling `mysticalshop-sell-after`, so the lookup finds no buff and the sold item's buff stays until it wears off.
- Uses `each()` in the save handler, which was removed in PHP 8, so saving buffs fails there.
- The Buff Manager pages have no superuser check (only the navigation guards them). The `id`/`buffid` values from the forms go unquoted into admin SQL (admin-only).
- `buffid` is `tinyint unsigned`, so at most 255 buffs.
- Includes `common.php` at file load.
