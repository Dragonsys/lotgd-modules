# Usechow Bathroom Module

`classic-lotgd/usechow_bathroom.php` · **Category:** RPGSL · **Version:** 1.02 · **Author:** RPGSL
**Requires:** usechow 1.53
**Source:** usechow_bathroom.zip from dragonprime-reborn.ca

## Summary
Adds a paid bathroom to Draco's Diner (from usechow). Using it empties the bladder and has a small chance of granting extra forest turns.

## Resurrection compatibility
**Not planned for conversion.** It is an add-on for the diner in `usechow`, which is not planned.

## What it does
- On Draco's Diner pages a **Use the Bathroom (X gold)** nav appears while the player has used it fewer than `maxtimes` times today (default 2) and has the gold. Cost is `cost` x level (default 10 per level).
- Using it charges the gold, counts a use and sets the bladder module's `bladder` pref to 0.
- If `cangainturns` is on, chance of extra turns = dragon kills / `dkadjust` (default 5), clamped between `minchance` (5%) and `maxchance` (25%). On success the player gains `numberturns` turns (default 1).
- Uses reset every new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| cost | Cost to use the bathroom per level | 10 |
| maxtimes | Uses per day | 2 |
| cangainturns | Can characters gain turns | 1 |
| dkadjust | Divide DKs by this for the turn chance | 5 |
| minchance | Minimum chance of an extra turn (%) | 5 |
| maxchance | Maximum chance of an extra turn (%) | 25 |
| numberturns | Turns gained | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| usedtoday | Times used today | 0 |

## Hooks
- `usechow`: adds the bathroom nav at the diner.
- `newday`: resets `usedtoday`.

## Database & files
None. `modules/usechow_bathroom/readme.txt` has standard install steps (and mislabels the module as "Forest Labrynth").

## Notes
- Writes to the bladder module's pref even if bladder is not installed (harmless).
- The run page never checks `maxtimes` itself; the nav is only shown when the visit is allowed.
