# Quest - Lost Son

`classic-lotgd/quest_lostson.php` · **Category:** Quest · **Version:** 1.0 · **Author:** Peter Corcoran
**Requires:** questbasics 1.0, cities 1.0, racehuman 1.0, racetroll 1.0, alchemy 1.3
**Source:** quest_lostson.zip from dragonprime-reborn.ca

## Summary
A questbasics quest, closely copied from Quest - Gemtears: find Angul's missing child via clues in the forest and the troll village, then defeat the "Cone Clown Marionette". It has the same huge default rewards and the same skippable-fight bug.

## Resurrection compatibility
**Not started.** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](questhall.md) (`questhall`); a conversion would switch it to Quest Hall. It is also a re-texted copy of `quest_gemtears` with the same rewards and bugs.

## What it does
Steps (quest stations):
- 0 → 1: village event in the human village (weight 50): Angul asks the player to find her son (only if no other quest is in progress).
- 1 → 2: forest event (weight 100): a phone-book page is found.
- 2 → 3: village event in the troll village (weight 50): the child's phone book with "ITS THE CLOWN MUMMY!!!!!" scribbled on it.
- 3 → 4: on the Alchemy page: "Show Angul the phone book".
- 4: forest event (weight 100): the Cone Clown Marionette attacks (player's max HP − 2, attack/defense − 2; drops 1000 gold and 10% of the player's experience). Victory → station 5. Fleeing succeeds 2 in 5 times, costs a forest fight and fails the quest. Defeat takes all gold on hand, applies forest-death losses and fails the quest.
- On the Alchemy page: "Return the Child to Angul" ends the quest and pays rewards.
- Eligibility: 10–20 hero points, exactly 2 dragon kills, levels 3–15.
- Rewards (default): 10,000 experience + 75 per level, 1000 gems, 10,000 gold + 7,500 per level, 50 quest points.

## Settings
| Setting | Description | Default |
|---|---|---|
| req_min_hw | Required hero points | 10 |
| req_max_hw | Maximum hero points | 20 |
| req_min_dk | Required dragon kills | 2 |
| req_max_dk | Maximum dragon kills | 2 |
| req_min_lev | Minimum level | 3 |
| req_max_lev | Maximum level | 15 |
| req_quest | Quest required before this one | (empty) |
| req_superuser | Superusers can do the quest any time | true |
| reward_exp | Reward experience | 10000 |
| reward_explevel | Additional experience per level | 75 |
| reward_gems | Reward gems | 1000 |
| reward_gold | Reward gold | 10000 |
| reward_goldlevel | Additional gold per level | 7500 |
| reward_quest | Quest points awarded | 50 |

## Player preferences
| Preference | Description | Default |
|---|---|---|
| queststarted | Player has accepted the quest | false |
| queststation | Current quest step | 0 |

## Hooks
- `footer-runmodule`: quest navs on the `alchemy` module page at stations 3 and 4.
- Event hooks `village` and `forest` via `quest_lostson_chance()`.

## Database & files
Deletes and re-inserts this quest's rows in the unprefixed `quests` table (questbasics). Needs `lib/quests.php` from the questbasics pack (`classic-lotgd/lib/quests.php`).

## Notes
- **Bug (skippable fight):** "Return the Child to Angul" is offered at station 4, before the fight, and nothing at station 5, so the reward can be claimed without fighting and a player who wins never gets a return link.
- Default rewards (1000 gems, up to ~120,000 gold) are far beyond normal balance.
- Leftover text from the Gemtears template: Angul is sometimes called "Elessa"; the troll village is described as "caverns".
- A `battle-defeat` handler exists but the hook is never registered. The Alchemy navs do not check the player's location.
