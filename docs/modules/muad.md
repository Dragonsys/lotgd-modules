# Muad's Smoothie Shoppe

`classic-lotgd/muad.php` · **Category:** Village · **Version:** 1.2 · **Author:** Chris Vorndran, idea by Ken Stephens
**Requires:** None
**Source:** muad.zip from dragonprime-reborn.ca

## Summary
A village smoothie shop selling a combat buff that is addictive: regular drinkers grow more addicted, prices rise, and skipping a day brings a withdrawal debuff. Rehab can cure the addiction for gold.

## What it does
- "Muad's Smoothie Shoppe" in the tavern nav of `mloc`, for players with at least `mindk` dragon kills.
- **Menu**: Small, Medium or Large smoothie. Price = per-level cost x level, plus 2/3/4 x the player's current streak of consecutive drinking days (`co`).
- **Buff** "Muad's Smoothie" for 15 rounds: attack and defense multiplier = 1.3 minus (drinks today x 1–4%, larger sizes reduce it less) minus 1% per day since the last fix, but at least `mb`. The first drink each day also heals up to `ma` - drinks today HP. There is no limit on drinks per day.
- **Addiction**: each drink +1 addiction. On each new day an addicted player gains `is`/`im`/`il` more addiction depending on the last size bought. Not drinking on a day increases "days since last fix" and applies "Smoothie Withdrawal" (attack/defense x (1 - 5% per day), at least `mb`) at the next new day.
- **Rehab** (if `irh` and addiction >= `hrh`): costs addiction x `crh` gold and resets addiction. If the player cannot pay, 50% chance they die of an overdose, 50% chance they steal 1–1000 gold from the shop.
- Dragon kill resets everything except days since last fix.

## Settings
| Setting | Description | Default |
|---|---|---|
| is | Addiction increase per day from small | 2 |
| im | Addiction increase per day from medium | 4 |
| il | Addiction increase per day from large | 6 |
| irh | Is rehab available | 1 |
| hrh | Addiction points needed before rehab is offered | 10 |
| ma | Maximum HP gained | 15 |
| mb | Minimum buff modifier | 0.7 |
| smpl | Small smoothie cost per level | 10 |
| mdpl | Medium smoothie cost per level | 30 |
| lgpl | Large smoothie cost per level | 50 |
| crh | Rehab cost per addiction point | 100 |
| mindk | Minimum DKs before the shop appears | 0 |
| mloc | Location of the shop | game village name |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| la | Last size bought (None/Small/Medium/Large) | 0 |
| lev | Level of addiction | 0 |
| has | Has a drink been bought today | 0 |
| co | Longest time on a fix (consecutive days) | 0 |
| ti | Drinks bought today | 0 |
| da | Days since last fix | 0 |

## Hooks
- `newday` – addiction growth, streak tracking, withdrawal debuff.
- `village` – shop link.
- `changesetting` – follows a village rename.
- `dragonkilltext` – resets addiction.

## Database & files
None.

## Notes
- The failed-rehab branch is a gamble players can choose on purpose: with too little gold they have a 50% chance of up to 1000 free gold, with death as the other outcome.
- Unlimited purchases per day let players refresh the +30% buff before every fight.
- In `newday`, `$i` is undefined if `la` is 0 while addiction is above 0; the code then adds nothing.
- `ti` is set from addiction and immediately reset to 0 again in the same hook.
