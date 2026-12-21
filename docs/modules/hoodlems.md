# Hoodlems

`classic-lotgd/hoodlems.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Fliquid
**Requires:** None
**Source:** hoodlems.zip from dragonprime-reborn.ca

## Summary
A tiny forest event: hoodlems either beat the player up (lose a forest fight) or the player avoids them and gains one.

## Resurrection compatibility
**Not planned for conversion.** A tiny forest event that only gives or takes a forest fight.

## What it does
- Random forest event (weight 100).
- With `percentage`% chance the player is attacked and loses 1 forest fight (if they have any); otherwise they walk around them and gain 1 forest fight.
- No choices.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentage | Chance (10–100) the player loses 1 turn; otherwise gains 1 | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the encounter (chance 100).

## Database & files
None.

## Notes
- Converted from the "Rabbit Hole" module. The text refers to unpaid drugs, which may not suit every server.
