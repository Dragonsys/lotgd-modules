# Quest - The Would-Be Knight

`wouldbeknight.php` · **Category:** Quest · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces `wannabe1` and `wannabe2` (by Robert), two forest specials in which a would-be knight attacks the player, is driven off, and is perhaps chased. The Would-Be Knight is a clean-room rewrite: I wrote it from a description of what the old modules do, and no code and no text is taken from them.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/wouldbeknight/wouldbeknight.zip>

## What it does
A quest on the [Quest Hall](../questhall/README.md) about a gangly young man in mismatched armour who calls himself Sir Pellam of the Low Road. His real name is Pell. He means well, he is very bad at it, and he has never had anyone to teach him.

The quest is taken in the forest and played in the Quest Hall; it adds nothing to the village menu.

1. **The ambush (forest event, or the board).** While the player may start the quest, a forest event can show Pell bursting out of the brush with a woodcutter's axe. The player knocks him down without a fight screen and gains a little experience (`meetexp`, 2 percent of their current experience by default, at least 1 point), the first time only. He runs off shouting that this is not over, and drops a painted wooden shield crest with his real name scratched on the back. "Chase after him" takes the quest at once. "Let him go" changes nothing except that the Quest Hall's board offers the quest from then on. The event comes only once for each player: it does not appear again after he has been let go, while the quest is on, or after it is done.
2. **Track him (Quest Hall, step 1).** The button "Track Sir Pellam" costs one forest fight a search. Each search has a `trailchance` chance (35 percent by default) to find his camp, and the quest log says "Found his camp". On a search that finds nothing, there is an `ambushchance` chance (25 percent by default) that he drops out of a tree onto the player. That costs `ambushhurt` percent of the player's maximum hit points (15 by default), never the last hit point, and a line about the axe and the gorse bush. Otherwise a short line of flavour. With no forest fight to spare, the button says so and costs nothing.
3. **The duel (Quest Hall, step 2).** The button "Challenge him to a duel" costs nothing and starts a real fight against Sir Pellam, built from the player's level and a little weaker than the bandit of The Ronin's Oath by default (see below). The fight runs on the forest's own fight page, one click away ("Fight Sir Pellam"), so Run, autofight and the rest work as in any forest fight. A duel that is already waiting blocks a second one, and nothing is lost.
4. **Win or lose.** Winning moves the quest on and the log says "Won the duel". The fight itself pays no experience, no gold, no gem and no extra turn for a flawless win; the quest pays at its end. Losing is an ordinary forest death (the forest takes the gold and some experience, as with any creature), and the quest stays at step 2, so the player can come back and challenge him again.
5. **What to do with him (Quest Hall, step 3).** Two buttons. "Teach him properly" gives experience (100 plus 25 per level by default), 3 quest points and the buff Pell's Salute, and the log says "Taught him properly". "Take his purse" gives his savings as gold (100 plus 40 per level by default) and 1 quest point, with no experience and no buff, and the log says "Took his purse". Either one completes the quest.

Every page checks the step on the server again, and every button is a POST with the game's one-use token, so a button kept from an earlier page, or a reloaded page, does nothing.

**Sir Pellam** is built from the player's level on the scale of the game's own forest creatures (about 10.5 hit points, 2 attack and 1.4 defense a level), times the `strength` setting. The default is 100 percent, an ordinary creature of the player's level; The bandit leader of The Ronin's Oath is set to 120.

**Pell's Salute** raises defense by `buffdefense` percent (10 by default) for `buffrounds` rounds of fighting (60 by default). It ends with the day.

## Installing on Resurrection
Needs Resurrection Enhanced 1.8.0 or later.

1. Unzip `wouldbeknight.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `wouldbeknight.php` in `modules/`, its banner, Pell's portrait and `LICENSE` in `assets/wouldbeknight/` and this README in
   `docs/wouldbeknight/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `wouldbeknight` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'wouldbeknight'` to `resurrection_bundled_modules()` and `'wouldbeknight' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list. Install and activate [Quest Hall](../questhall/README.md) 1.2.0 first, then install this module and activate it.

The banner picture is shown through the game's `scene` hook. Pell's portrait is shown on the fight page through the `creatureportrait` hook (its `src` key), on a game that supports pictures for a module's foes; on an older game the fight card shows the game's humanoid picture instead. The module works without either picture file.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| startchance | Percent of the forest's events that become the young knight while the quest can be offered to the player | 0 to 100 | 25 |
| meetexp | Percent of the player's experience gained for knocking him down (at least 1 point; 0 for none) | 0 to 50 | 2 |
| trailchance | Percent chance that one search finds his camp | 0 to 100 | 35 |
| ambushchance | Percent chance that a search that finds nothing ends with him dropping out of a tree | 0 to 100 | 25 |
| ambushhurt | Percent of the player's maximum hit points that the ambush costs (never the last hit point) | 1 to 90 | 15 |
| strength | Strength of the young knight in percent of an ordinary forest creature of the player's level | 50 to 300 | 100 |
| buffrounds | Rounds of fighting that Pell's Salute lasts (it ends with the day) | int | 60 |
| buffdefense | Defense bonus of Pell's Salute in percent | 1 to 50 | 10 |
| req_min_lev | Minimum level | int | 2 |
| req_max_lev | Maximum level (0 for none) | int | 0 |
| req_min_dk | Minimum dragon kills | int | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | int | 0 |
| req_quest | Quest that must be finished first (module name) | text | empty |
| req_superuser | Superusers may skip the level, dragon kill and quest limits, to test it (never the finished or waiting rule) | bool | on |
| repeatable | The quest can be done again after it is completed. Off: it is never offered again once completed | bool | off |
| repeat_days | Real days after completing before it is offered again; used only when repeatable is on (0 is no wait) | int | 7 |
| reward_exp | Experience for teaching him properly | int | 100 |
| reward_explevel | More experience per level | int | 25 |
| reward_quest | Quest points for teaching him properly | int | 3 |
| purse_gold | Gold from his purse | int | 100 |
| purse_goldlevel | More gold per level | int | 40 |
| purse_quest | Quest points for taking his purse | int | 1 |

`startchance` is a share of the events, not a weight against them. The game first decides, with its own forest event setting, whether a special event happens at all. If one does, then while the player may start the quest and has not let him go, the young knight is that event in `startchance` percent of the cases, and the other forest events share the rest in the proportions they had. At 100 it is the only event, and at 0 it never comes. When the player may not start the quest, the event is never drawn and the other events share the draw as if it were not there. If another quest module has already pinned its own event to a share in the same draw, that share is kept exactly, and only the other events share what is left.

## Preferences
Kept by the module (administrators can see them on the Accounts page).

| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |
| found | The player has let him go or given the quest up, so the board offers it (view only) |
| met | The player has knocked him down and had the experience for it (view only) |
| encounter | The forest encounter id of a duel that is waiting (view only) |

## Limits
- The Quest Hall decides who may start the quest. The player must be on fewer quests than the hall's `maxquests` setting allows (1 by default), must not be on this one or have finished it (unless `repeatable` is on and `repeat_days` days have passed since), must be within the level and dragon kill limits above, and must have finished the quest named in `req_quest` (if any). By default that means level 2 or higher, with no upper limit. A superuser may skip the level, dragon kill and `req_quest` limits while `req_superuser` is on, but never the finished or waiting rule.
- Once completed, the quest is not offered again unless `repeatable` is switched on. Then it is offered again from the Quest Hall's board after `repeat_days` real days, restarts at step 1 and pays its rewards each time. The experience for knocking him down is paid only once for each player, ever.
- Abandoning the quest in the Quest Hall (if the hall allows it) clears the mark of a waiting duel. The event comes only once, so the board keeps offering the quest to a player who gives it up.
- The duel is a normal forest fight, so Run is always offered and works as in any forest fight. Running away or leaving the fight changes nothing: the quest stays at step 2. When he is beaten, the forest prints its own line, "You have slain Sir Pellam of the Low Road!", before the module's text, and that is how the game words every victory. The text of the quest says that he is only beaten, and he is back on his feet in the Quest Hall's last step.
- The module does nothing at a dragon kill: the game and the Quest Hall keep the player's progress.

## Credits
The Would-Be Knight is a clean-room rewrite. Its starting idea, a would-be knight who ambushes the player in the forest, is driven off and can be chased, comes from `wannabe1` and `wannabe2` by Robert. No code or text from them is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/wouldbeknight/scene.webp`) and Pell's portrait (`assets/wouldbeknight/pell.webp`) were generated by Dragonsys and are licensed CC BY-SA 4.0; see `assets/wouldbeknight/LICENSE`.
