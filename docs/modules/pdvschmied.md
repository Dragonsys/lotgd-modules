# PdV - Schmied

`classic-lotgd/pdvschmied.php` · **Category:** Der Platz der Voelker · **Version:** 1.0 · **Author:** Michael Jandke
**Requires:** wettkampf 1.0 (Platz der Voelker)
**Source:** fertigkeiten.zip from dragonprime-reborn.ca

## Summary
German festival stall where two travelling smiths permanently improve the player's current weapon or armor once. Text is German only.

## Resurrection compatibility
**Not planned for conversion.** I'm not converting the smiths' stall.

## What it does
- Appears on the Platz der Voelker during a festival when the daily roll against `chance` (default 75%) succeeds, or when `appear` is forced on.
- **Improve weapon**: costs `goldcost` x weapon damage gold (default 200 x dmg). Adds `improvement` (default 2) to weapon damage and attack, appends " (verbessert)" to the weapon name, and adds the price to the weapon's resale value. A weapon already marked "(verbessert)" is refused. Bare fists (damage 0) are refused with a joke.
- **Improve armor**: same with armor defense, defense and armor value. With armor defense 0 the player's shirt gets singed: " (angesengt)" is appended to the armor name.
- The improvement is lost when the player buys new equipment.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldcost | Gold per point of weapon/armor value | 200 |
| improvement | Points added (1-3) | 2 |
| chance | Chance (%) the stall appears during a festival | 75 |
| appear | Stall is present now | 0 |

## Player preferences
None.

## Hooks
- `newday-runonce`: rolls whether the stall appears (only during a festival).
- `pdvstände`: registers the stall.

## Database & files
None.

## Notes
- Clean, self-contained code; no PHP 8 issues seen.
- The "(angesengt)" suffix can be appended repeatedly.
