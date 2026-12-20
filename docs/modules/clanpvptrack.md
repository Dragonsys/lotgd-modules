# Clan PvP Tracking

`classic-lotgd/clanpvptrack.php` · **Category:** Clan · **Version:** 0.9 · **Author:** Qwyxzl
**Requires:** None
**Source:** Clans__clanpvptrack.zip from dragonprime-reborn.ca

## Summary
Counts every player's lifetime PvP wins and shows clan rankings by total PvP wins in the Hall of Fame and in each clan hall. The predecessor of Clan PvP Contest, without contest periods or rewards.

## What it does
- Each PvP win adds 1 to the attacker's `wins` pref; a PvP loss adds 1 to the defender's.
- **Hall of Fame**: "PvP by Clan" lists clans by the sum of their current members' wins (ties: fewer members first), `hofnum` per page.
- **Clan hall**: any clan member (including applicants) gets "PvP Rankings": the clan's total wins and its members sorted by wins, `clannum` per page.
- Wins belong to the player, so they move with the player when they change clans.

## Settings
| Setting | Description | Default |
|---|---|---|
| hofnum | Results per page in the HoF page | 50 |
| clannum | Results per page in the clan page | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| wins | Amount of PvP wins | 0 |

## Hooks
- `pvpwin`, `pvploss`: increment the winner's count.
- `process-create`: sets `wins` to 0 for new characters.
- `footer-clan`: "PvP Rankings" nav.
- `footer-hof`: "PvP by Clan" nav.

## Database & files
No tables. On install it inserts a `wins = 0` row into `module_userprefs` for every account (needed because the rankings join on that table). Rankings are raw SQL over `accounts`, `clans` and `module_userprefs`.

## Notes
- Rankings do not exclude locked accounts or superusers hidden from leaderboards.
- Page links on the clan rankings page go to `op=hof` instead of `op=clan`.
- The `wins` pref string has a leading space in its type (`, int|0`); harmless.
