# Kirin Hunt

`classic-lotgd/dagkirin.php` · **Category:** Quest · **Version:** 1.0 · **Author:** AI, based on work from Sneakabout Manticore
**Requires:** dagquests 1.1, lunarnewyear 1.01
**Source:** NB-Core/modules (quests)

## Summary
A seasonal quest offered by Dag Durnick in the inn during the Lunar New Year: hunt a Kirin in the forest for gold, gems, experience and Dag quest reputation. Written for the ninja-themed Shinobi Legends game.

## Resurrection compatibility
**Not planned for conversion.** This is a holiday or seasonal module, and I decided not to offer these on Resurrection Enhanced.

## What it does
- **Offer:** when a player asks Dag for a job (dagquests' "askquest" page in the inn), a masked figure offers the mission if it is currently the Lunar New Year (as defined by the lunarnewyear module's dates and `pre_days`/`post_days`), the player's level is between `minlevel` and `maxlevel`, and the player has not done this quest since their last dragon kill.
  - **Accept:** quest status 1.
  - **Decline:** status 4 (closed) and -1 Dag reputation.
- **Search:** with status 1, players in the capital village get "Search the Forest (1 turn)" in the gate nav section. It needs a forest turn; then (roll 1–7):
  - 2 in 7: lost, back to the village, turn wasted.
  - 2 in 7: a Rogue Ninja attacks (level -1, player's attack, 75% defense, 110% max HP). Win: about 0.4–0.8% of current experience; if HP hit 0 it is set to 1. Lose: death, all gold and 10% experience lost.
  - 3 in 7: the Kirin (level +2, 115% attack, 110% defense, 140% max HP). A "Kirin's Lightning" buff hits the player with 3 bolts per round for up to level x sqrt(dragon kills) damage each, for 20 rounds. Win: experience x (`experience` - 1) (default +10%), `rewardgold` gold and `rewardgems` gems, status 2, +3 reputation, news line. Lose: death, all gold and 10% experience lost, status 3, -1 reputation, news line.
- Running from either fight is allowed.
- **New day:** if the quest is still open (status 1) and the player's level is above `maxlevel` + 1, it fails (status 4, -1 reputation).
- **Dragon kill:** status resets to 0, so the quest can be offered again.

## Settings
| Setting | Description | Default |
|---|---|---|
| rewardgold | Gold reward for the Kirin Hunt | 2000 |
| rewardgems | Gem reward for the Kirin Hunt | 3 |
| experience | Quest experience multiplier (1.01–1.2) | 1.1 |
| minlevel | Minimum level for this quest | 1 |
| maxlevel | Maximum level for this quest | 15 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| status | Quest progress: 0 none, 1 accepted, 2 won, 3 killed by the Kirin, 4 declined/expired | 0 |

## Hooks
- `village`: "Search the Forest" link in the capital while the quest is open.
- `dragonkilltext`: resets the quest.
- `newday`: fails the quest for over-level players.
- `dagquests`: makes the offer in Dag's job list.

## Database & files
No tables or files. Calls `dagquests_alterrep()` from `modules/dagquests.php` and `lunarnewyear_islunarnewyear()` from `modules/lunarnewyear.php` (both in the repo).

## Notes
- With the default `maxlevel` of 15 the new-day expiry never triggers.
- The Kirin's lightning buff does no damage to players with 0 dragon kills (sqrt(0) = 0).
- The "Search the Forest" link stays available after the Lunar New Year ends as long as the quest is open.
- The lightning buff is only stripped on a win or loss; if the player flees, it stays until its 20 rounds run out in later fights.
- Opens a `<span>` on the accept/decline pages that is never closed (cosmetic).
