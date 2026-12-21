# Get Flu

`classic-lotgd/getflu.php` · **Category:** Forest Specials · **Version:** 1.2d · **Author:** MR Zone, modified by MarcTheSlayer
**Requires:** None
**Source:** getflu_v1.2d.zip from dragonprime-reborn.ca

## Summary
A contagious illness: players can catch the flu in the forest or while travelling, which gives a small attack/defence penalty for several game days. It spreads to clan members at new day and between players in PvP, and a Hall of Fame page lists who is sick.

## Resurrection compatibility
**Not planned for conversion.** An illness that only takes a few percent off attack and defence.

## What it does
- **Forest event** (chance 80) and **travel event** (chance 25):
  - Healthy and not immune: roughly `fluchance`% chance (default 20) to catch the flu for `elast` days (default 3); otherwise "you feel a little ill but it passes".
  - Already sick: 1/3 chance of a full cure (tissues) plus `dayssafe` days of immunity; otherwise the buff's attack and defence modifiers each improve by 0.01 (up to 0.99) and one flu day is removed. If the buff was missing it is re-applied and a day is added.
- **Flu buff** ("Flu Sickness"): permanent rounds, defence x`defeffect` (0.95), attack x`atkeffect` (0.98). Applies in training and PvP if those settings are on. Re-applied each new day while `fludays` remain; when it reaches 0 the player recovers and is immune for `dayssafe` days (default 5).
- **Clan spread**: at new day a healthy, non-immune clan member has `fluclanchance`% (default 20) to catch it if any clanmate currently has the flu; they are told who gave it to them.
- **PvP spread**: after a PvP win or loss, if one side has the flu and the other does not, the healthy side catches it; the victim gets a system mail.
- **Hall of Fame**: "Illnesses > The Flu" lists all current carriers.

## Settings
| Setting | Description | Default |
|---|---|---|
| fluchance | Chance to get the Flu (20–100) | 20 |
| fluclanchance | Chance to get the Flu from another clansman (0–100) | 20 |
| dayssafe | Safe from catching Flu again for this many new days | 5 |
| buffname | Name of Flu buff | `@Flu Sickness |
| elast | Number of days the Flu lasts (1–6) | 3 |
| defeffect | Defence multiplier (0.8–0.99) | 0.95 |
| atkeffect | Attack multiplier (0.8–0.99) | 0.98 |
| trainapply | Flu affects users when fighting masters | Yes |
| pvpapply | Flu affects users in PvP | Yes |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| hasflu | Does this user have the Flu | No |
| fludays | Days the Flu has left | 0 |
| dayssafe | Days left this player is immune | 0 |

## Hooks
- Event hooks `forest` (chance 80) and `travel` (chance 25).
- `newday`: flu countdown, recovery, immunity countdown, clan spread.
- `pvpwin`, `pvploss`: spread between attacker and defender.
- `footer-hof`: Hall of Fame link.

## Database & files
Queries `accounts` joined with `module_userprefs`. No tables of its own.

## Notes
- The clan query has `AND acctid <> $clanid` (compares account id to clan id) where it meant to exclude the player; harmless because the player is known not to have the flu.
- When the PvP *defender* infects the attacker, the system mail "You gave X the Flu" is sent to the defender with the defender's own name in it.
- The effect is mild (2–5% penalties) but the forest event chance (80) is high, so it will be seen often.
