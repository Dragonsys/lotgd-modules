# Goose Walk

`classic-lotgd/goosewalk.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry Balzitch
**Requires:** None
**Source:** goosewalk.zip from dragonprime-reborn.ca

## Summary
One-line forest event: wading through a flock of geese, the player finds some gold.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
- Forest special event (chance 100). No choices.
- The player gains a random amount between level x `mingold` and level x `maxgold` gold (defaults give 10–50 per level). Logged in the debug log.

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find, multiplied by level (range 50–100) | 10 |
| maxgold | Maximum gold to find, multiplied by level (range 100–500) | 50 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).

## Database & files
None.

## Notes
- Both defaults lie below their own ranges; once an admin saves the settings, the minimum becomes at least 50 and maximum at least 100 per level, a big jump from the unsaved behaviour.
