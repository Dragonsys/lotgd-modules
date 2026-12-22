# Mount Feeder

`classic-lotgd/mount_feeder.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** ShinobiIceSlayer
**Requires:** None declared (needs Shinobi Legends' inventory module)
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
A creepy old man who sells "Mount Feed" inventory items, in the forest as a random event and in the stables. Feeding the item restores the mount's buff, usually.

## Resurrection compatibility
**Not planned for conversion.** Mount Feed is an item of the Inventory system (`inventory`), and that system is not converted.

## What it does
- **Forest event** (only for players with a mount, at most once per day; chance `chance`, default 25). Feed costs level × mount feed cost × 1.1 gold.
  - **Buy Feed**: pay the gold and get one Mount Feed.
  - **Rob**: 10% he is carried off by a winged beast (then 10% he drops a feed, 10% the beast hits you for a third to a half of your current HP); 30% he surrenders a free feed; 60% he dares you to **Attack**.
  - **Attack**: fight a "Giant Beast!" (level +2, your attack +DK +5, your defense +DK +10, HP about level×10+50 plus a random amount). Win: 50% nothing, 30% one feed, 20% two feeds. Lose: lose `experienceloss`% experience (default 10) and all gold on hand, with a link to the Shades.
  - **Ignore**: leave.
- **Stables** (with a mount): "Visit Old Man" under Other. Feed costs level × mount feed cost × 1.2, limited by `limit` per day (default 1). There is also an "Ask about Feed" flavour option.
- **Using the item** (`modules/mount_feeder/item_code.php`, run by the inventory system): re-applies the mount buff. 1 in 5: rounds ×1.25. 1 in 5: of those, 10% turns the mount into a "Crazed Mount" buff that damages the player for 10 rounds, otherwise rounds ×0.75. Otherwise the normal buff.
- New day: resets the purchase and encounter counters.

## Settings
| Setting | Description | Default |
|---|---|---|
| limit | How many feed items can a player buy each game day? (1–5) | 1 |
| chance | How likely is this event in the forest? (1–100) | 25 |
| experienceloss | Percentage of experience lost after a lost fight | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bought | How many feeds the player has bought today | 0 |
| encountered | Has the player met the feeder in the forest today? | 0 |

## Hooks
- `newday`: resets `bought` and `encountered`.
- `stables-desc`: description line about the old man.
- `stables-nav`: "Visit Old Man" nav.
- Event hook `forest`: `feeder_chance()`, which is 0 without a mount or if already met today, otherwise `chance`.

## Database & files
- On install, inserts a "Mount Feed" row into the table `item` (no `db_prefix`). This is Shinobi Legends' inventory item table, and the row's exec code includes `modules/mount_feeder/item_code.php`.
- Uses `modules/inventory/lib/itemhandler.php` (`add_item_by_name`).

## Notes
- Depends on the Shinobi Legends inventory module and its `item` table layout; the install SQL fails without it. The insert is guarded only by "module not active", so reinstalling an inactive module can add duplicate items.
- The stable purchase sets `bought` to 1 instead of incrementing it, so with `limit` above 1 the daily cap is never reached. Forest purchases do not count toward the limit at all.
- On defeat, the module does not set `alive` to false itself. It relies on battle.php's state and only adds a Shades link.
- Superusers with SU_DEVELOPER get an "Escape to Village" nav during the fight.
