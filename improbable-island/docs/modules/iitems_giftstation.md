# IItems - Gifting Station

`improbable-island/modules/iitems_giftstation.php` · **Category:** IItems · **Version:** 2009-06-07 · **Author:** Dan Hall, aka Caveman Joe, improbableisland.com
**Requires:** None declared (needs `iitems`; `iitems_weightandmass` for weights)
**Source:** lotgd-archivist/Improbable-Island

## Summary
A village shop where players send giftable IItems to other players; gifts arrive at the recipient's next new day. As written it copies the item without taking it from the sender, so it duplicates items.

## What it does
- Adds "Gifting Station" to the village market nav. A KittyMorph clerk offers free gift-wrapping.
- **Search**: the player types part of a name; matching unlocked accounts are listed (fuzzy `LIKE` with `%` between letters), excluding accounts with the same `uniqueid` as the sender.
- **Recipient's box**: each recipient has one box per day, holding up to `itemlimit` items (default 5) and `weightlimit` kg (default 3). The clerk reports what is already in it.
- **Giving**: the player sees a nav for each giftable item they carry (item and its carrier must both have `giftable`, carriers themselves excluded). Items too heavy for the remaining space are listed as "too heavy". Choosing one copies a single unit into the recipient's inventory with location `giftstation`.
- **New day (recipient)**: everything in location `giftstation` is moved to the main inventory and a "Something Awesome!" message lists the gifts. Gifts are anonymous; the text suggests sending a Distraction (II mail) to say who sent it.

## Settings
| Setting | Description | Default |
|---|---|---|
| itemlimit | Number of items a player can receive in one day | 5 |
| weightlimit | Total weight of items a player can receive in one day | 3 |

## Player preferences
None (uses the `items` pref of `iitems`).

## Hooks
- `village` – market nav.
- `iitems-superuser` – documents the `giftable` property in the item editor.
- `newday` – delivers waiting gifts.
- `iitems_inventory_from` – "Return to the Gifting Station" link when the inventory was opened from here.

## Database & files
No own tables. Reads `accounts` for the search; writes other players' `items` pref of `iitems`.

## Notes
- **Item duplication**: the give step copies `$inventory[$item]` to the recipient but never removes or decrements it in the sender's inventory. A player can send the same item repeatedly (up to 5 per recipient per day, any number of recipients or alts that pass the uniqueid check).
- The give step re-checks weight but not the item count limit.
- Writing the recipient's whole inventory pref without locking can overwrite changes the recipient makes at the same moment.
- The `iitems_inventory_from` return link has no `op`, which shows an empty page; the inventory link that would use it is commented out.
- The search escapes with `addslashes` (POST field), which is adequate for this `LIKE` but not ideal.
