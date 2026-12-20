# Minotaur Quest

`classic-lotgd/dagminotaur.php` · **Category:** Quest · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** dagquests 1.1

## Summary
A Dag Durnick quest for mid-level players: search the caves for a minotaur, kill it, and bring its head back to Dag for gold and gems.

## What it does
- **Offer:** when the player asks Dag about special bounties and is between `minlevel` and `maxlevel` and has not had this quest this DK. Refusing marks it declined (no rep change).
- **Searching:** while active, the capital village gets "Search the Caves (1 turn)". Costs 1 forest turn. Roll 1-10:
  - 1-2: nothing found.
  - 3-4: find a dying traveller (flavour only).
  - 5: find 1 gem.
  - 6: fight a Lion (win gives 0.4-0.8% of experience).
  - 7-10: fight the Minotaur.
- **Minotaur:** level+1, 115% of your attack, 90% of your defense, 120% of your max HP.
- **Win:** experience x (`experience`-1), news entry, reward set as pending.
- **Reward:** next time the player asks Dag about special bounties he pays `rewardgold` gold and `rewardgems` gems and gives +2 rep.
- **Death** (lion or minotaur): lose all gold and 10% experience. Dying to the minotaur fails the quest and costs 1 rep.
- **New day:** if active and the player is above `maxlevel`, the quest lapses with -1 rep.
- Dragon kill resets the quest.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 1000 |
| rewardgems | Gem reward | 2 |
| experience | Quest experience multiplier (1.01-1.1) | 1.04 |
| minlevel | Minimum level for the quest (1-15) | 5 |
| maxlevel | Maximum level for the quest (1-15) | 9 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | 0 not taken, 1 in progress, 2 completed, 3 failed, 4 refused/lapsed, 5 reward pending | 0 |

## Hooks
- `village` — adds the search nav in the capital while active.
- `dragonkilltext` — resets `status`.
- `newday` — lapses the quest if outlevelled.
- `dagquests` — pays a pending reward or offers the quest.

## Database & files
None.

## Notes
- A pending reward is lost if the player kills the dragon before collecting it.
- The source is well commented and is a good template for writing new Dag quests.
