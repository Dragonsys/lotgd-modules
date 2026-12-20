# Backpack

`classic-lotgd/backpack.php` · **Category:** Bkobjects · **Version:** 0.5 · **Author:** Billie Kennedy
**Requires:** generalstore 1.0
**Source:** backpack.zip from dragonprime-reborn.ca

## Summary
A backpack sold in the General Store that gives a "Backpack" inventory page in the village. It holds nothing itself; other item modules list their contents through its hook.

## What it does
- **General Store**: without a backpack, "Buy Items > Backpack" for 1000 gold and 10 gems (hard-coded). With one, "Sell Items > Backpack".
- **Village**: "Inventory > Backpack" for owners. The page shows a short description and whatever other modules output through the `backpack` hook.
- **Selling**: only allowed when `inventorynum` is 0; it removes the backpack.

## Settings
None (prices are hard-coded).

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasbackpack | Does the user have a backpack | No |
| numitems | How many items this user's backpack can hold | 5 |
| inventorynum | How many items are currently in the backpack | 0 |
| showinbio | Show contents in the bio? | No |

## Hooks
- `village`: Backpack nav for owners.
- `generalstore`: buy/sell navs.
- Provides hook `backpack` for item modules.

## Database & files
None.

## Notes
- Selling pays nothing: `$sellprice` (400) and `$sellgems` (3) are set but never given, and no message is shown.
- `numitems` and `showinbio` are not used by this module.
