# Rabbit Hole

`classic-lotgd/rabbithole.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** rabbithole098.zip from dragonprime-reborn.ca

## Summary
A one-page forest event: the player either trips in a rabbit hole and loses a forest fight, or avoids it, rests and gains one.

## Resurrection compatibility
**Not planned for conversion.** It is a one-page forest event that only gives or takes a forest fight.

## What it does
- Forest event, weight 100.
- With `percentage`% chance (default 50) the player gets stuck and loses 1 forest fight (if they have any); otherwise they rest and gain 1 forest fight.
- No choices.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentage | Chance (10–100) the player loses a turn; otherwise gains one | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (weight 100).

## Database & files
None.

## Notes
- The setting label says "gains or loses", but it is only the chance of losing; at the default the event is a net zero on average. Weight 100 makes it common.
