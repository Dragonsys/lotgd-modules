# The Avatars

`classic-lotgd/theavatars.php` · **Category:** Village Specials · **Version:** 1.1 · **Author:** shadowblack
**Requires:** alignment 1.7 (WebPixie, Lonny Luberts and Chris Vorndran)
**Source:** theavatars.zip from dragonprime-reborn.ca

## Summary
A random event that can strike almost anywhere: the player is pulled into a fog and meets one of three Avatars (good, balance, evil). If the Avatar matches the player's alignment they get a strong all-day buff; otherwise they must fight a tough Avatar.

## What it does
- Event in the forest, village, inn and gardens, and also in travel (if cities is installed) and the library (if library is installed). Chance `raw` (100), at most `perday` (2) times a day, for players with at least `mindk` DKs (others just feel a "cold wave").
- A random Avatar (1 in 3 each) appears:
  - **Heavenly Avatar**: good-aligned players get defense x2 for the rest of the day.
  - **Avatar of Balance**: neutral players get attack and defense x1.5 for the rest of the day.
  - **Infernal Avatar**: evil-aligned players get attack x2 for the rest of the day.
  - Anyone else must fight it: level +2, attack and defense `attack`/`defense` x the player's (1.4x), hitpoints `hp` x the player's max (1.5x). The player's attack is also halved by an "Ethereal Body" buff during the fight, and fleeing is impossible.
- Victory: 20% of current experience (minimum 100) and a news line. Defeat: death, all gold and 5% experience lost.
- Library install (`modules/theavatars/READ ME!!!.txt`): with library 2.73, edit two lines in `library.php` to remove `op=shelves` from the event link (keep the `&`) so the event works there.

## Settings
| Setting | Description | Default |
|---|---|---|
| mindk | DKs required before the event is available | 0 |
| perday | Encounters per day | 2 |
| raw | Raw chance to encounter (10–100) | 100 |
| attack | Avatar attack multiplier of player's attack | 1.4 |
| defense | Avatar defense multiplier of player's defense | 1.4 |
| hp | Avatar HP multiplier of player's max HP | 1.5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| avatar | Avatar currently encountered (0 None, 1 Heavenly, 2 Balance, 3 Infernal) | 0 |
| enctoday | Encounters today | 0 |

## Hooks
- `newday` – resets `enctoday`.
- Event hooks `forest`, `village`, `inn`, `gardens`, `travel` (if cities installed), `library` (if library installed) – `theavatars_chance()`.

## Database & files
None. Readme in `modules/theavatars/READ ME!!!.txt`.

## Notes
- The blessing buffs have `rounds => -1`, so they last for every fight until the next new day; a x2 attack or defense for a whole day is very strong.
- With the Ethereal Body buff halving the player's attack, the fight is hard for anyone not matching the Avatar; two forced fights a day are possible at default settings.
- The `travel` and `library` event hooks are only registered if those modules are installed when this module is installed.
