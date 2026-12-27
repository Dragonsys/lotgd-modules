# Save dragonpoints

`classic-lotgd/dkspent_savepoints.php` · **Category:** Dragonpoint Spending · **Version:** 20070130 · **Author:** Sixf00t4 - Mad Props to XChrisX, updated by Kendaer
**Requires:** None
**Source:** dkspent_savepoints0.zip from dragonprime-reborn.ca

## Summary
Adds a "Save Points" option to the dragon-point spending page so players can bank dragon points for later. Needed by the other `dkspent_*` modules, which sell bigger rewards for several saved points.

## Resurrection compatibility
**Not planned for conversion.** Banking dragon points for later changes how every other dragon point setting works, and the two modules that spend the saved points are not planned either.

## What it does
- Adds "Save Points" to the new-day dragon-point choices. Each saved point is recorded in the player's dragon-point list as "sv" and counted in the `saved` pref.
- Saved points by themselves do nothing; modules such as `dkspent_ffsvalue` and `dkspent_sitepoints` spend them.

## Settings
None.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| saved | How many points have they saved? | 0 |

## Hooks
- `header-newday` (priority 100) – adds single or bulk saved points to `saved`.
- `dkpointlabels` (priority 100) – adds the "Save Points" option.
- `dkpointspentreset` – meant to clear `saved` when dragon points are reset.

## Database & files
None.

## Notes
- The hook is registered as `dkpointspentreset` but the code checks for `dkspointspentreset`, so `saved` is never cleared when a player's dragon points are reset (e.g. by a respec item).
