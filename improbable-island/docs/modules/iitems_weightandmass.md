# IItems - Weight and Mass

`improbable-island/modules/iitems_weightandmass.php` · **Category:** IItems · **Version:** 20090523 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems` and `staminasystem`)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Adds weight to IItems and capacity to carriers (backpacks, bandoliers). Overloaded carriers make stamina actions more expensive, and the inventory shows a load bar for each carrier.

## What it does
- **Item properties** copied to the player's item when given: `weight`, `units`, and for carriers `wlimit_capacity`, `wlimit_display_name`, `wlimit_sbuff_name`, `wlimit_sbuff_action`, `wlimit_sbuff_roundmsg`, `wlimit_use_sbuff`, `wlimit_hardlimit`.
- **Inventory display**: items show "Weight: x kg" (or each/total for stacks). Carriers show a green bar (5 px per kg) of current load against capacity, red when overloaded.
- **Overload penalty**: weights are totalled per carrier. If a carrier with `wlimit_use_sbuff` is over capacity, a stamina buff multiplies the cost of `wlimit_sbuff_action` by current/max weight; when no longer overloaded the buff is removed. Recalculated when items are given or used and on `stamina-newday`, but only while the `iitems` setting `fightinventory` is on.
- **Hard limit**: carriers with `wlimit_hardlimit` refuse transfers that would exceed capacity (enforced in the `iitems` inventory page via the global `$weightinfo`).

## Settings
None.

## Player preferences
None.

## Hooks
- `iitems-inventory` – weight text and load bars.
- `iitems-give-item` – copies weight properties, then recalculates.
- `stamina-newday`, `iitems-use-item`, `iitems-use-item-after` – recalculate weights and penalty buffs.

## Database & files
None. Uses `modules/staminasystem/lib/lib.php` (`apply_stamina_buff`, `strip_stamina_buff`).

## Notes
- Needs II's `staminasystem` for the penalty buffs.
- Penalties are only applied when `iitems`' `fightinventory` is enabled, which is not obvious from the setting's description.
- A carrier with weight but zero capacity divides by zero when computing the penalty.
- Weights are stored on the player's copy of an item, so changing an item's weight in the editor does not affect items already owned.
