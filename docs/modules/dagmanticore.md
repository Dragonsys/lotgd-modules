# Manticore Quest

`classic-lotgd/dagmanticore.php` · **Category:** Quest · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** dagquests 1.1

## Summary
A Dag Durnick quest for high-level players: search the trails for a manticore that destroyed a wagon, kill it, and keep the loot found at the wreck.

## What it does
- **Offer:** when the player asks Dag about special bounties and is between `minlevel` and `maxlevel` and has not had this quest this DK. Refusing costs 1 Dag rep.
- **Searching:** while active, the capital village gets "Search the Trails (1 turn)". Costs 1 forest turn. Roll 1-7:
  - 1-2: wrong trail, back to town, turn wasted.
  - 3-4: fight a Grey Wolf (win gives 0.4-0.8% of experience and returns you to town).
  - 5-7: fight the Manticore.
- **Manticore:** level+2, 115% of your attack, 110% of your defense, 140% of your max HP, plus a "Manticore Spikes" buff for 20 rounds (3 spike attacks per round, each up to your level in damage).
- **Win:** experience x (`experience`-1), `rewardgold` gold and `rewardgems` gems paid on the spot, news entry, +3 rep. Quest done.
- **Death** (wolf or manticore): lose all gold and 10% experience. Dying to the manticore fails the quest and costs 1 rep.
- **New day:** if active and the player is more than one level above `maxlevel`, the quest lapses with -1 rep.
- Dragon kill resets the quest.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 2000 |
| rewardgems | Gem reward | 3 |
| experience | Quest experience multiplier (1.01-1.2) | 1.1 |
| minlevel | Minimum level for the quest (1-15) | 10 |
| maxlevel | Maximum level for the quest (1-15) | 14 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | Quest progress: 0 not taken, 1 active, 2 done, 3 failed, 4 refused/lapsed | 0 |

## Hooks
- `village` — adds the search nav in the capital while active.
- `dragonkilltext` — resets `status`.
- `newday` — lapses the quest if outlevelled.
- `dagquests` — offers the quest.

## Database & files
None.

## Notes
- The spikes buff is only removed on victory or death; if the player flees the manticore it stays until its 20 rounds run out.
- No reputation requirement, so this and the Minotaur quest are the ways to build rep for the Bandits quest.
