# The Barrel

`classic-lotgd/barrel.php` · **Category:** Village Specials · **Version:** 20070321 · **Author:** Sixf00t4
**Requires:** None
**Source:** barrel.zip from dragonprime-reborn.ca

## Summary
A village event: two men leave a barrel behind the bank. Breaking it open may shower the player with gold or gems, or it may be full of gunpowder and explode.

## What it does
Village event, chance `rawchance` (default 25) until the player has seen it `visitmax` times today (default 3).
- **Break it!** (counts as a visit), roll 1–100:
  - below `explode` (default 33, so 1–32): it explodes. If `killplayer` is on (default) the player dies (news line); otherwise they lose `playerhp`% of current hitpoints (default 50).
  - up to 50: gain `mingold`–`maxgold` gold (default 10–10000).
  - 51–100: gain `mingems`–`maxgems` gems (default 2–10).
- **Ignore the barrel**: nothing happens (also counts as a visit).
- Visits reset each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| explode | Percentage the barrel explodes | 33 |
| killplayer | Kill player on explode | Yes |
| playerhp | If not killed, percentage of hitpoints lost | 50 |
| visitmax | Number of times allowed to see the barrel per day | 3 |
| mingold | Min. gold in the barrel | 10 |
| maxgold | Max. gold in the barrel | 10000 |
| rawchance | Raw chance of seeing the barrel (5–50) | 25 |
| mingems | Min. gems in the barrel | 2 |
| maxgems | Max. gems in the barrel | 10 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| visits | Visits to the barrel today | 0 |

## Hooks
- `newday`: resets visits.
- Event hook `village`: chance from `barrel_seentest()`.

## Database & files
None.

## Notes
- With the defaults the reward is very generous: half of all breaks give 2–10 gems, and gold can reach 10000, up to three times a day.
- `barrel_install()` does not `return true`.
- When `killplayer` is off, the code reads `turnloss` / `turnslost` settings that do not exist, so no turns are lost.
- The `visits` pref is declared as `bool` although it is a counter.
