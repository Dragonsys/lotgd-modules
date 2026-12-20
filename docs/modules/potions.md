# Portable Potions

`classic-lotgd/potions.php` · **Category:** PQcomp · **Version:** 1.54 · **Author:** Lonny Luberts (0.9.8 conversion by Frederic Hutow, contributions JT Traub)
**Requires:** None
**Source:** portablepotions98.zip from dragonprime-reborn.ca

## Summary
Lets players carry up to 5 healing potions, bought from the Healer or found as random events, and drink one from the character stats bar to heal fully. Can also move the Healer's Hut from the forest to the village.

## What it does
- **Healer's Hut**: offers "Healing Potion" under Specials when the player can afford it and carries fewer than 5. Price is `ln(level) * maxhitpoints + ln(level) * 10` gold (at level 1 this is 0, so it becomes `dragonkills * 5`).
- **Character stats**: a "Healing Potions" row shows 6 potion icons (full or empty). Full icons are clickable to drink unless the player is fighting, dead, or on a newday, bio, dragon or (non-worldmapen) module page.
- **Drinking**: removes one potion and sets hit points to maximum (wasted if already at full health). The Continue link returns to the page the player was on (or the village).
- **Random events**: forest event with weight 100 while the player has fewer than 5 potions and fewer than 10 dragon kills (0 otherwise); travel event with weight 25. Each gives one potion if under the limit.
- **Dragon kill**: potion count resets to 1.
- **Move healer** (default on): blocks the Healer link in the forest and adds "Healer's Hut" to the village fight nav (not in the capital when the `cities` module is active); the healer's forest link is blocked.
- Install step: copy `modules/potions/images/potion.gif` and `potionclear.gif` into the game's `images/` folder.

## Settings
| Setting | Description | Default |
|---|---|---|
| movehealer | Move Healer from forest to village | 1 (yes) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| potion | Number of potions carried (0–5) | 1 |
| restrict | Restrict potion use on current page | 0 |
| restorepage | Page to return to after drinking (view only) | (empty) |

## Hooks
- `charstats`: potion icons and use links; records the return page.
- `dragonkill`: reset potions to 1.
- `header-healer`: potion purchase offer and `op=buyheal` handling.
- `village`: Healer's Hut link when moved.
- `forest`: blocks `healer.php`.
- Event hooks `forest` (weight 100 or 0 via `potions_chance()`) and `travel` (25).

## Database & files
No tables. Images in `modules/potions/images/` must be copied to `images/`.

## Notes
- Forest event weight 100 is very high compared to typical events (often 20–100), so low-DK players will find potions often.
- The purchase op does not recheck gold or the 5-potion cap; it relies on the link only being offered when affordable.
- `strrpos("&",$rp)` has needle and haystack reversed, so the return-page trimming never trims anything (the following `preg_replace` strips `c=` anyway).
- Reads `$_SERVER['argv']`, which is only populated when `register_argc_argv` is on.
- Sets a `restrict` pref on `usechow` when that module is active.
