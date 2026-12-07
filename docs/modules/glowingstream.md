# Glowing Stream

`modules/glowingstream.php` · **Category:** Forest Specials · **Version:** 1.1 · **Author:** Eric Stevens
**Requires:** None

> **Bundled with Resurrection v1.1.0.** [Legend of the Green Dragon Resurrection](https://git.dragonroost.org/Dragonsys/legend-of-the-green-dragon-resurrection) ships its own modified copy of this module under the same version number, reworked for PHP 8.4 and its security rules. On a Resurrection server, use that copy, not this file. A fresh Resurrection install activates it by default.

## Summary
A classic forest/travel special event: drink from a magic stream for a random reward or a chance of death.

## What it does
The player finds a glowing stream and chooses Drink or Don't Drink. Drinking rolls 1–10:
- 1 (10%): the player dies. Keeps gold, no experience lost; news item posted.
- 2 (10%): near death; lose 1 forest fight (if any) and HP drops to 10% of max (min 1).
- 3 (10%): HP restored to full and +1 forest fight.
- 4 (10%): find 1 gem.
- 5–7 (30%): +1 forest fight.
- 8–10 (30%): HP restored to full.

Not drinking just returns the player to the forest.

## Settings
None.

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 100).
- Event hook `travel` (chance 100).

## Database & files
None.

## Notes
- The file calls `debug("glowingstream")` at top level, so a debug line is emitted whenever the module file is loaded.
- Also fires as a travel event even though the text and the comment refer only to the forest.
