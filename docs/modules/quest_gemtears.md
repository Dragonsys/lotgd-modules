# Quest - Gemtears

`classic-lotgd/quest_gemtears.php` · **Category:** Quest · **Version:** 1.0 · **Author:** CortalUX
**Requires:** questbasics 1.0, cities 1.0, bankmod 1.1, raceelf 1.0, racedwarf 1.0, smith 1.1
**Source:** quest_gemtears.zip from dragonprime-reborn.ca

## Summary
A multi-step quest for the questbasics system: help the elf Elessa recover stolen gems by finding clues in the forest and the dwarven village, then defeating a Gem Phantasm. The default rewards are extremely large and the final fight can be skipped, so review before enabling.

## Resurrection compatibility
**Not started.** Needs the quest system (`questbasics`), which is replaced by [Quest Hall](questhall.md) (`questhall`); a conversion would switch it to Quest Hall, and a rewrite to work with the bundled Villages module. Its rewards are too big.

## What it does
Steps (quest stations):
- 0 → 1: village event in the elven village (weight 50): Elessa asks for help (only if no other quest is in progress).
- 1 → 2: forest event (weight 100): Smiythe the Smith, whose gems are turning to mush, unknowingly points to a cart heading for the dwarven village.
- 2 → 3: village event in the dwarven village (weight 50): the player finds the slime-filled gem cart.
- 3 → 4: at the bank (bankmod), in the elven village: "Ask Elessa about the Gem Gunk".
- 4: forest event (weight 100): the Gem Phantasm attacks. It has the player's max HP − 2 and attack/defense − 2, drops 1000 gold and gives 10% of the player's experience on victory (station → 5). Fleeing succeeds 2 in 5 times, costs a forest fight and fails the quest. Defeat takes all gems, applies normal forest-death losses and fails the quest.
- At the bank, "Return the Phantasm Core to Elessa" (elven village only) calls `end_quest()`, which pays the rewards.
- Eligibility: 10–20 hero points, exactly 2 dragon kills, levels 3–15.
- Rewards (default): 10,000 experience + 75 per level, 1000 gems, 10,000 gold + 7,500 per level, 50 quest points.
- Install: copy the module into `modules/` (readme `modules/quest_gemtears/readme.txt`).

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
- `footer-bank`: Elessa navs at stations 3 and 4.
- `footer-runmodule`: registered but does nothing.
- Event hooks `village` and `forest` via `quest_gemtears_chance()`.

## Database & files
Deletes and re-inserts this quest's rows in the unprefixed `quests` table (questbasics). Needs `lib/quests.php` from the questbasics pack (`classic-lotgd/lib/quests.php`).

## Notes
- **Bug (skippable fight):** the "Return the Phantasm Core" nav is shown at station 4, i.e. before the Phantasm is fought, and nothing is offered at station 5. A player can claim the full reward at the bank without fighting; a player who wins the fight never gets a return link.
- Default rewards (1000 gems, up to ~120,000 gold at level 15) are far beyond normal game balance; lower them.
- A `battle-defeat` handler exists in `dohook` but the hook is never registered.
