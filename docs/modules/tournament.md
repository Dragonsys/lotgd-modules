# Tournament

`classic-lotgd/tournament.php` · **Category:** Village · **Version:** 1.1 · **Author:** Excalibur / Talisman, 0.98 conv: Frederic Hutow, bug fix: LonnyL
**Requires:** None
**Source:** tournament098.zip from dragonprime-reborn.ca

## Summary
A long-running points contest: players pay an entry fee, then take one random-score challenge per character level (1–15). Staff end the tournament manually, paying gold and gems to the top three and wiping the scores.

## What it does
- **Village** (home city and capital when `cities` is active): "Tournament Center" and "Tournament Scores" links.
- **Entry**: costs `efeegold` gold (500) and `efeegems` gems (1), paid once per tournament.
- **Arena**: one challenge per character level 1–15 (dwarf tossing, running, etc. – flavour text varies by level). Each challenge awards a random 1–100 points; a perfect 100 also gives 1 gem. A level's challenge can be done once per tournament, so a player gets at most 15 challenges (more DKs do not reset this). Players above level 15 cannot compete.
- After each challenge the leader is recalculated; the login page shows "The current Tournament Leader is ...".
- **Scores**: overall ranking (points and number of trials), per-level ranking, and the player's own per-level scores.
- Total points show in the stats panel.
- **Staff** with the `super` pref get "Reset Tournament" in the grotto:
  - **Reset Tournament** (two confirmations): deletes all tournament prefs except `super`.
  - **Give Prizes**: the top three by points get `r1`/`r2`/`r3` gems and gold (gold goes to the bank), a system mail and a news line; then all scores are wiped.

## Settings
| Setting | Description | Default |
|---|---|---|
| leader | Current tournament leader (userid) | 0 |
| efeegold | Entry fee (gold) | 500 |
| efeegems | Entry fee (gems) | 1 |
| r1gold | Reward: 1st position (gold) | 10000 |
| r1gems | Reward: 1st position (gems) | 10 |
| r2gold | Reward: 2nd position (gold) | 8000 |
| r2gems | Reward: 2nd position (gems) | 8 |
| r3gold | Reward: 3rd position (gold) | 5000 |
| r3gems | Reward: 3rd position (gems) | 5 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| entry | User has paid entry fee | 0 |
| points | Tournament points | 0 |
| information | Serialized list of score/level pairs (view only) | |
| super | Admin/moderator control | 0 |

## Hooks
- `village` – Tournament links.
- `charstats` – tournament points.
- `superuser` – Reset Tournament link for staff with `super`.
- `index` – current leader on the login page (cached as `tournamentleader`).
- `dragonkill`, `namechange` – invalidate the leader cache when the leader's name changes.

## Database & files
No tables; uses `module_userprefs` and `accounts` directly. Prizes are written with a raw `UPDATE accounts SET gems=..., goldinbank=...`.

## Notes
- Uses `each()` to scan completed levels; this was removed in PHP 8, so the arena fails there.
- Prizes set absolute `gems`/`goldinbank` values computed from the database; if a winner is online, their session save can overwrite the prize.
- Scores are pure luck; the module says so ("it matters not how many dragons ye've slain").
- The level 2 low-score message prints an undefined `$point` instead of the points.
- The source file is Latin-1 encoded.
