# Trollish Spa

`classic-lotgd/spa.php` · **Category:** Village · **Version:** 1.3 · **Author:** Booger
**Requires:** `racetroll` (its village name is read at install; install fails if it is missing)

## Summary
A spa in the troll village where players trade gold and forest fights for a 15-round attack or defense buff.

## What it does
- Adds "Booger's Spa" to the market nav of the troll town.
- Two options, each costing `cost * level` gold and limited to `visitsallowed` visits per day (shared). The player must have at least 1 forest fight.
  - **Mudbath**: "Mudbath" buff, attack x(1.2 + d10/50), 15 rounds.
  - **Massage**: "Massage" buff, defense x(1.2 + d10/50), 15 rounds.
  - Buff strength is 1.22-1.40. Time spent also costs turns: d10 = 10 (and >2 turns) costs 3 fights and gives +1 charm; d10 7-9 (and >1 turn) costs 2 fights; otherwise 1 fight.
- Visits reset at new day; the stored town follows a village rename.

## Settings
| Setting | Description | Default |
|---|---|---|
| visitsallowed | Times players are allowed to visit per day | 1 |
| cost | How much gold does a visit cost per level | 30 |

A hidden setting `town` (not in the settings list) is filled at install from `racetroll`'s `villagename`.

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visitstoday | Number of visits today | 0 |

## Hooks
- `village`: adds the spa link in the troll town.
- `newday`: resets `visitstoday`.
- `changesetting`: updates `town` when that village is renamed.

## Database & files
None.

## Notes
- Because `town` is not in the settings list, admins cannot change the location from the module settings page; it is fixed at install time.
- Both buffs use the same buff name `spa`, so a second visit replaces the first buff.
