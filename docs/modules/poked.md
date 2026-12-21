# Poked

`classic-lotgd/poked.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Robert
**Requires:** None
**Source:** poked.zip from dragonprime-reborn.ca

## Summary
Small forest event where someone pokes the player and runs off. Meant to sometimes give charm, gold or cost HP, but a bug means it never changes anything.

## Resurrection compatibility
**Not planned for conversion.** A forest event that only pokes the player, with at most a small charm, hitpoint or gold change.

## What it does
- Event chance 10. One of four outcomes (each 2 in 8):
  - A named NPC (one of `name1`-`name5`) pokes the player; news line "X was poked by Y". Then 1 in 5 each: +`reward` charm, -`reward` HP, +`reward` gold, otherwise nothing (2 in 5).
  - A fairy, a small boy, or a goblin pokes the player (text only).

## Settings
| Setting | Description | Default |
|---|---|---|
| name1-name5 | Names of possible pokers | Seth, Violet, Cedrik, Ramius, Sir Robert |
| reward | Charm/gold/HP gained or lost (1-10) | 1 |

## Player preferences
None.

## Hooks
- Event hook `forest` (chance 10).

## Database & files
None.

## Notes
- `poked()` does not declare `global $session`, so the charm, gold and HP changes are never applied (the messages still show; the HP check always sees 0 HP and says "no effect").
