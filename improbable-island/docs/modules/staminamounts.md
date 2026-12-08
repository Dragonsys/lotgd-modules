# Stamina System - Mounts

`improbable-island/modules/staminamounts.php` · **Category:** Stamina · **Version:** 2009-01-12 · **Author:** Dan Hall
**Requires:** None declared (needs staminasystem / Improbable Island core stamina library)
**Source:** lotgd-archivist/Improbable-Island

## Summary
Lets each mount carry up to ten Stamina buffs (cheaper or more rewarding actions) that are applied when the mount is bought or sold and at every new day. Needs `apply_stamina_buff()` from Improbable Island's Stamina library.

## What it does
- In the mount editor, each mount gets ten buff slots. Each slot sets a name, the action or action class to buff, a cost modifier, an experience modifier, a duration in actions, and round/wear-off messages.
- When a player buys or sells a mount, and on each Stamina new day, every filled slot (one with a name, costmod or expmod) of the player's current mount is applied as Stamina buff `mountbuff1` … `mountbuff10`.

## Settings
None.

## Player preferences
None.

Mount preferences (`prefs-mounts`), repeated for slots 1–10:

| Preference | Description | Default |
|---|---|---|
| buffNname | Buff name | (empty) |
| buffNaction | Action to buff | (empty) |
| buffNclass | Class to buff | (empty) |
| buffNcostmod | Cost modifier | (empty) |
| buffNexpmod | Experience modifier | (empty) |
| buffNrounds | Rounds | (empty) |
| buffNroundmsg | Round message | (empty) |
| buffNwearoffmsg | Wear-off message | (empty) |

## Hooks
- `boughtmount` – applies the new mount's buffs.
- `soldmount` – runs the same code for the current mount.
- `stamina-newday` – reapplies the buffs each day (fired by the Stamina system).

## Database & files
Uses mount object prefs; no tables.

## Notes
- Selling a mount does not remove the old mount's buffs; they stay until they run out.
