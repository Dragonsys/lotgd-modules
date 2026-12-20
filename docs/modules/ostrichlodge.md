# Ostrich Lodge Award

`classic-lotgd/ostrichlodge.php` · **Category:** Lodge · **Version:** 1.1 · **Author:** Billie Kennedy, Lonny Luberts
**Requires:** garlandstables (checked at install, not declared)
**Source:** ostrichlodge.zip from dragonprime-reborn.ca

## Summary
Lets players spend donation points in the Hunter's Lodge on an Ostrich Egg mount from Garland's Stables. Several parts are unfinished copy-paste (quest hut purchase does nothing).

## Resurrection compatibility
**Not started.** Would need a complete rewrite: it is an unfinished copy-paste whose link does nothing.

## What it does
- **Lodge** nav "Ostrich Egg (N points" (missing closing bracket) where N = `cost` (default 1000).
- Confirm page: if the player has enough unspent donation points and at least one gem, the player's mount is replaced with the "Egg" mount (by `eggid`), its mount buff is applied, `eggage` is set to a random 1-10, and `cost` points are spent. The gem is required but not taken. An existing mount is replaced without refund.
- **Lodge points description** lists the egg price.
- **Quest hut**: adds a "Fairy Dust" nav to `op=qbuy`, which the module does not handle (blank page).

Install: requires Garland's Stables to be installed (install fails otherwise) and a mount named exactly `Egg` to exist; its id is stored in `eggid`.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Donation points for an ostrich egg | 1000 |
| qcost | Quest points for an ostrich egg | 1000 |
| eggid | Mount id of the Egg | (set at install) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| eggage | Egg age (used by Garland's Stables to hatch it) | 0 |

## Hooks
- `lodge`: purchase nav.
- `pointsdesc`: price line.
- `questhut`: broken "Fairy Dust" nav.
- `questhutpointsdesc`: price line (shows an empty price).

## Database & files
Reads the `mounts` table.

## Notes
- `$qcost` is never read from settings, so the quest hut texts show an empty price; `op=qbuy` does not exist. The `qpointsdesc` case is never registered.
- `$playermount` is undefined, so the "hand over the reins to your ..." text shows a blank mount name.
- If `eggid` is 0 (no "Egg" mount at install), buying sets `hashorse` to an empty value and still spends the points.
