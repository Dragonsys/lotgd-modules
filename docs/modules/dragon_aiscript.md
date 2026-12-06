# Dragon AI Script

`modules/dragon_aiscript.php` · **Category:** Forest · **Version:** 0.0.1 · **Author:** MarcTheSlayer
**Requires:** None
**Source:** dragon_aiscript_v0.0.1.zip from dragonprime-reborn.ca

## Summary
Lets the admin give the Green Dragon a creature AI script, the same kind of PHP snippet the core supports for normal creatures.

## What it does
- When the dragon fight is set up, the text in `aiscript` (if not empty) is attached to the dragon as its `creatureaiscript`, which the core battle code runs each round.
- `modules/dragon_aiscript/README.txt` contains an example script: if the `potions` module is active and the player carries healing potions, the dragon has a 1 in 3 chance per round (once it has lost 10+ HP) to eat one of the player's potions and heal fully.

## Settings
| Setting | Description | Default |
|---|---|---|
| aiscript | Dragon AI (PHP code, works like creature AI) | (empty) |

## Player preferences
None.

## Hooks
- `buffdragon` – attaches the AI script to the dragon.

## Database & files
- `modules/dragon_aiscript/README.txt` – example AI script.

## Notes
- The script is PHP code executed by the core; anyone who can edit module settings can run arbitrary code through it (same as creature AI).
- `install()` and `uninstall()` do not return `true`.
