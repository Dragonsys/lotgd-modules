# Bladder

`classic-lotgd/bladder.php` · **Category:** PQcomp · **Version:** 2.01 · **Author:** Lonny Luberts
**Requires:** None
**Source:** bladder98.zip from dragonprime-reborn.ca

## Summary
A "needs" stat: the player's bladder fills up (mostly through other modules such as food and drink), and if it gets too full they wet themselves and lose charm. An optional inn toilet empties it.

## Resurrection compatibility
**Not planned for conversion.** A framework or shell module whose users are not converted, so it does nothing alone.

## What it does
- **Character stats** ("Vital Info"): a red Bladder bar, full at 20.
- **New day**: +2 bladder. If above 20, the player wet the bed (−2 charm, news line, level reset).
- **Village**: above 19 the player is warned ("You have to go potty really bad!") and there is a 10% chance a "does the peepee dance" comment is posted in the village chat; above 24 the player wets themselves (−2 charm, news, +5 odor with the `odor` module) and the level resets.
- **Outhouse**: if the `outhouse` module's `usedouthouse` pref is set, the bladder empties once per day on the next village/forest page.
- **Inn toilet** ("The Head", if `inntoilet` is on): empties the bladder; if the player is drunk (`drinks` module) it also lowers drunkenness by 10%.
- Other modules (e.g. usechow, housekitchen, housebathroom) raise or lower the `bladder` pref.
- Reset to 0 at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| newday | Bladder increase on new day | 10 |
| inntoilet | Add a toilet to the inn | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| bladder | Bladder level | 0 |
| emptied | Emptied bladder today | 0 |

## Hooks
- `charstats`: bladder bar.
- `dragonkill`: reset.
- `newday`: fill and bed-wetting check.
- `village`: warnings, accidents, outhouse emptying.
- `forest`: outhouse emptying.
- `inn`: toilet nav.

## Database & files
Toilet page code in `modules/lib/bladder.php` (identical copy in `modules/bladder/lib/bladder.php`). Inserts directly into the `commentary` table.

## Notes
- The `newday` setting is never used; the daily increase is hard-coded to 2.
- The inn toilet sets a `usedouthouse` pref under this module that is never reset, so after one use the toilet says "nothing left to relieve" forever.
- The commentary insert uses the table name `commentary` without `db_prefix()`, so it fails on installs with a table prefix.
