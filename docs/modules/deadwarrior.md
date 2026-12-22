# Dead Warrior

`classic-lotgd/deadwarrior.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None
**Source:** deadwarrior.zip from dragonprime-reborn.ca

## Summary
A one-screen forest event: the player trips over a dead warrior and finds a pouch of gold.

## Resurrection compatibility
**Not planned for conversion.** The forest event fits on one screen and only gives a pouch of gold.

## What it does
- Forest event, chance 100. No choices: the player gains a random amount of gold between `level × mingold` and `level × maxgold` (default 10–100 per level). Logged to the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold per level (10–50) | 10 |
| maxgold | Maximum gold per level (100–1000) | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` – chance 100.

## Database & files
None.

## Notes
- No daily limit; it is free gold every time it triggers.
