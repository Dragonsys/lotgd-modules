# Rabid Werewolf

`classic-lotgd/rabidwerewolf.php` · **Category:** Forest Specials · **Version:** 1.03 · **Author:** Enhas, based on tatmonster by Chris Vorndran
**Requires:** None (optional: racewerewolf)
**Source:** rabidwerewolf.zip from dragonprime-reborn.ca

## Summary
A forest fight event against a rabid werewolf. Werewolf-race players are left alone and find a gem; others must fight, and with the racewerewolf module a win may unlock becoming a werewolf.

## What it does
- Forest event, weight 75.
- If the player's race is "Werewolf", the beast leaves and the player finds 1 gem.
- Otherwise the player must fight (no fleeing): the werewolf has the player's level, 90% of their max HP, 110% of their attack and 85% of their defense.
- **Victory**: 5% of current experience (minimum 50); HP raised to at least 1. If `racewerewolf` is active and the player is not yet able to transform, a 50% chance of a bite that sets `racewerewolf`'s `cantransform` pref.
- **Defeat**: death, all gold on hand and 10% experience lost, news line.

## Settings
None.

## Player preferences
None (writes `racewerewolf` pref `cantransform`).

## Hooks
- Event hook `forest` (weight 75).

## Database & files
None.

## Notes
- The werewolf-kin branch leaves `specialinc` set; core clears it because no navs are added.
- No `dohook` or `run` function is defined (not needed for an event-only module).
