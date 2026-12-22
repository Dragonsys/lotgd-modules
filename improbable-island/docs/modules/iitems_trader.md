# IItems - Player Trading

`improbable-island/modules/iitems_trader.php` · **Category:** IItems · **Version:** 2010-09-24 · **Author:** Sylvia Li
**Requires:** None declared (needs Improbable Island's core item system)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets a player give a tradable item to another player from that player's bio page, with a trade history for moderators. Uses II's core item functions, not the old `iitems` module.

## What it does
- **Bio page**: if the viewer has any tradable items and is looking at someone else's bio, a "Give an item to <name>" nav appears. A simple alt check hides it when both accounts share the same `uniqueid` (developers with `SU_DEVELOPER` are exempt).
- **Trade page**: lists tradable items grouped with quantities, sorted by the `shuffle` pref (0 = by name, 1 = by quantity then name).
- **Warning**: the first time a player trades, a long notice explains that trades are on trust and staff will not intervene. Then a confirm step.
- **Final**: ownership of one item is moved to the recipient with `change_item_owner()`, the trade is written to `debuglog` (field `trade`), and the recipient gets a system mail ("... for your collection"). `hastraded` is set.
- **History** (bio nav for `SU_EDIT_COMMENTS`): trades the player made and trades they received, from `debuglog`.
- Hooks for other modules: `iitems_tradables-top` (filter tradables / add a special description), `iitems_tradables-link` (extra links), `iitems_tradables-final` (custom transfer for special collectibles such as marbles).

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hastraded | User has performed at least one trade | 0 |
| shuffle | Current item display sequence | 1 |

## Hooks
- `biostat` – trade and history navs on bios.

## Database & files
Reads `accounts`, writes and reads `debuglog`. II core item functions `load_inventory`, `group_items`, `change_item_owner` and the global `$inventory` (not in this repo).

## Notes
- Needs II core (`lib/items` functions). The `biostat` hook exists in stock, but this module also reads `return_link` from it, which stock may not pass.
- `itemcompare`, `qtyitemcompare` and `get_tradables` are global function names without a module prefix and could collide with other modules.
- If a module sets `specialdesc` in `iitems_tradables-top`, the default transfer is skipped and that module must do the transfer.
- The run function trusts `id` and `item` from the links offered on the previous page (forced navigation), and the history op does not check `SU_EDIT_COMMENTS` itself.
