# BattleArenaRankings in HOF

`classic-lotgd/hofbattlearena.php` · **Category:** Stats · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** battlearena 3.0
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Hall of Fame pages for the Shinobi Legends Battle Arena: current month, archived months and overall battle-point rankings, per city.

## What it does
- Adds "Monthly Battlearena Rankings" and "Overall Battlearena Rankings" to the Hall of Fame.
- **Monthly (default):** rebuilds the current month's snapshot by calling `battlearena_monthly()` (without deleting points) and shows the top 50 per arena city. Shows a "be patient" message if no monthly snapshot exists yet.
- **Months nav:** one link per stored month/year snapshot (cached 10 minutes).
- **Overall:** all players with battlepoints > 0, 50 per page, with Previous/Next buttons (cached 10 minutes per page).

## Settings
None.

## Player preferences
None.

## Hooks
- `hof-add` (priority 78) – adds the two links.

## Database & files
- Reads `module_objprefs` (battlearena `highscore` snapshots and per-city `battlepoints`) and `module_userprefs` (battlearena `battlepoints`).
- Includes `modules/battlearena/battlearena_monthly.php` (Shinobi Legends helper), which writes the month's `highscore` objpref.

## Notes
- **Security:** the Overall page takes the page offset from POST field `from` and puts it unescaped into `LIMIT $from,50`. A player can edit the form and inject into the query (limited by being in a LIMIT clause, but it can break queries or be abused on older MySQL). Cast it to int.
- Needs the Shinobi Legends `battlearena` 3.0; the repo's `battlearena.php` is version 2.2, so this module will not install against it.
- Every visit to the default page re-runs the monthly snapshot over all arena cities (uncached queries).
- `each()` is used to walk the arrays (removed in PHP 8). The helper `battlearena_monthly()` also compares against an undefined `$array`.
