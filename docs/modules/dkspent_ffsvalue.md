# Forest Fight value for dragonpoints

`classic-lotgd/dkspent_ffsvalue.php` · **Category:** Dragonpoint Spending · **Version:** 20070130 · **Author:** Sixf00t4 - Mad Props to XChrisX, updated by Kendaer
**Requires:** dkspent_savepoints 20050511
**Source:** dkspent_ffsvalue0.zip from dragonprime-reborn.ca

## Summary
Changes how dragon points buy forest fights: instead of the core "+1 forest fight per point", a forest-fight purchase costs several dragon points (using saved points from the Save Points module).

## Resurrection compatibility
**Not planned for conversion.** It changes what a dragon point buys, and it needs the saved points of `dkspent_savepoints`, which is not planned.

## What it does
- On the new-day dragon-point spending page, the core "Forest Fights" option is removed and replaced with "Forest Fights + `dkfights` (`dkpoints` dkpoints)". It is only offered when saved points plus unspent points cover the cost (default 3 points for 1 fight).
- Buying it uses the current point plus `dkpoints` − 1 saved points (relabelled from "sv" to "dkff" in the player's dragon-point list) and lowers the saved count.
- On each new day the player gets floor(number of "dkff" points / `dkpoints`) × `dkfights` extra forest fights.
- When points are spent in bulk, the allocation is rounded down to a whole multiple of the cost.

## Settings
| Setting | Description | Default |
|---|---|---|
| dkpoints | How many dragon points it costs to get forest fights | 3 |
| dkfights | How many forest fights they get | 1 |

## Player preferences
None (uses `dkspent_savepoints`'s `saved` pref).

## Hooks
- `header-newday` – processes a single "dkff" purchase.
- `dkpointlabels` – replaces the forest-fight option.
- `pdkpointrecalc` – rounds bulk allocations to the cost.
- `newday` – grants the extra forest fights.

## Database & files
None.

## Notes
- Uses `each()`, removed in PHP 8, in the `newday` hook.
- Existing core "ff" points a player already has are not converted; only new purchases are affected.
