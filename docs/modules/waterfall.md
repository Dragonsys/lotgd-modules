# Waterfall

`classic-lotgd/waterfall.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Kevin Kilgore with help from Jake Taft
**Requires:** None (reads `globalhp` if active)

## Summary
A forest special where a hidden trail leads to a waterfall. Mostly mild outcomes (lost fight, healing, a gem or two), with a small chance of +1 max HP and a small chance of death.

## What it does
- Forest event (chance 100). Follow the trail or keep going.
- Following the trail (roll 1-12):
  - 1-5: lost, -1 forest fight.
  - 6-8: a ledge behind the waterfall; walk it or leave.
  - 9-12: drink from the falls or leave.
- **Ledge** (1-9): 1-4 find 1-2 gems; 5-8 slip, lose 25% of current HP and 15% of gold; 9 fall to your death (all gold lost, forest fights set to 0, news item).
- **Drink** (1-6): 1-3 heal to full; 4 heal to full and +1 max HP (tracked in `extrahps`); 5-6 sick, -1 forest fight.
- The +1 max HP is kept across dragon kills if `carrydk` is on (and `globalhp`'s `carrydk` is not off); otherwise it is removed at the next HP recalculation.

## Settings
| Setting | Description | Default |
|---|---|---|
| carrydk | Do max hitpoints gained carry across DKs? | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | How many extra hitpoints has the user gained? | (none) |

## Hooks
- `forest` (event hook, chance 100): the trail.
- `hprecalc`: subtracts `extrahps` from the HP total; if `carrydk` is off, also removes it from carried extra HP and zeroes the pref.

## Database & files
None.

## Notes
- Debug log messages assume a male player ("when he fell").
- Same HP-carry pattern as `stonehenge`.
