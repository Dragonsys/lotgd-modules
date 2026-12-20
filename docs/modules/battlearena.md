# Battle Arena

`classic-lotgd/battlearena.php` · **Category:** PQcomp · **Version:** 2.2 · **Author:** Lonny Luberts
**Requires:** None
**Source:** battlearena98.zip from dragonprime-reborn.ca

## Summary
A village arena where players pay gold and a turn to fight a ladder of ten fixed gladiators, earning "battle points", gold and a spot on a ranking list. Nobody dies here: losers are healed. The player with the most battle points is shown as Arena Champion.

## What it does
- **Village nav** (fight nav section): "Battle Arena". It appears in the village named in `arenaloc`, or in every village when `homearena` is on.
- **Arena page**: shows the champion plaque, the gladiators the player may fight, and:
  - **Pay Entry Fee** – needs at least `fee` gold (default 50) and 1 turn. Takes the gold and 1 turn, then the player picks an opponent.
  - **Rankings** – every player with more than 0 battle points.
  - **Veteran's Lounge** – a commentary area ("battlearena" section), only for players with more than 120 battle points and more than 4 dragon kills.
- **Gladiators**: Cicero (level 9) up to Ultimus (level 17). Each is unlocked by a battle-point total and a dragon-kill count, e.g. Vibius needs 12 points and 1 DK, Maximus needs 1000 points and 9 DKs, Ultimus needs 2000 points and 16 DKs. Cicero is always available. Stats grow with the gladiator's place in the list. The top three get random extra stats and are raised to at least the player's attack and hitpoints.
- **Fight**: a normal battle with crowd and announcer flavour text and HTML health bars (uses `images/chart.gif`, `chart2.gif`, `chart3.gif` from the core images folder). Unless `allowspecial` is on, specialties are refused and all buffs (mount included) are removed for the fight and restored afterwards.
- **Win**: +N battle points (N = gladiator position, 1–10), gold of 75+15N to 100+75N (plus 0–200 extra for the last two), +50 gold "perfect fight" bonus if the player took no damage. Full heal and a news line.
- **Loss**: −N battle points, full heal, news line.
- After each result the leader is recalculated. If `indexstats` is on, the login page shows the current leader.

## Settings
| Setting | Description | Default |
|---|---|---|
| leader | Current Arena Leader (userid) | 0 |
| homearena | Arena appears in every village (meant to be home town with cities module) | false |
| fee | Gold charged per fight | 50 |
| arenaloc | Village where the arena appears | game's main village name |
| allowspecial | Allow specialties (and keep buffs) in arena fights | false |
| indexstats | Show leader on login screen | 1 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| battlepoints | Battle points earned | 0 |
| healthtemp | Opponent's starting health (for the health bar) | 0 |
| who | Index of last opponent | |
| health | Player HP last round (for announcer text) | |
| crhealth | Opponent HP last round | |
| newfight | First round of a new fight | 0 |

## Hooks
- `village`: adds the arena nav.
- `index`: shows the current leader on the login page.
- `dragonkill`, `namechange`: clear the cached leader name if the leader changed name.

## Database & files
No tables. Uses `module_userprefs` for the ranking query. Page code is in `modules/lib/battlearena.php`; an identical copy from the archive is in `modules/battlearena/battlearena98/lib/battlearena.php`.

## Notes
- The `homearena` logic is broken: the cities/home-town check is computed and then overwritten by `$display = (bool)homearena`, so with `homearena` on the arena shows in every village.
- The entry fee and turn are taken on the "pay" page, before an opponent is chosen; leaving from there loses them.
- Uses `each()` (removed in PHP 8) and `$session[user]` with a bare constant (fatal on PHP 8).
- The index hook reads `$leadername` uninitialised when there is no leader (notice only).
- Battle points can go negative.
