# roc Quest

`classic-lotgd/dagroc.php` · **Category:** Quest · **Version:** 1.0 · **Author:** Kristen Fox, Sneakabout
**Requires:** dagquests 1.1 (by Sneakabout)
**Source:** dagroc.zip from dragonprime-reborn.ca

## Summary
A short Dag Durnick quest for high-level players: lie in wait at a village near the forest and kill a giant Roc bird. One fight, paid on the spot.

## What it does
- **Offer:** in Dag's quest list for players of level `minlevel`–`maxlevel` (default 10–14) who have not done it this DK. Refusing costs 1 Dag reputation.
- **Search** (capital village, City Gates: "Find the Roc (1 turn)"): costs 1 forest turn. On 1–7:
  - 1–2: fall asleep, nothing happens (news line).
  - 3–4: a pack of coyotes (level −1, player's attack, 0.75× defence, 1.1× HP; win 0.4–0.8% exp). Fleeing is allowed.
  - 5–7: the Roc (level +1, 1.15× attack, 1.1× defence, 1.4× HP) with a 20-round beak buff (one extra hit per round up to player level).
- **Roc victory:** exp × (`experience` − 1) (default +10%), `rewardgold` (2000) and `rewardgems` (3), +3 Dag reputation, news line; the quest is done.
- **Roc defeat:** die, lose all gold and 10% exp, −1 reputation; the quest is failed. Coyote deaths cost gold and exp but leave the quest open.
- If the player is more than one level above `maxlevel` with the quest open, it is abandoned at new day (−1 reputation). Reset at dragon kill.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 2000 |
| rewardgems | Gem reward | 3 |
| experience | Experience multiplier (1.01–1.2) | 1.1 |
| minlevel | Minimum level | 10 |
| maxlevel | Maximum level | 14 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | 0 none, 1 active, 2 done, 3 failed, 4 refused/abandoned | 0 |

## Hooks
- `village` – search link in the capital.
- `dragonkilltext` – resets status.
- `newday` – abandons the quest when over level.
- `dagquests` – offers the quest.

## Database & files
None. Uses `dagquests_alterrep()` from dagquests.

## Notes
- Unlike most Dag quests there is no minimum reputation requirement.
- Players can run away from the Roc fight, then search again (1 turn each) without penalty.
