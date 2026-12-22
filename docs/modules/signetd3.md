# Signet Maze 3: Wasser's Castle

`classic-lotgd/signetd3.php` · **Category:** Signet Series · **Version:** 5.22 · **Author:** DaveS
**Requires:** signetsale 5.01
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
The third Signet Series dungeon, a castle maze unlocked by buying the Water map after earning the Earth Signet. The player explores, solves a prison/key puzzle, fights, and earns the Water Signet. Works like signetd1 (see that doc for the shared mechanics).

## What it does
- **Entry:** a **Wasser's Castle** link in the tavern section of `watermaploc`, once the Water map is bought and the castle is not complete (or for signetsale `super` users).
- Same grid-maze system as signetd1: room text, free movement, small map, fixed and random monsters (1 in 30 x 1 in `randenc` per step, up to `random`), optional healing potions. Losing a fight kills the player.
- Castle-specific content: a prison door that can be unlocked with a key, picked or bashed, falling traps, and several events that cost 10% of experience.
- Earns the Water Signet and Scroll 5 (readable from the signets bio page).
- Emergency exits ("Return to Village") when `exitsave` is 1 or 2.
- Allprefs editor page for SU_EDIT_USERS.

## Settings
| Setting | Description | Default |
|---|---|---|
| random | Max random monsters | 5 |
| randenc | Likelihood of a random encounter | 10 |
| healing | Chance of healing potions after fights | 1 |
| watermaploc | Where the Water Castle appears | game's village name |
| exitsave | Return to the dungeon from an emergency exit (0 No, 1 Yes, 2 Require) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized progress (complete, watersignet, scroll5, prisonkey, per-square flags) | empty |
| maze | Map layout (view only) | empty |
| pqtemp | Current square | empty |

## Hooks
- `village`: entry link.
- `scrolls-signetsale`: Scroll 5 link.
- `allprefs`, `allprefnavs`: allprefs editor link.

## Database & files
Prefs only. Code in `modules/signet/signetd3.php` and `modules/signet/signetd3_func.php`.

## Notes
- `implode($maze, ",")` uses the old reversed argument order, which throws a TypeError on PHP 8 when a player enters the dungeon.
- On completion it reads `get_module_pref('allprefssale','signetsale')`, a pref that does not exist (should be `allprefs`), so the HoF status value ignores the completion count.
- The allprefs editor (`op=superuser`) saves POSTed values without checking superuser flags again, and only the link being shown to editors protects it.
- Map images are loaded from `modules/signetimg/`.
