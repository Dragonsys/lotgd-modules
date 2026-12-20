# Toji, the Breathless Trooper

`classic-lotgd/toji.php` · **Category:** Forest Specials · **Version:** 1.0 · **Author:** Jasper Croft
**Requires:** None
**Source:** toji0.zip from dragonprime-reborn.ca

## Summary
A forest event where the player finds a dead trooper and can search his body for a random reward (gold, experience, a turn, or permanent attack/defense) or a penalty (damaged weapon/armor).

## What it does
- Forest special event with chance `chance` (default 100), suppressed once seen if `limit` is "once per DK" or "once per day".
- **Walk Away** ends the event. **Search Body** rolls 1–10:
  1. Gold: level × (`mingold`–`maxgold`), default 200–300 per level.
  2. +1 forest fight.
  3. Experience: level × (`minexp`–`maxexp`), default 100–500 per level.
  4. +2 attack (permanent).
  5. +2 defense (permanent).
  6. +2 attack, +1 defense.
  7. +2 defense, +1 attack.
  8. Weapon damaged: -1 attack and weapon damage, weapon renamed "Damaged ..." (only once; otherwise nothing).
  9. Armor damaged the same way.
  10. Both damaged (only if neither already is).

## Settings
| Setting | Description | Default |
|---|---|---|
| mingold | Minimum gold to find (× level) | 200 |
| maxgold | Maximum gold to find (× level) | 300 |
| minexp | Minimum exp to find (× level) | 100 |
| maxexp | Maximum exp to find (× level) | 500 |
| limit | Limit encountering Toji: 0 once per DK, 1 once per day, 2 no limit | 2 |
| chance | Chance to encounter Toji in the forest | 100 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| done | Has Toji been encountered | (empty) |

## Hooks
- `newday` – clears `done` when limit is once per day.
- `dragonkill` – clears `done` when limit is once per DK.
- Event hook `forest` – chance from `toji_chance()`.

## Database & files
None.

## Notes
- With the defaults (no limit, chance 100) players can farm permanent attack/defense points; 40% of searches give +2 to +3 stat points. Set `limit` before enabling.
- The "Damaged" prefix is removed by buying new equipment, so the penalty can recur after a shop visit.
