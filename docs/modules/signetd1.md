# Signet Maze 1: Aria Dungeon

`classic-lotgd/signetd1.php` · **Category:** Signet Series · **Version:** 5.22 · **Author:** DaveS
**Requires:** signetsale 5.01
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
The first of the five Signet Series dungeons (based on the 1985 game Phantasie). A grid maze in one village where the player explores room by room, fights fixed and random monsters, opens doors, finds scrolls, and earns the Air Signet needed to buy the next map from signetsale. Movement costs no forest turns.

## What it does
- **Entry:** an **Aria Dungeon** link in the tavern section of the village set by `airmaploc`, shown once the player has bought the Air map from signetsale and has not completed the dungeon (or always for players with signetsale's `super` pref).
- **Map:** a 34-column grid maze stored per player; each page shows the room title, a text description, North/South/East/West navs and a small graphical map of the dungeon around the player (images from `modules/signetimg/`).
- **Encounters:** fixed doors ("a Stubborn Door", level 1) and monsters (orc, orcs, giant ant, spider, rangers, evil scribe, kobolds, drip slimes, Bantir) at set squares, scaled to the player's level/attack/HP. Each win gives 50-150 gold and level x 8-17 + DK experience (doors: level x 2-5 exp). Losing a fight kills the player (no experience loss here) and adds a news line.
- **Random monsters:** each step has a 1 in 30 x 1 in `randenc` chance of a random fight, up to `random` per dungeon run.
- **Healing:** if `healing` is on and the player is below 60% HP after a win, there is a chance of a healing potion (full heal up to 200, partial heal) or a poisoned one (lose up to 50 HP).
- **Events:** traps, riddles, a trap door that closes behind the player, small gold/turn losses and gains, treasure (e.g. 126 gold and a gem), and the Air Signet, which is announced in the news. Scrolls 2 and 3 can be re-read from the signet bio page.
- **Completion:** with scrolls 2 and 3 and the Air Signet, the next visit marks the dungeon complete and it closes.
- **Emergency exits:** several exit squares let the player leave; `exitsave` controls whether they can come back in at that exit.
- **Allprefs editor:** superusers with Edit Users can edit a player's dungeon progress through the allprefseditor module.

## Settings
| Setting | Description | Default |
|---|---|---|
| random | Max random monsters per dungeon | 5 |
| randenc | Likelihood of a random encounter (1 Common ... 20 Extremely Rare) | 10 (Rare) |
| healing | Chance to find a partial healing potion after fights | 1 |
| airmaploc | Where the Air Dungeon appears | game's village name |
| exitsave | Return to the dungeon from an emergency exit (0 No, 1 Yes, 2 Require) | 0 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized dungeon progress (complete, airsignet, scrolls, per-square flags `locNNN`, start location, random count) | empty |
| maze | Map layout (view only) | empty |
| pqtemp | Current square | empty |

## Hooks
- `village`: entry link.
- `scrolls-signetsale`: Scroll 2 / Scroll 3 links on the signets page.
- `allprefs`, `allprefnavs`: allprefs editor link for SU_EDIT_USERS.

## Database & files
Prefs only. Page code `modules/signet/signetd1.php`, fight and misc ops `modules/signet/signetd1_func.php`. Map images in `modules/signetimg/`.

## Notes
- `implode($maze, ",")` uses the old reversed argument order, which throws a TypeError on PHP 8 when a player enters the dungeon.
- On completion it reads `get_module_pref('allprefssale','signetsale')`, a pref that does not exist (should be `allprefs`), so the HoF status value ignores the completion count.
- `exitsave` "Require" (2) behaves the same as "No" in the exit menu, and with "No" the start location is reset to the main entrance on entry, so the "you will re-enter at this location" message is wrong.
- Monster "defense" values are computed from the player's attack stat.
- The allprefs editor (`op=superuser`) saves POSTed values without checking superuser flags again; it counts on the link only being shown to editors.
