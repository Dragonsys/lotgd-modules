# Quest - The Ronin's Oath

`enhanced/roninoath/roninoath.php` · **Category:** Quest · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later, and `questhall` 1.2.0

> **New for Resurrection Enhanced.** The Ronin's Oath is a clean-room rewrite of the forest specials `fallensam` and `fallensam2`. I wrote it from a description of what those modules do, without using their code or text. It lives in [enhanced/roninoath/](../../enhanced/roninoath/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
A quest on [Quest Hall](questhall.md) that starts with a dead swordsman by the forest road. The player buries him, hunts down the bandit leader who took his sword, wins the blade back in a fight, and then either lays it on the grave or sells it. Laying it down gives experience, quest points and a day-long attack buff, and selling it gives gold and a quest point.

## What it does
- **No village menu:** the quest adds no link to the village menu. It is taken in the forest or on the Quest Hall's board and played in the Quest Hall.
- **The start:** a forest event shows a swordsman in lacquered armour, dead by the road. The first time, a small pouch pays gold (level times `pouchgold`), once for each player. "Read the journal" shows his story and starts the quest; "Leave him be" sets a mark, so the Quest Hall's board offers the quest from then on, and the event can come again.
- **Step 1, a grave:** the Quest Hall button "Give him a grave" costs one forest fight (quest log: "Buried the swordsman").
- **Step 2, the bandit leader:** the button "Search for the bandit leader" costs one forest fight a search. A search has a `trailchance` chance to find the trail; a miss shows a line of flavour. A hit starts a fight against Hargan Redscarf, built from the player's level and the `strength` setting, handed to the forest's own fight page. The fight page shows him with his own picture (`assets/roninoath/hargan.webp`) on a game that supports pictures for a module's foes, where the `creatureportrait` hook names it in the `src` key, and with the game's humanoid picture otherwise. Winning moves the quest on (quest log: "Took back the blade") and pays nothing itself, with no gem and no extra turn. Losing is an ordinary forest death, and the quest stays at step 2.
- **Step 3, the blade:** "Lay the blade on his grave" gives experience, quest points and the buff Ronin's Resolve (quest log: "Laid the blade to rest"). "Keep the blade" gives gold and fewer quest points, with no experience and no buff (quest log: "Kept the blade"). Either completes the quest.
- **Server checks:** every handler checks the step again on the server, and every button is a POST with a one-use token, so a reloaded page or a button of an old page pays nothing.
- **Step texts:** the Quest Hall shows a line for each step through its `questhall-steptext` hook.
- **Event share:** Resurrection takes only a plain number as an event chance, so the event is registered with 100 and the module's `collect-events` hook sets the real value: `startchance` percent of the forest's events while the player may start the quest, and 0 otherwise. The other events share the rest in the proportions they had, so the total never goes above 100. A share another quest module has already pinned for its own event (for example Lost Bean at step 2) is kept as it is, and only the other events share what is left.
- **Rewards by ending:** the module changes the amounts the Quest Hall pays, through its `questhall-reward` hook, so each ending pays what its own settings say.
- **Abandoning:** the module clears its own marks (the board mark and a waiting fight) through the `questhall-abandon` hook. The pouch stays marked as taken.

## Settings
| Setting | Description | Default |
|---|---|---|
| startchance | Percent of the forest's events that become the dead swordsman while the quest can be offered (0 to 100) | 25 |
| trailchance | Percent chance that one search finds the bandit's trail | 35 |
| pouchgold | Gold per level in the swordsman's pouch (0 for none) | 10 |
| strength | Strength of the bandit leader in percent of an ordinary forest creature of the player's level | 120 |
| buffrounds | Rounds of fighting that Ronin's Resolve lasts (it ends with the day) | 60 |
| buffattack | Attack bonus of Ronin's Resolve in percent | 10 |
| req_min_lev | Minimum level | 2 |
| req_max_lev | Maximum level (0 for none) | 0 |
| req_min_dk | Minimum dragon kills | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | 0 |
| req_quest | Quest that must be finished first (module name) | empty |
| req_superuser | Superusers may skip the level, dragon kill and quest limits (never the finished or waiting rule) | on |
| repeatable | The quest can be done again after it is completed; off means never offered again | off |
| repeat_days | Days after completing before it is offered again (only when repeatable; 0 is no wait) | 7 |
| reward_exp | Experience for laying the blade on the grave | 100 |
| reward_explevel | More experience per level | 25 |
| reward_quest | Quest points for laying the blade on the grave | 3 |
| keep_gold | Gold from selling the blade | 100 |
| keep_goldlevel | More gold per level | 50 |
| keep_quest | Quest points for keeping the blade | 1 |

## Player preferences
| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |
| found | The player has found the swordsman and walked away, so the board offers the quest (view only) |
| pouch | The player has taken the swordsman's pouch (view only) |
| encounter | The forest encounter id of a fight with the bandit leader that is waiting (view only) |

## Hooks
Used: `questhall-offers`, `questhall-accept`, `questhall-actions`, `questhall-act`, `questhall-steptext`, `questhall-abandon`, `questhall-reward`, `scene`, `collect-events`, `battle-victory`, `battle-defeat`, `alter-gemchance`, `newday`, `creatureportrait`, and the event hook `forest`.

## Database & files
- No tables.
- `modules/roninoath.php`, the banner `assets/roninoath/scene.webp` and Hargan Redscarf's portrait `assets/roninoath/hargan.webp`.

## Replaces
- [Fallen Samurai](fallensam.md) (`fallensam`) and [Fallen Samurai II](fallensam2.md) (`fallensam2`) by Harry B and Kenny Chu, two tiny forest specials in which the player finds a dead samurai, takes the gold from his pouch and, in the second, reads his journal for more gold, permanent attack and defense and 1000 experience.

## Credits
The Ronin's Oath is a clean-room rewrite. Its starting idea, a player who finds a dead swordsman in the forest and goes through what he left, comes from `fallensam` and `fallensam2` by Harry B and Kenny Chu. No code or text from them is used. The original modules are described on their own pages, [Fallen Samurai](fallensam.md) and [Fallen Samurai II](fallensam2.md).
