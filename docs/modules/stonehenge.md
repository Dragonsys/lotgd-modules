# Stonehenge

`classic-lotgd/stonehenge.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Colin Harvie, updates by JT Traub
**Requires:** None (reads `globalhp` if active)

## Summary
The classic forest special: a stone circle the player can step into for an unpredictable result, from extra gems or max HP to instant death.

## Resurrection compatibility
**Not planned for conversion.** A forest gamble with random rewards or death, much like the bundled `glowingstream`.

## What it does
- Forest special event (chance 100). The player may enter the circle or leave it alone.
- Entering rolls 1-22:

| Roll | Odds | Result |
|---|---|---|
| 1-2 | 2/22 | Sent to the underworld: dies, keeps gold, -5% experience, news item |
| 3 | 1/22 | Dies, loses all gold, -10% experience, news item |
| 4-6 | 3/22 | +10% experience |
| 7-10 | 4/22 | +1-4 gems |
| 11-13 | 3/22 | +4 charm |
| 14-18 | 5/22 | Heal to full (or a harmless scare if already full) |
| 19-20 | 2/22 | +1 to `maxhp` permanent max HP (tracked in `extrahps`) |
| 21-22 | 2/22 | Lose up to 5 forest fights |

- Max HP gains are kept across dragon kills if `carrydk` is on (and `globalhp`'s `carrydk` is not off); otherwise they are removed at the next HP recalculation.

## Settings
| Setting | Description | Default |
|---|---|---|
| maxhp | How many hitpoints can Stonehenge give? (1-5) | 3 |
| carrydk | Do max hitpoints gained carry across DKs? | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| extrahps | How many extra hitpoints has the user gained? | (none) |

## Hooks
- `forest` (event hook, chance 100): the stone circle.
- `hprecalc`: subtracts `extrahps` from the HP total; if `carrydk` is off, also removes it from the carried extra HP and zeroes the pref.

## Database & files
None.

## Notes
- The prefs section title reads "Fairy Forest Event User Preferences" (copied from another module).
- About 14% of entries kill the player outright.
