# Stamina-based Weight Penalty

`improbable-island/modules/items_weightpenalty.php` · **Category:** Items · **Version:** 2010-09-14 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs staminasystem and II's newer items system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Makes carrying too much weight cost stamina: when an inventory carrier (backpack, bandolier, etc.) is over its weight limit, every stamina action costs more in proportion. Small glue module for Improbable Island's item and stamina systems; not usable on stock core.

## What it does
- On the `items_weights` hook (raised by II's item system with each carrier's weight info), for each carrier that has `weight_current`, `weight_max` and `wlimit_uses_buff` set:
  - If current weight / max weight is above 1, a permanent stamina buff `wlimit_<carrier>` is applied to all actions ("Global") with cost multiplier = that ratio (e.g. 150% of the limit makes every action cost 1.5x). Name and round message come from the carrier's `wlimit_sbuff_name` / `wlimit_sbuff_roundmsg` prefs.
  - Otherwise the buff is removed.
- Other modules (improbablehousing building and decorating) temporarily suspend these `wlimit` buffs while the player works.

## Settings
None.

## Player preferences
None.

## Hooks
- `items_weights` – applies or strips the weight stamina buff per carrier.

## Database & files
None.

## Notes
- Needs staminasystem (`apply_stamina_buff`, `strip_stamina_buff`) and the II items system that raises `items_weights` (not raised by any module in this repo; it comes from II core item code).
- There is no upper cap on the multiplier.
