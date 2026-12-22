# Serverbalance

`classic-lotgd/serverbalance.php` · **Category:** Administrative · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** serverbalance.zip from dragonprime-reborn.ca

## Summary
Collects simple statistics at each dragon kill (average game days taken and gold on hand, and number of players, per dragon-kill count) and shows them as a table for megausers. Small balancing aid; the "Clear Stats" function does not work.

## Resurrection compatibility
**Not planned for conversion.** Its Clear Stats function does nothing, its wealth average is usually just the last player's gold, and any logged-in player can open its page, so it stays unconverted.

## What it does
- On every dragon kill it records, keyed by the player's dragon-kill count: a running average of the player's age (days in this DK), a running average of gold, and a player counter. The "average" is `(old + new) / 2`, so it weights recent kills heavily (the code comments admit this).
- Megausers (SU_MEGAUSER) get **Mechanics > Serverbalance** in the grotto: a table of DK number, average dragon age, average gold, and number of players.
- **Clear Stats** is meant to delete the collected data.

## Settings
None.

## Player preferences
None.

## Hooks
- `superuser`: grotto link for megausers.
- `dk-preserve`: records the statistics at dragon kill.

## Database & files
Uses `module_objprefs` (objtypes `Stats` with settings `Time`/`Wealth`, and `All` with `Players`, objid = DK number). No tables of its own.

## Notes
- The file starts with a short open tag `<?`, so it will not load on servers with `short_open_tag` off.
- `override_forced_nav` is set and the run function does not check superuser flags, so any logged-in player can open `runmodule.php?module=serverbalance` and view the stats, or request `op=clear`.
- `op=clear` cannot do damage anyway: its SQL refers to `a.objtype` with no table alias, so the query fails and nothing is deleted. It would also not clear the `All/Players` counts.
- The wealth average is read from objid = the gold amount instead of the DK number, so the previous wealth value is almost never found and the stored figure is usually just the last player's gold.
