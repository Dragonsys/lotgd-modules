# Garrison's Training Center

`classic-lotgd/garrisons.php` · **Category:** Village · **Version:** 3.2 · **Author:** Gary Hartzell
**Requires:** None
**Source:** garrisons0.zip from dragonprime-reborn.ca

## Summary
A village gym where players can take one lesson a day each from two trainers for permanent attack, defence or max hitpoint gains, and get a daily massage for a random bonus. With default settings the lessons are free and unlimited, which is a steady stat boost every day. The lobby uses bare constants that crash on PHP 8.

## Resurrection compatibility
**Not planned for conversion.** I'm not planning to convert the gym.

## What it does
- Adds **Garrison's Training Center** to the fight nav section of the village `gtcloc`, for players with between `min_dk` and `max_dk` dragon kills (0 = no upper limit).
- **Court** (once per day): costs `c_cost` gold or gems, or nothing (`c_curr`, default Neither). Costs `c_turns` turns (default 0). Lesson gives +1 attack, +1 defence or +1 max HP (player's choice). Total lessons per DK capped by `c_lessons` (0 = unlimited). If a paid lesson is chosen without enough money, Court knocks the player down to 1 HP.
- **Garrison** (once per day, from level `g_level`): price `g_base_cost` + `g_dk_cost` x DKs, capped at `g_max_cost`, or free (default). Strength: +1 to +3 attack (always at least 1). Defence: 0 to +3 defence (25% chance of nothing). Endurance: +1 to +3 max HP. Costs `g_turns` turns. Capped by `g_lessons` per DK (0 treated as unlimited).
- **Bruno's massage** (once per day): `m_cost` gold or gems (default 200 gold). Random: full heal (or +25% temporary HP if already full) 2/6; +1 charm 1/6; +2 turns 2/6; +1 player fight 1/6.
- Daily flags reset on new day; lesson counts reset on dragon kill.
- Readme with version history: `modules/garrisons/garrisons.txt`.

## Settings
| Setting | Description | Default |
|---|---|---|
| gtcloc | Where the Center appears | game's default village name |
| min_dk | DKs needed before the Center is available | 0 |
| max_dk | After how many DKs the Center is no longer available (0 = infinite) | 0 |
| m_curr | Bruno charges gold (0) or gems (1) | 0 |
| m_cost | Massage cost | 200 |
| c_lessons | Total lessons with Court per DK (0 = unlimited) | 0 |
| c_turns | Turns lost by training with Court | 0 |
| c_curr | Court charges gold (0), gems (1) or neither (2) | 2 |
| c_cost | Court's charge | (none) |
| g_lessons | Total lessons with Garrison per DK | 0 |
| g_level | Level at which Garrison is available (10–15) | (none) |
| g_turns | Turns lost by training with Garrison | 0 |
| g_curr | Garrison charges gold (0), gems (1) or neither (2) | 2 |
| g_base_cost | Garrison's base charge | (none) |
| g_dk_cost | Additional charge per DK | (none) |
| g_max_cost | Maximum charge (0 = no maximum) | (none) |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| seencourt | Seen Court today | No |
| seengarrison | Seen Garrison today | No |
| seenbruno | Seen Bruno today | No |
| c_usedlessons | Lessons with Court this DK | (none) |
| g_usedlessons | Lessons with Garrison this DK | (none) |
| g_cost | Cost to train with Garrison (calculated) | (none) |

## Hooks
- `village`: Center link.
- `newday`: resets the three "seen today" flags.
- `dragonkill`: resets lesson counts.

## Database & files
None.

## Notes
- **PHP 8:** the lobby checks `$session[user][level]` with bare words; on PHP 8 this is a fatal "undefined constant" error, so the Center's main page will not load.
- `g_level` has no default; unset it reads as 0, so Garrison is available at every level until the admin saves the settings.
- With defaults (free, unlimited, no turn cost) every player gains roughly +1 from Court and +2 from Garrison to attack, defence or max HP every day until their next DK. Set costs, turn costs or lesson limits to tame this.
- The `g_lessons` description says "how many total lessons", but 0 is treated as unlimited.
- The gem-shortage message for Court says "gold".
