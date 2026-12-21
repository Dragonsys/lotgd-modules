# Bee Hive

`classic-lotgd/beehive.php` · **Category:** Forest Specials · **Version:** 1.2 · **Author:** Robert
**Requires:** None
**Source:** beehive.zip from dragonprime-reborn.ca

## Summary
A one-page forest event: the player breaks open an old bee hive and either gains or loses 2 forest fights.

## Resurrection compatibility
**Not planned for conversion.** A one-page forest event that only gives or takes 2 forest fights.

## What it does
- Forest event (weight 25). No choices.
- With `percentage` chance (default 50) the hive has honey: +2 turns.
- Otherwise angry bees chase the player: −2 turns, only if the player has at least 2 left.

## Settings
| Setting | Description | Default |
|---|---|---|
| percentage | Chance the player gains (rather than loses) 2 turns | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 25.

## Database & files
None.

## Notes
None.
