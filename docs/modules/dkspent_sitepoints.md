# Site points for dragonpoints

`classic-lotgd/dkspent_sitepoints.php` · **Category:** Dragonpoint Spending · **Version:** 20070130 · **Author:** Sixf00t4 - updated by Kendaer
**Requires:** None (uses `dkspent_savepoints` when the cost is above 1)
**Source:** dkspent_sitepoints0.zip from dragonprime-reborn.ca

## Summary
Lets players spend dragon points on donation ("site") points on the new-day dragon-point page.

## Resurrection compatibility
**Not planned for conversion.** Turning dragon points into Lodge points would undercut the Lodge's own economy.

## What it does
- Adds "Site Points + `sitepnts` (`dkpoints` dkpoints)" to the dragon-point choices (default 1 point for 5 donation points). If the cost is above 1, it needs saved points from `dkspent_savepoints`.
- Buying it adds `sitepnts` to the player's total donation points and relabels the needed saved points as "spnt".
- When a player's dragon points are reset, the donation points bought this way are subtracted again (this can leave available points negative).

## Settings
| Setting | Description | Default |
|---|---|---|
| dkpoints | How many dragon points it costs to get site points (needs Save Points module if above 1) | 1 |
| sitepnts | How many site points they get | 5 |

## Player preferences
None.

## Hooks
- `header-newday` (priority 100) – processes the purchase.
- `dkpointlabels` (priority 100) – adds the option.
- `pdkpointrecalc` – rounds bulk allocations to the cost.
- `dkpointspentreset` – removes the bought points on a dragon-point reset.

## Database & files
None.

## Notes
- **Bug that can be abused:** after a purchase the module calls `set_module_pref("saved","dkspent_savepoints")` without a value, so it writes the string into its own pref instead of lowering the Save Points count. With `dkpoints` above 1 the saved points are never used up, so the option stays buyable and players can keep converting single points into site points.
- In the bulk-spend path the award line is `donation == $count` (a comparison, not an assignment), so bulk-allocated site points give nothing.
- Points are added to `donation` (lifetime total), so they mix with real donations.
