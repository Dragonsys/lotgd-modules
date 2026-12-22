# Signet Maze 4: Fiamma's Fortress

`classic-lotgd/signetd4.php` · **Category:** Signet Series · **Version:** 5.22 · **Author:** DaveS
**Requires:** signetsale 5.01
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
The fourth Signet Series dungeon, a fortress maze unlocked by buying the Fire map after earning the Water Signet. The player explores, fights, collects Scrolls 6 and 7 and earns the Fire Signet. Works like signetd1 (see that doc for the shared mechanics).

## What it does
- **Entry:** a **Fiamma's Fortress** link in the tavern section of `firemaploc`, once the Fire map is bought and the fortress is not complete (or for signetsale `super` users).
- Same grid-maze system as signetd1: free movement, small map, fixed monsters, random monsters (1 in 30 x 1 in `randenc` per step, up to `random`, 0-40), optional healing potions. Losing a fight kills the player.
- Some random encounters pull a creature of a set level from the game's own `creatures` table (forest creatures).
- Earns the Fire Signet (with a news line) and Scrolls 6 and 7.
- Emergency exits controlled by `exitsave`.
- Allprefs editor page for SU_EDIT_USERS.

## Settings
| Setting | Description | Default |
|---|---|---|
| random | Max random monsters (0-40) | 5 |
| randenc | Likelihood of a random encounter | 10 |
| healing | Chance of healing potions after fights | 1 |
| firemaploc | Where the Fire Fortress appears | game's village name |
| exitsave | Return to the dungeon from an emergency exit (0 No, 1 Yes, 2 Require) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized progress (complete, firesignet, scroll6/7, per-square flags) | empty |
| maze | Map layout (view only) | empty |
| pqtemp | Current square | empty |

## Hooks
- `village`: entry link.
- `scrolls-signetsale`: Scroll 6 / Scroll 7 links.
- `allprefs`, `allprefnavs`: allprefs editor link.

## Database & files
Prefs only; reads `creatures`. Code in `modules/signet/signetd4.php` and `modules/signet/signetd4_func.php`.

## Notes
- `implode($maze, ",")` uses the old reversed argument order, which throws a TypeError on PHP 8 when a player enters the dungeon.
- On completion it reads `get_module_pref('allprefssale','signetsale')`, a pref that does not exist (should be `allprefs`), so the HoF status value ignores the completion count.
- The allprefs editor (`op=superuser`) saves POSTed values without checking superuser flags again; it counts on the link only being shown to editors.
- Map images are loaded from `modules/signetimg/`.
- If no forest creature exists at the chosen level, the creature query returns nothing and the fight starts with an empty monster.
