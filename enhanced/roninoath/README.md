# Quest - The Ronin's Oath

`roninoath.php` · **Category:** Quest · **Version:** 1.0.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces `fallensam` and `fallensam2` (by Harry B and Kenny Chu), two tiny forest specials in which the player finds a dead samurai and takes his gold. The Ronin's Oath is a clean-room rewrite: I wrote it from a description of what the old modules do, and no code and no text is taken from them.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/roninoath/roninoath.zip>

## What it does
A quest on the [Quest Hall](../questhall/README.md) that begins with a body by the forest road. The dead man is a wandering swordsman in foreign lacquered armour. A bandit leader has taken his sword, and his last wish is to be buried and to have the sword laid beside him. The player can see to that, and then decide what the sword is worth.

The quest is taken in the forest and played in the Quest Hall; it adds nothing to the village menu.

1. **The swordsman (forest event, or the board).** While the player may start the quest, a forest event can show them the dead man (the `startchance` setting). The first time, a small pouch at his belt pays gold (level times `pouchgold`, 10 by default) and is marked as taken, so it never pays again, however often the event comes back. A sealed journal is tied inside his coat. "Read the journal" shows his story (the oath he swore to his master, the robbers, the leader in the red scarf, his two requests) and starts the quest. "Leave him be" changes nothing except that the player now remembers the place: from then on the Quest Hall's board offers the quest, with the same journal scene when it is accepted, and the event can still come again.
2. **Give him a grave (Quest Hall, step 1).** The button "Give him a grave" costs one forest fight. With none to spare, it says so and costs nothing. The quest log says "Buried the swordsman".
3. **Find the bandit leader (Quest Hall, step 2).** The button "Search for the bandit leader" costs one forest fight a search. Each search has a `trailchance` chance (35 percent by default) to find his trail. A miss gives a short line of flavour text. A hit starts a fight against Hargan Redscarf, who is built from the player's level (see below). The fight runs on the forest's own fight page, one click away ("Fight Hargan Redscarf"), so Run, autofight and the rest work as in any forest fight. A search while a fight is already waiting costs nothing and changes nothing.
4. **Win or lose.** Winning moves the quest on and the log says "Took back the blade". The fight pays no experience, no gold and no gem, and no extra turn for a flawless win; the quest pays at its end. Losing is an ordinary forest death (the forest takes the gold and some experience, as with any creature), and the quest stays at step 2, so the player can look for him again tomorrow.
5. **The blade (Quest Hall, step 3).** Two buttons. "Lay the blade on his grave" gives experience (100 plus 25 per level by default), 3 quest points and the buff Ronin's Resolve, and the log says "Laid the blade to rest". "Keep the blade" sells it: gold (100 plus 50 per level by default) and 1 quest point, no experience and no buff, and the log says "Kept the blade". Either one completes the quest.

Every page checks the step on the server again, and every button is a POST with the game's one-use token, so a button kept from an earlier page, or a reloaded page, does nothing.

**Hargan Redscarf** is built from the player's level, on the scale of the game's own forest creatures (about 10.5 hit points, 2 attack and 1.4 defense a level), times the `strength` setting (120 percent by default), so he is a little tougher than an ordinary creature of the player's level.

**Ronin's Resolve** raises attack by `buffattack` percent (10 by default) for `buffrounds` rounds of fighting (60 by default). It ends with the day.

## Installing on Resurrection
Needs Resurrection Enhanced 1.8.0 or later.

1. Unzip `roninoath.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `roninoath.php` in `modules/`, its banner, Hargan's portrait and `LICENSE` in `assets/roninoath/` and this README in
   `docs/roninoath/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `roninoath` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'roninoath'` to `resurrection_bundled_modules()` and `'roninoath' => '1.0.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list. Install and activate [Quest Hall](../questhall/README.md) 1.2.0 first, then install this module and activate it.

The banner picture is shown through the game's `scene` hook. Hargan Redscarf's portrait is shown on the fight page through the `creatureportrait` hook (its `src` key), on a game that supports pictures for a module's foes; on an older game the fight card shows the game's humanoid picture instead.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| startchance | Percent of the forest's events that become the dead swordsman while the quest can be offered to the player | 0 to 100 | 25 |
| trailchance | Percent chance that one search finds the bandit's trail | 1 to 100 | 35 |
| pouchgold | Gold per level in the swordsman's pouch (0 for none) | int | 10 |
| strength | Strength of the bandit leader in percent of an ordinary forest creature of the player's level | 50 to 300 | 120 |
| buffrounds | Rounds of fighting that Ronin's Resolve lasts (it ends with the day) | int | 60 |
| buffattack | Attack bonus of Ronin's Resolve in percent | 1 to 50 | 10 |
| req_min_lev | Minimum level | int | 2 |
| req_max_lev | Maximum level (0 for none) | int | 0 |
| req_min_dk | Minimum dragon kills | int | 0 |
| req_max_dk | Maximum dragon kills (0 for none) | int | 0 |
| req_quest | Quest that must be finished first (module name) | text | empty |
| req_superuser | Superusers may skip the level, dragon kill and quest limits, to test it (never the finished or waiting rule) | bool | on |
| repeatable | The quest can be done again after it is completed. Off: it is never offered again once completed | bool | off |
| repeat_days | Real days after completing before it is offered again; used only when repeatable is on (0 is no wait) | int | 7 |
| reward_exp | Experience for laying the blade on the grave | int | 100 |
| reward_explevel | More experience per level | int | 25 |
| reward_quest | Quest points for laying the blade on the grave | int | 3 |
| keep_gold | Gold from selling the blade | int | 100 |
| keep_goldlevel | More gold per level | int | 50 |
| keep_quest | Quest points for keeping the blade | int | 1 |

`startchance` is a share of the events, not a weight against them. The game first decides, with its own forest event setting, whether a special event happens at all. If one does, then while the player may start the quest, the swordsman is that event in `startchance` percent of the cases, and the other forest events share the rest in the proportions they had. At 100 it is the only event, and at 0 it never comes. When the player may not start the quest, the event is never drawn and the other events share the draw as if it were not there. If another quest module has already pinned its own event to a share (Lost Bean does this for a player at step 2), that share is kept exactly, and only the other events share what is left.

## Preferences
Kept by the module (administrators can see them on the Accounts page).

| Preference | Description |
|---|---|
| queststep | Step of the quest, kept by the Quest Hall (view only) |
| found | The player has found the swordsman and walked away, so the board offers the quest (view only) |
| pouch | The player has taken the swordsman's pouch (view only) |
| encounter | The forest encounter id of a fight with the bandit leader that is waiting (view only) |

## Limits
- The Quest Hall decides who may start the quest. The player must be on fewer quests than the hall's `maxquests` setting allows (1 by default), must not be on this one or have finished it (unless `repeatable` is on and `repeat_days` days have passed since), must be within the level and dragon kill limits above, and must have finished the quest named in `req_quest` (if any). By default that means level 2 or higher, with no upper limit. A superuser may skip the level, dragon kill and `req_quest` limits while `req_superuser` is on, but never the finished or waiting rule.
- Once completed, the quest is not offered again unless `repeatable` is switched on. Then it is offered again after `repeat_days` real days, restarts at step 1 and pays its rewards each time. The pouch pays only once per player, ever.
- Abandoning the quest in the Quest Hall (if the hall allows it) clears the module's own marks: the one that makes the board offer it, and the one for a waiting fight. The pouch stays marked as taken. The swordsman can then come again in the forest.
- The fight with the bandit leader is a normal forest fight, so Run is always offered and works as in any forest fight. Running away or leaving the fight changes nothing: the quest stays at step 2.
- The module does nothing at a dragon kill: the game and the Quest Hall keep the player's progress.

## Credits
The Ronin's Oath is a clean-room rewrite. Its starting idea, a player who finds a dead swordsman in the forest and goes through what he left, comes from `fallensam` and `fallensam2` by Harry B and Kenny Chu. No code or text from them is used.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/roninoath/scene.webp`) and Hargan's portrait (`assets/roninoath/hargan.webp`) were generated by Dragonsys and are licensed CC BY-SA 4.0; see `assets/roninoath/LICENSE`.
