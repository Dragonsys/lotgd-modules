# AutoResurrection

`classic-lotgd/autoresurrection.php` · **Category:** General · **Version:** 1.3 · **Author:** Damien
**Requires:** None
**Source:** autoresurrection.zip from dragonprime-reborn.ca

## Summary
Marks dead characters as alive again after a number of real-time days, even if the player has not logged in, so they come back as PvP targets. Originally written for LotGD 0.9.8.

## What it does
- When a dead player views the Shades, the graveyard or the news, the time of death is recorded (if not already). A PvP victory records the time of death for the loser.
- The Shades and graveyard show "You'll be automatically resurrected in N days (real time)" (`deadtime_dks` or `deadtime_nodks`, default 4 each).
- Once per game day (`newday-runonce`), every account with `alive=0` whose recorded death is at least that many days old is set to `alive=1` in the database, and a news line "Some of us are once again back in the book of the living." is posted.
- A player's own new day clears the recorded death.

## Settings
| Setting | Description | Default |
|---|---|---|
| deadtime_nodks | Days dead until automatic resurrection (0 DKs), 1–30 | 4 |
| deadtime_dks | Days dead until automatic resurrection (1+ DKs), 1–30 | 4 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| deadflag | Has died | No |
| timeofdead | Time of death (Unix time) | 0 |

## Hooks
- `footer-shades`, `footer-graveyard`: record death time, show countdown.
- `footer-news`: record death time; clear it if the player is alive again.
- `battle-victory`: record death time of a PvP loser.
- `newday`: clears the player's flags.
- `newday-runonce`: resurrects eligible accounts.

## Database & files
Updates `accounts.alive` directly. No tables.

## Notes
- Only `alive` is changed; hitpoints and other state are left as they were at death.
- Dead accounts that never had a death time recorded (`timeofdead` = 0) count as dead since 1970 and are revived at the next run.
- The countdown text always shows the full setting, not the days remaining.
