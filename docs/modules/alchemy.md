# Angul's Alchemy

`classic-lotgd/alchemy.php` · **Category:** Village · **Version:** 1.3 · **Author:** Chris Vorndran
**Requires:** None
**Source:** alchemy.zip from dragonprime-reborn.ca

## Summary
A village shop where players pay gold and gems for a random elixir: combat buffs, charm, extra forest fights or experience. There is a daily limit. The code is heavily commented as a teaching example.

## What it does
- **Village nav** "Angul's Alchemy" (market section) in `alchemyloc`, for players with at least `mindk` DKs.
- Entering needs at least `goldcost` gold (5000) and `gemcost` gems (10). Otherwise the player is turned away.
- "Browse" works while today's count `times` is below `allow` (default 2). "Test Angul's Wares" charges the gold and gems and gives one of 8 equally likely results:
  1. Oceans Strength: 20 rounds, attack ×1.4.
  2. Forest Serenity: 20 rounds, defense ×1.4.
  3. Fire's Well: 20 rounds, attack ×1.6, defense ×0.8.
  4. Sun Shine: 20 rounds, attack ×0.8, defense ×1.6.
  5. Angul's Fury: lose half current HP; 30 rounds, attack and defense ×1.4. Counts as 2 uses.
  6. +1–10 charm.
  7. +2–5 forest fights.
  8. Lose half current HP; gain experience equal to `expgain` × current experience (10%). Counts as 2 uses.
- If an elixir buff is already active, buff results add 20 rounds (10 for result 5) instead.
- On a new day the count resets, with a message.

## Settings
| Setting | Description | Default |
|---|---|---|
| gemcost | Gem cost per elixir | 10 |
| goldcost | Gold cost per elixir | 5000 |
| allow | Elixirs per day | 2 |
| expgain | Experience multiplier for the black elixir (0–1) | 0.1 |
| mindk | Minimum DKs before the shop appears | 0 |
| alchemyloc | Shop location | capital village |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| times | Elixirs bought today | 0 |

## Hooks
- `changesetting`: follows village renames.
- `village`: shop nav.
- `newday`: resets `times`.

## Database & files
None.

## Notes
- `op=elixir` never checks gold, gems or the daily limit again; it counts on the enter and browse pages and on forced navigation.
- The text includes mild adult (BDSM-flavoured) themes.
