# Annoying Kid

`classic-lotgd/annoyingkid.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Eric, edited by Zach
**Requires:** None
**Source:** annoyingkid.zip from dragonprime-reborn.ca

## Summary
A one-page joke event in the forest and on travel: a warrior shoves a whining kid, and the player either picks up a dropped gem or is knocked into a ditch.

## Resurrection compatibility
**Not planned for conversion.** A one-screen event with one small effect and no real choice.

## What it does
- Forest event (weight 100) and travel event (weight 20).
- With `gemsgain`% chance (default 45) the player gains 1 gem; otherwise they lose 1 forest turn (if they have any).

## Settings
| Setting | Description | Default |
|---|---|---|
| gemsgain | Chance to gain a gem (otherwise lose a turn), 0–100 | 45 |

## Player preferences
None.

## Hooks
- Event hook `forest` (100).
- Event hook `travel` (20).

## Database & files
None.

## Notes
- Weight 100 makes it as common as the most common forest events; with a 45% gem chance it is a fairly generous gem source.
- The text names real people (Sichae, Zach) from the author's circle.
