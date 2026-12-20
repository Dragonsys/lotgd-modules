# Clan Training Room

`classic-lotgd/trainingroom.php` · **Category:** Clan · **Version:** 1.1 · **Author:** Robert
**Requires:** None
**Source:** trainingroom0.zip from dragonprime-reborn.ca

## Summary
A training room in the clan hall where clan members fight a Black Knight for a fixed experience reward, paid for in gold (or gems at higher DKs), with a cooldown of several days between sessions.

## What it does
- Adds **Enter Training Room** under "Clan Options" at the bottom of the clan hall.
- If the cooldown is over and the player has not trained today, they pay `feegold` gold (default 50) or, from `dkgems` dragon kills on (default 10), `feegems` gems (default 1) – the fee is only taken on a win.
- The Black Knight has 75% of the player's attack and defense and max HP + 4. Player buffs not allowed in training are suspended during the fight.
- **Win**: level × `amt` experience (default 25 per level), -1 forest fight, cooldown of `days` days (default 4).
- **Loss**: the player is left alive with 1 HP and a news line; no fee or cooldown.
- **Run**: 1 in 3 chance to escape (counts as trained today).
- The cooldown counts down each new day with an "aches and pains" message.

## Settings
| Setting | Description | Default |
|---|---|---|
| turncost | Turns a player must have before training | 5 |
| feegold | Cost in gold to train | 50 |
| dkgems | DKs after which the player pays in gems | 10 |
| feegems | Cost in gems to train | 1 |
| maxlevel | Max level for the player to train | 14 |
| days | Days between training sessions | 4 |
| amt | Experience per player level | 25 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| fighttoday | Trained today | 0 |
| daysleft | Days until they can train again | 1 |
| fighttotal | Total training sessions | 0 |

## Hooks
- `footer-clan` – Training Room link.
- `newday` – counts down the cooldown, clears `fighttoday`.

## Database & files
None.

## Notes
- `trainingroom_dohook()` has no `global $session`, so the applicant and `maxlevel` checks always pass; every clan member (including applicants) sees the link at any level.
- `turncost` is never read (`$turncost` is undefined in the run function), so the minimum-turns check does nothing; forest fights can go negative.
- Losing costs nothing and sets no cooldown, so players can retry immediately.
- On defeat `page_footer()` is called twice.
