# Show Favours

`classic-lotgd/showfavors.php` · **Category:** Stats · **Version:** 1.0 · **Author:** Oliver Brendel
**Requires:** None
**Source:** lotgd-archivist/1.x_modules (shinobi_legends)

## Summary
Tells the player how many favours they have with the death overlord when they visit the gypsy (the seer who lets you talk to the dead).

## Resurrection compatibility
**Not planned for conversion.** The game's character panel already shows a favor bar for dead players.

## What it does
- **Gypsy tent**: adds the line "You also have N favours with Ramius" (the `deathoverlord` game setting is used for the name).

## Settings
None.

## Player preferences
None.

## Hooks
- `gypsy` (priority 80) – prints the favour count.

## Database & files
None.

## Notes
None.
