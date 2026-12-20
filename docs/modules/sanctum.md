# Order of the Inner Sanctum

`classic-lotgd/sanctum.php` · **Category:** Dragon Expansion · **Version:** 1.0 · **Author:** DaveS
**Requires:** dragoneggs 1.0
**Source:** dragoneggs0.zip from dragonprime-reborn.ca

## Summary
Part of the Dragon Eggs expansion: an invitation-only club. Players are recruited by a forest event, get a painful tattoo, and gain access to a private chat room (and the Sanctum location used by dragoneggs).

## What it does
- **Recruiting:** forest event with weight `chance` (default 30), once per day, for players with at least `mindk` + the dragoneggs base DKs. Non-members have a 1 in 4 chance of being invited; accepting sets an invitation valid until the next new day.
- **Joining:** the "Order of the Inner Sanctum" link appears in `sanctumloc` for invited players and members. Accepting gives a tattoo: hitpoints set to 1, and for `healnumber` new days (default 2) the player wakes with 1 hitpoint.
- **Members:** a lounge with commentary (`sanctum`), a numbered membership list, the newest member's name, and a `sanctum-enter` hook. Bios show the OIS tattoo.
- Members who meet the recruiter in the forest have a 1 in 5 chance of losing membership.
- Membership is lost at each dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| sanctumloc | Location of the Order | capital |
| mindk | DKs above the dragoneggs base needed | 0 |
| healnumber | Days for a tattoo to heal | 2 |
| sanctumnum | Members ever joined | 0 |
| newestmember | Name of the last member | |
| chance | Forest recruiter chance | 30 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| member | Member number (-1 invited, 0 not a member) | 0 |
| tatpain | Days left for the tattoo to heal | 0 |
| encounter | Met the recruiter today | 0 |

## Hooks
- `village`: link for invited players and members.
- `newday`: clears the invitation and encounter, tattoo pain.
- `bioinfo`: tattoo line.
- `dragonkill`: removes membership.
- `changesetting`: follows village renames.
- Event hook `forest`: `sanctum_chance()`.

## Database & files
No tables. Run code in `modules/sanctum/sanctum.php`. Commentary section `sanctum`.

## Notes
- None of note beyond the harsh tattoo (1 HP on joining and on each healing day).
