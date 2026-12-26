# Fallen Samurai

`classic-lotgd/fallensam.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Harry B and Kenny Chu
**Requires:** None
**Source:** fallensam.zip from dragonprime-reborn.ca

## Summary
Tiny forest special: the player finds a dead samurai and takes the gold in his pouch.

## Resurrection compatibility
**Not planned for conversion.** A clean-room rewrite, [The Ronin's Oath](roninoath.md) (`roninoath`), replaces it, together with [Fallen Samurai II](fallensam2.md): a new quest for Resurrection Enhanced on Quest Hall, in [enhanced/roninoath/](../../enhanced/roninoath/README.md).

## What it does
- Forest special event (weight 100), no choices: gain a random level × `mingold` to level × `maxgold` gold (10–100 per level with the install defaults).

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find (multiplied by level), range 100–200 | 10 |
| maxgold | Maximum gold to find (multiplied by level), range 500–1000 | 100 |

## Player preferences
None.

## Hooks
- Event hook `forest` – the find (chance 100).

## Database & files
None.

## Notes
- The defaults lie outside the declared slider ranges; once an admin saves the settings page the values jump to at least 100 and 500 per level, a big increase.
- See also `fallensam2`, a much more generous variant.
