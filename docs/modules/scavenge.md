# Scavenger

`classic-lotgd/scavenge.php` · **Category:** Graveyard Specials · **Version:** 1.25 · **Author:** Copied and Pasted by Sneakabout
**Requires:** None (optionally reads `specialtydarkarts`)

## Summary
A graveyard special where a dead player can loot a pit of bodies, with a follow-up village event in which a wraith comes back to reward or punish them. Mostly risky for the player: many outcomes end all graveyard activity for the day.

## What it does
**Graveyard (while dead).** The player finds a pit of bodies and can search it or leave. Searching rolls 1-17:

| Roll | Result |
|---|---|
| 1-2 | +2-5 gems |
| 3-4 | +3-47 gold, +10 favor |
| 5 | +level*10 to level*100 gold, +1 gem, -1 charm |
| 6-7 | Already looted: -1 grave fight |
| 8-9 | Zombie bite: lose some soulpoints (min 1); then 50% chance of 2-15 gold, else -1 charm |
| 10 | Torn apart: soulpoints and grave fights set to 0, news item |
| 11-13 | Zombie pit: choose Flee or Pretend to be a Zombie |
| 14-15 | Trapped lost soul: choose Leave or Free |
| 16-17 | Wraith: +30-120 gold, terror level +1, wraith will visit (`seen_wraith`=1) |

- **Zombie pit / Flee**: every one of the 8 outcomes kills the player's graveyard day (soulpoints and grave fights to 0, news).
- **Zombie pit / Pretend**: succeeds if soulpoints <= (level*5+50) * random 0.4-0.8; otherwise the same "torn apart" result.
- **Lost soul / Leave**: -1 charm, +5 soulpoints, terror +2, wraith will visit, news item.
- **Lost soul / Free**: favor halved, terror -1 (if any), a friendly wraith will visit (`seen_wraith`=-1), news item.

**New day.** Terror level applies a debuff: 1 = "Terror" (15 rounds, atk/def x0.95), 2 = "Unnatural Terror" (20 rounds, x0.90), 3+ = "Unnatural Horror" (25 rounds, x0.75, terror -2). Terror decreases by 1 (or 2) each day.

**Village.** A village event; if a wraith visit is pending the player can approach the figure or move away (moving away clears the visit). Otherwise only flavor text.
- Freed soul (`seen_wraith`=-1): terror cleared, experience x1.2, "Blessing" buff (def x1.2, 15 rounds, survives new day).
- Terror 2+: if the player has `specialtydarkarts` skill >= random 3-12, they banish it and gain a Dark Arts skill point; otherwise they die of fear (HP 0, news).
- Otherwise roll 1-10: 1-2 lose all gold; 3-7 -1 turn; 8-9 -2 to -4 turns (min 0); 10 experience x0.95.

## Settings
| Setting | Description | Default |
|---|---|---|
| villagechance | Raw chance of the wraith appearing in the village (0-100) | 20 |
| gravechance | Raw chance of the pit appearing in the graveyard (0-100) | 20 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| terror_wraith | Wraith curse level | 0 |
| seen_wraith | Wraith visit pending: 1 hostile, -1 friendly, 0 none | 0 |

## Hooks
- `graveyard` (event hook, `gravechance`): the body pit.
- `village` (event hook, `villagechance`): the wraith visit.
- `newday`: applies and decrements the terror debuff.

## Database & files
None.

## Notes
- The village event fires at `villagechance` for everyone, but for players without a pending visit it only shows flavor text.
- Roll 6-7 (`gravefights--`) and village roll 3-7 (`turns--`) do not floor at 0.
- Dying of fear only sets hitpoints to 0 and adds a Daily News nav; it does not set `alive` to false itself.
- The Flee choice has no surviving outcome, so it is strictly worse than Pretend.
- Commented-out leftover code in `scavenge_install`.
