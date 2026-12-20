# Mount Rarity

`classic-lotgd/mountrarity.php` · **Category:** Mounts · **Version:** 1.1 · **Author:** Red Yates
**Requires:** None

## Summary
Gives each mount a daily percentage chance of being in stock at the stables. Unlucky mounts can't be examined or bought that game day.

## What it does
- Once per game day it rolls 1–100 for every active mount; if the roll is above the mount's `rarity`, the mount is marked unavailable for the day, otherwise available.
- In the stables, unavailable mounts have their "examine" nav blocked on every stables page.
- The stables description either lists the out-of-stock mounts (`showout` on) or says to check again tomorrow.
- Adds a "Rarity" line to the mount's feature list.

## Settings
| Setting | Description | Default |
|---|---|---|
| showout | Show missing mounts list | 0 |

## Player preferences
None.

**prefs-mounts** (set per mount in the mount editor):

| Preference | Description | Default |
|---|---|---|
| rarity | Percentage chance of mount being available each day (1–100) | 100 |
| unavailable | Is mount unavailable today | 0 |

## Hooks
- `newday-runonce` — rolls availability for every active mount.
- `mountfeatures` — adds the Rarity value.
- `stables-desc` — shows the out-of-stock list or a hint.
- `stables-nav` — blocks the examine nav for unavailable mounts.

## Database & files
None. Reads the `mounts` table.

## Notes
- Only the `stables.php?op=examine&id=N` nav is blocked; it does not stop a player who already owns the mount from keeping it.
- With `showout` on, the "out of stock" header is printed even when nothing is out of stock.
