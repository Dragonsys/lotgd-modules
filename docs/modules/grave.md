# Traveller's Grave

`classic-lotgd/grave.php` · **Category:** Travel Specials · **Version:** 1.1 · **Author:** Nightwind
**Requires:** cities 1.0

## Summary
A small travel event: the player can spend a forest fight praying at a roadside grave to gain favor with the death overlord (Ramius).

## Resurrection compatibility
**Not planned for conversion.** A small travel event that only gives favor for a forest fight.

## What it does
While travelling between cities, the player sees a crude grave. If they have forest fights left they can pray: costs 1 forest fight and gives a random 9–11 favor (`deathpower`). Otherwise, or by choice, they continue on.

## Settings
| Setting | Description | Default |
|---|---|---|
| minfavor | Minimum amount of favor given | 9 |
| maxfavor | Maximum amount of favor given | 11 |

## Player preferences
None.

## Hooks
- Event hook `travel` (chance 100 if `cities` is active, otherwise 0).

## Database & files
None.

## Notes
- Hardening: the turn check only hides the Pray link; the `pray` op relies on that rather than re-checking turns.
