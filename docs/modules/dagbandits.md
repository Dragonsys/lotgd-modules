# Bandits Quest

`classic-lotgd/dagbandits.php` · **Category:** Quest · **Version:** 1.0 · **Author:** Sneakabout
**Requires:** dagquests 1.1

## Summary
A Dag Durnick quest for mid-level players with some reputation: hunt down a team of five bandits (scout, archer, two swordsmen, captain) at their camp outside the capital, then return to Dag for gold and gems.

## What it does
- **Offer:** when the player asks Dag about special bounties, the quest is offered if level is between `minlevel` and `maxlevel`, Dag reputation (`dkrep` from dagquests) is at least `minrep`, and the quest has not been taken this DK. Refusing sets the quest as declined for the DK (no rep change).
- **Searching:** while active, the capital village (game setting `villagename`) gets "Search for Bandits (3 turns)" in the gate nav. Costs 3 forest turns (refused if fewer than 3). 3-in-4 chance a Bandit Wolf attacks; otherwise you move on to the camp.
- **In the camp** ("Search for a Bandit", repeatable), each search rolls 1-5:
  - 1: fight a Bandit Wolf.
  - 2: arrow volley. If HP is at least about half of max, you lose 10-40% of current HP and may continue; otherwise you die (lose all gold and 10% experience).
  - 3-5: a lone bandit. The Nth lone bandit is, in order: Scout, Archer, Swordsman, Swordsman, Captain.
- Fights: wolf and bandits are scaled from the player's own level, attack, defense and max HP (Captain is level+1, 115% attack, 115% HP). Each win gives 0.6-1.2% of current experience. Killing the Captain completes the quest, giving an extra `experience`-1 fraction of experience, and sets the reward as pending.
- **Death** in any fight: lose all gold and 10% experience. Death to a bandit fails the quest and costs 2 rep.
- **Reward:** next time the player asks Dag about special bounties he pays `rewardgold` gold and `rewardgems` gems, posts news, and gives +3 rep.
- **New day:** if the quest is active and the player is above `maxlevel`, it is abandoned with -1 rep.
- Dragon kill resets the quest.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward | 5000 |
| rewardgems | Gem reward | 2 |
| experience | Quest experience multiplier (1.01-1.3) | 1.1 |
| minlevel | Minimum level for the quest (1-15) | 5 |
| maxlevel | Maximum level for the quest (1-15) | 11 |
| minrep | Minimum reputation with Dag | 2 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | Quest progress: 0 not taken, 1 active, 2 done, 3 failed, 4 refused/abandoned, 5 reward pending | 0 |

An undeclared pref `queststatus` (serialized array) counts lone bandits met.

## Hooks
- `village` — adds the search nav in the capital while the quest is active.
- `dragonkilltext` — resets `status` and `queststatus`.
- `newday` — abandons the quest if the player has outlevelled it.
- `dagquests` — pays a pending reward or offers the quest.

## Database & files
None.

## Notes
- The lone-bandit counter goes up on every encounter, even if the player flees that fight. After the fifth encounter, any further lone-bandit result shows no fight nav.
- A pending reward (status 5) is lost if the player kills the dragon before collecting it.
- `queststatus` is only reset at dragon kill, not when the quest fails.
- Since no module here raises rep before this quest except the other Dag quests, players must complete those first to reach `minrep` 2.
