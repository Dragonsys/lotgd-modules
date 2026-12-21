# Random Events

`classic-lotgd/rvent.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Robert
**Requires:** None (uses alignment if active)
**Source:** rvent0.zip from dragonprime-reborn.ca

## Summary
A flavor forest event with five short scenes whose text and small reward depend on whether the player is good, evil or neutral.

## Resurrection compatibility
**Not planned for conversion.** A flavor forest event with five short scenes and at most a few gold or favor.

## What it does
Forest event, weight 50. One of five scenes:
- Rabbit hole: neutral players lose 1 turn.
- Wounded peasant: good players get 1–3 gold, evil players 1–3 favor.
- Abandoned wagon: neutral players find 1–3 gold.
- Bandits robbing travelers: good and evil players get 1–3 gold.
- Sheriff's posse: text only.

Good/evil use the alignment module's `goodalign`/`evilalign` settings; without that module everyone is neutral.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest`: weight 50.

## Database & files
None.

## Notes
- `case 7` appears twice, so the second (wounded peasant) never matches it; the peasant only appears on a roll of 2.
