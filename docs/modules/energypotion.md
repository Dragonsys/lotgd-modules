# Energy Potion

`classic-lotgd/energypotion.php` · **Category:** Lodge · **Version:** 1.0 · **Author:** JT Traub
**Requires:** None
**Source:** lotgd-archivist/lotgd_1.x (1.0.6+classic+jt+ext/modules)

## Summary
A Hunter's Lodge item: spend donation points on a potion that usually gives one extra forest fight, sometimes none and sometimes several.

## What it does
- Lodge: "Energy Potion (30 points)". With too few unspent points the player is told to come back later; otherwise asked to confirm.
- On "Yes" the cost is spent and a roll of 0–100 is made:
  - ≤ `zchance` (10): no effect.
  - ≤ `zchance` + `echance` (10–30): 2 fights, then for each further slot up to `fcount` (3) another `echance`% roll adds one more.
  - otherwise: 1 extra fight.
- The result is added to the player's forest fights. There is no daily limit.

## Settings
| Setting | Description | Default |
|---|---|---|
| fcost | Donation cost for the potion | 30 |
| fcount | Max number of fights | 3 |
| zchance | Percent chance for 0 fights | 10 |
| echance | Percent chance for an extra fight | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| numbought | Potions bought over time | 0 |

## Hooks
- `lodge`: purchase nav.
- `pointsdesc`: registered, but see Notes.

## Database & files
None.

## Notes
- The hook is installed as `pointsdesc` but the code handles `pointsdescr`, so the description never appears in the Lodge's points list. If fixed, it would also increment the count twice.
- The "Yes" step doesn't check the available points again and trusts the navigation links that lead to it.
