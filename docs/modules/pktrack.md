# PK Tracking

`classic-lotgd/pktrack.php` · **Category:** Stat Display · **Version:** 1.51 · **Author:** Chris Vorndran
**Requires:** None
**Source:** pktrack.zip from dragonprime-reborn.ca

## Summary
Counts each player's PvP kills, shows the count in the stat bar and bio, and adds a "Player Kills" Hall of Fame ranking.

## What it does
- A PvP win (type `pvp`) adds 1 to the attacker's count. If `losses` is on, an attacker's loss adds 1 to the defender's count.
- **Stat bar**: "Player Kills" under the heading chosen in `wo`, if the player's `user_showpk` preference is on.
- **Bio**: "Player Kills: N".
- **Hall of Fame** "Player Kills": ranked list with name, kills, and whether the player is in your PvP range (level -1 to +2). Can hide players with 0 kills (`shz`) and superusers flagged hidden from leaderboards (`dispad`).

## Settings
| Setting | Description | Default |
|---|---|---|
| wo | Stat heading (Vital, Personal, Extra Info) | Vital Info |
| losses | Count attacker losses for the defender | 0 |
| pp | Results per HoF page | 50 |
| shz | Show people with zero PKs | 1 |
| dispad | Show superusers in HoF (No hides `SU_HIDE_FROM_LEADERBOARD` accounts) | No |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| user_showpk | Show Player Kills in the stat bar (player-editable) | 1 |
| count | Player kills | 0 |

## Hooks
- `charstats`, `pvpwin`, `pvploss`, `footer-hof`, `biostat`.

## Database & files
No tables.

## Notes
- The HoF page links loop over the rows on the current page instead of the total, so further pages cannot be reached.
- "Show people with zero PKs" only lists players who already have a `count` row; players who never had a kill or loss recorded do not appear either way.
- Leftover `debug($args)` calls in the PvP hooks.
