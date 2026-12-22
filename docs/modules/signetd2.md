# Signet Maze 2: Aarde Temple

`classic-lotgd/signetd2.php` · **Category:** Signet Series · **Version:** 5.22 · **Author:** DaveS
**Requires:** signetsale 5.01
**Source:** signetseries.zip from dragonprime-reborn.ca

## Summary
The second Signet Series dungeon, a temple maze unlocked by buying the Earth map from signetsale after earning the Air Signet in signetd1. The player explores, fights, uses teleporters and earns the Earth Signet. Works like signetd1 (see that doc for the shared mechanics).

## What it does
- **Entry:** an **Aarde Temple** link in the tavern section of `earthmaploc`, once the Earth map is bought and the temple is not complete (or for signetsale `super` users).
- Same grid-maze system as signetd1: room descriptions, N/S/E/W movement with no turn cost, a small map, fixed monsters and doors (including lock-picking), random monsters (1 in 30 x 1 in `randenc` per step, up to `random`), and optional healing potions after fights. Losing a fight kills the player.
- **Temple donation:** a priest blocks the way to the High Priest until the player gives an offering. With the alignment module and `impalign` on, each donation of `costalign` gold gives +1 alignment (up to `alignmax` donations); access is granted after more than 5 donations or once the player's alignment is "good". Otherwise there are fixed 100/500/1000/5000 gold donation options. "Pocket lint" donations grow a server-wide lint pile (`nodonate`) that is burnt at 24 inches.
- Some actions lower alignment (-3, -5) when the alignment module is active.
- Earns the Earth Signet (news line) and Scroll 4 (readable from the signets bio page). No emergency exits; teleporters are used instead.
- Allprefs editor page for SU_EDIT_USERS.

## Settings
| Setting | Description | Default |
|---|---|---|
| random | Max random monsters | 5 |
| randenc | Likelihood of a random encounter (1 Common ... 20 Extremely Rare) | 10 |
| healing | Chance of healing potions after fights | 1 |
| impalign | Allow improving alignment by donating to the temple | 0 |
| costalign | Gold per alignment point | 1000 |
| alignmax | Max alignment points that can be bought | 20 |
| nodonate | Number of pocket-lint donations so far (counter) | 0 |
| earthmaploc | Where the Aarde Temple appears | game's village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| allprefs | Serialized progress (complete, earthsignet, scroll4, donated/donatenum, per-square flags) (view only) | empty |
| maze | Map layout (view only) | empty |
| pqtemp | Current square | empty |

## Hooks
- `village`: entry link.
- `scrolls-signetsale`: Scroll 4 link.
- `allprefs`, `allprefnavs`: allprefs editor link.

## Database & files
Prefs only. Code in `modules/signet/signetd2.php` and `modules/signet/signetd2_func.php`.

## Notes
- `implode($maze, ",")` uses the old reversed argument order, which throws a TypeError on PHP 8 when a player enters the dungeon.
- On completion it reads `get_module_pref('allprefssale','signetsale')`, a pref that does not exist (should be `allprefs`), so the HoF status value ignores the completion count.
- The allprefs editor (`op=superuser`) saves POSTed values with no second look at the superuser flags; it counts on the link only being shown to editors.
- Map images are loaded from `modules/signetimg/`.
- The settings note warns not to make `costalign` too expensive, since the donation gate must be passed to finish the temple.
