# Quest - The Would-Be Knight

`enhanced/wouldbeknight/wouldbeknight.php` · **Category:** Quest · **Version:** 1.0.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later, and `questhall` 1.2.0

> **New for Resurrection Enhanced.** The Would-Be Knight is a clean-room rewrite of the forest specials `wannabe1` and `wannabe2`. I wrote it from a description of what those modules do, without using their code or text. It lives in [enhanced/wouldbeknight/](../../enhanced/wouldbeknight/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
A quest on [Quest Hall](questhall.md) about a gangly young man in mismatched armour who calls himself Sir Pellam of the Low Road. He ambushes the player in the forest and is knocked down, and the player can chase him. They track him to his camp, beat him in a duel, and then either teach him properly or take his purse. Teaching him gives experience, quest points and a day-long defense buff, and the purse gives gold and a quest point.

## What it does
- **No village menu:** the quest adds no link to the village menu. It is taken in the forest or on the Quest Hall's board and played in the Quest Hall.
- **The start:** a forest event shows the young man bursting out of the brush with a woodcutter's axe. The player knocks him down without a fight screen and gains a little experience the first time (`meetexp` percent of their current experience, at least 1 point). He runs off and drops a painted shield crest. "Chase after him" starts the quest at once, and "Let him go" sets a mark, so the Quest Hall's board offers the quest from then on. The event comes only once for each player.
- **Step 1, track him:** the Quest Hall button "Track Sir Pellam" costs one forest fight a search. A search has a `trailchance` chance to find his camp (quest log: "Found his camp"). A search that finds nothing has an `ambushchance` chance that he drops out of a tree, which costs `ambushhurt` percent of the player's maximum hit points, never the last one. Otherwise it shows a line of flavour.
- **Step 2, the duel:** "Challenge him to a duel" costs nothing and starts a fight against Sir Pellam, built from the player's level and the `strength` setting and handed to the forest's own fight page. The fight page shows him with his own picture (`assets/wouldbeknight/pell.webp`) on a game that supports pictures for a module's foes, where the `creatureportrait` hook names it in the `src` key, and with the game's humanoid picture otherwise. Winning moves the quest on (quest log: "Won the duel") and pays nothing itself, with no gem and no extra turn. Losing is a normal forest death, and the quest stays at step 2.
- **Step 3, what to do with him:** "Teach him properly" gives experience, quest points and the buff Pell's Salute (quest log: "Taught him properly"). "Take his purse" gives gold and fewer quest points, with no experience and no buff (quest log: "Took his purse"). Either completes the quest.
- **Server checks:** every handler checks the step again on the server, and every button is a POST with a one-use token, so a reloaded page or a button of an old page pays nothing.
- **Step texts:** the Quest Hall shows a line for each step through its `questhall-steptext` hook.
- **Event share:** Resurrection takes only a plain number as an event chance, so the event is registered with 100 and the module's `collect-events` hook sets the real value: `startchance` percent of the forest's events while the player may start the quest and has not let him go, and 0 otherwise. The other events share the rest in the proportions they had, so the total never goes above 100. A share another quest module has already pinned for its own event is kept as it is, and only the other events share what is left.
- **Rewards by ending:** the module changes the amounts the Quest Hall pays, through its `questhall-reward` hook, so each ending pays what its own settings say.
- **Abandoning:** the module clears a waiting fight through the `questhall-abandon` hook and keeps the board offer, since the event does not come twice.
- **Pictures are optional:** the banner and the portrait are shown only when their files are in the module's `assets` folder, so the module works without them.

## Settings
| Setting | Description | Default |
|---|---|---|
| startchance | Percent of the forest's events that become the young knight while the quest can be offered (0 to 100) | 25 |
| meetexp | Percent of current experience gained for knocking him down, once (0 for none) | 2 |
| trailchance | Percent chance that one search finds his camp | 35 |
| ambushchance | Percent chance that a search that finds nothing ends with him dropping out of a tree | 25 |
| ambushhurt | Percent of maximum hit points the ambush costs (never the last one) | 15 |
| strength | Strength of the young knight in percent of an ordinary forest creature of the player's level | 100 |
| buffrounds | Rounds of fighting that Pell's Salute lasts (it ends with the day) | 60 |
| buffdefense | Defense bonus of Pell's Salute in percent | 10 |
| req_min_lev | Minimum level | 2 |
| req_max_lev | Maximum level (0 for none) | 0 |
| req_min_dk | Minimum dragon kills | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | 0 |
| req_quest | Quest that must be finished first (module name) | empty |
| req_superuser | Superusers may skip the level, dragon kill and quest limits (never the finished or waiting rule) | on |
| repeatable | The quest can be done again after it is completed; off means never offered again | off |
| repeat_days | Days after completing before it is offered again (only when repeatable; 0 is no wait) | 7 |
| reward_exp | Experience for teaching him properly | 100 |
| reward_explevel | More experience per level | 25 |
| reward_quest | Quest points for teaching him properly | 3 |
| purse_gold | Gold from his purse | 100 |
| purse_goldlevel | More gold per level | 40 |
| purse_quest | Quest points for taking his purse | 1 |

## Player preferences
| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |
| found | The player has let him go, so the board offers the quest (view only) |
| met | The player has knocked him down and had the experience for it (view only) |
| encounter | The forest encounter id of a duel that is waiting (view only) |

## Hooks
Used: `questhall-offers`, `questhall-accept`, `questhall-actions`, `questhall-act`, `questhall-steptext`, `questhall-abandon`, `questhall-reward`, `scene`, `collect-events`, `battle-victory`, `battle-defeat`, `alter-gemchance`, `newday`, `creatureportrait`, and the event hook `forest`.

## Database & files
- No tables.
- `modules/wouldbeknight.php`, the banner `assets/wouldbeknight/scene.webp` and Sir Pellam's portrait `assets/wouldbeknight/pell.webp`.

## Replaces
- [Wannabe Knight 1](wannabe1.md) (`wannabe1`) and [Wannabe Knight II](wannabe2.md) (`wannabe2`) by Robert, two forest specials in which a would-be knight attacks the player, runs off, and gives 2% of the player's experience; the second adds a chase with random results.

## Credits
The Would-Be Knight is a clean-room rewrite. Its starting idea, a would-be knight who ambushes the player in the forest, is driven off and can be chased, comes from `wannabe1` and `wannabe2` by Robert. No code or text from them is used. The original modules are described on their own pages, [Wannabe Knight 1](wannabe1.md) and [Wannabe Knight II](wannabe2.md).
