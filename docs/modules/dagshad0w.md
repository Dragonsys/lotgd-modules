# Shad0w Quest

`classic-lotgd/dagshad0w.php` · **Category:** Quest · **Version:** 1.0 · **Author:** Peter Corcoran
**Requires:** dagquests 1.1 (by Sneakabout)
**Source:** dagshad0w.zip from dragonprime-reborn.ca

## Summary
A Dag Durnick quest to hunt a "Shad0w" monster in the village sewers. Simple, open to every level, and with very generous defaults (10,000 gold, 20 gems, roughly doubled experience) that most servers will want to lower.

## What it does
- **Offer:** in Dag's quest list for players of level `minlevel`–`maxlevel` (default 1–15) who have not done it this DK; no reputation requirement and no penalty for refusing beyond closing the quest.
- **Search** (capital village, City Gates: "Search the Sewers (1 turn)"): costs 1 forest turn. On 1–10:
  - 1–4: nothing useful (bones, a dying traveller).
  - 5: +1 gem.
  - 6: a huge rat (level −1, player's attack, 0.8× defence, 0.9× HP; win 1–2% exp). Death costs all gold and 10% exp; the quest stays open.
  - 7–10: the Shad0w (level +1, 1.15× attack, 0.9× defence, 1.2× HP).
- **Shad0w victory:** exp × (`experience` − 1) — with the default 2.01 the player gains about 101% of their current experience — and the orb is taken. Reward on next visit to Dag's quest list: `rewardgold` (10,000) and `rewardgems` (20).
- **Shad0w defeat:** die, lose all gold and 10% exp; the quest is failed.
- Fleeing is allowed in both fights.
- Over `maxlevel` with the quest open: abandoned at new day, −1 reputation. Reset at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 10000 |
| rewardgems | Gem reward | 20 |
| experience | Experience multiplier (1.01–2.01) | 2.01 |
| minlevel | Minimum level | 1 |
| maxlevel | Maximum level | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | 0 none, 1 active, 2 done, 3 failed, 4 refused/abandoned, 5 reward pending | 0 |

## Hooks
- `village` – sewer search link in the capital.
- `dragonkilltext` – resets status.
- `newday` – abandons when over level.
- `dagquests` – reward hand-in and quest offer.

## Database & files
None.

## Notes
- Balance: with default settings the quest roughly doubles a player's experience and hands out 20 gems every dragon kill; consider lowering `experience`, `rewardgold` and `rewardgems`.
- Completing it does not change Dag reputation (other Dag quests give +3).
