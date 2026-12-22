# Quest Hall

`enhanced/questhall/questhall.php` · **Category:** Village · **Version:** 1.2.1 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced 1.8.0 or later

> **New for Resurrection Enhanced.** Quest Hall is a clean-room rewrite of the quest pack's `questbasics` module. I wrote it from a description of what that module does, without using its code or text. It lives in [enhanced/questhall/](../../enhanced/questhall/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
A shared base for quest modules, and a hall in the village where players spend the quest points they earn. A player is on as many quests at a time as the Quest Hall's limit allows (1 by default); each quest is its own module that moves the player through numbered steps and ends in success or failure, with rewards of experience, gold, gems and quest points.

## What it does
- **Quest base:** other modules call a small set of `questhall_` functions (`lib/questhall.php`) to check whether a player may start a quest, start it, move it on (with an optional text for the quest log, since 1.2.0), finish or fail it, and give its rewards. The base keeps each player's quests in progress up to the limit, counts completed quests, keeps a log and adds a news line when a quest is completed.
- **Quest points from other modules (since 1.1.0):** a module can take quest points from a player with `questhall_spend()`, which works only when enough are available, or give points with `questhall_add()`. Each change is written to the debuglog with the calling module's name, is not written to the quest log, and is announced to other modules by the `questhall-points` hook.
- **The Quest Hall:** a village link under the fight links opens the hall. A player who has never earned a quest point, is on no quest and has no quest on the board is turned away. Everyone else, including a player on their first quest, sees the points earned, spent and available, the quests in progress with the text of each current step, the quest board and the rewards on sale.
- **Quest board (since 1.2.0):** under "Quests on offer", the quests that quest modules offer through the `questhall-offers` hook, each with an Accept button (a POST with the game's one-use token). Accepting fires `questhall-accept`; the quest module starts the quest and shows its opening scene. The board is shown while the player is below the limit of quests; at the limit the hall says so.
- **Step actions (since 1.2.0):** each quest in progress shows the buttons its module offers for its current step (`questhall-actions`); pressing one fires `questhall-act` and the module runs the step. A quest can be played from the hall alone; a quest may still keep other ways in, such as a village event.
- **Abandon quest (since 1.2.0):** each quest in progress has an "Abandon quest" button in the hall. It asks first ("Abandon <title>? Your progress on it will be lost." with "Abandon" and "Keep it"); both steps are POSTs with the game's one-use tokens, bound to the player and the quest. The quest ends with no rewards, the slot is free, it may be started again at once and the quest log says "Abandoned". Before it ends, the hook `questhall-abandon` lets the quest module clear its own data. The setting `allowabandon` (on by default) turns the button off.
- **Quests card (since 1.2.0):** a card "Quests" in the character panel, after the Buffs card, lists each quest in progress with its title and the text of its step; a player on no quest gets no card.
- **Repeatable quests (since 1.2.0):** a quest module may have the settings `repeatable` (off by default: a finished quest is never offered again) and `repeat_days` (real days after completing before it is offered again, 0 for no wait). The hall stores when each quest was last completed. A superuser may skip the level, dragon kill and required-quest limits of a quest, never the finished or waiting rule or the limit of quests.
- **F.A.Q. page (since 1.2.0):** the hall has its own page in the game's F.A.Q., `petition.php?op=faqmodules&module=questhall` ("Quest Hall: Frequently Asked Questions"), with a table of contents, linked from the F.A.Q.'s contents page and open to visitors too. Seven questions: the hall, how quests work, what quest points are, what they buy (read from the settings), doing a quest again, giving up a quest (only while `allowabandon` is on) and the dragon. They are not on the shared page of module questions.
- **Rewards on sale (built in):** each has a price in quest points, and a price of 0 turns it off.
  - 1 point: gold, 100 per level of the player;
  - 2 points: one gem;
  - 3 points: 5 percent of the experience the player still needs for the next level (never enough to level up);
  - 5 points: one extra forest fight, once a game day.
- **Rewards from other modules:** a module can put its own reward on sale through the `questhall-rewards` hook and deliver it through the `questhall-deliver` hook. The hall takes the points only if the module confirms the delivery.
- **Every purchase** is a POST with the game's one-use action token. The server checks the price, the points and the state again, and writes a debuglog line.
- **No quest points page (since 1.2.0):** what quest points are and what they buy is answered on the F.A.Q. page above; the hall itself lists what is on sale.
- **Bio:** "Quests completed: N" for every player, and "On a quest: title" (the titles of all quests in progress) while one is in progress.
- **Quest log (tabs per quest since 1.2.0):** one tab for each quest the player has lines for, quests in progress first, then the others by their newest line (at most 30 tabs).
  - A quest's tab shows its lines oldest first, with dates: started, step reached (or the text the quest gave the step, such as "Found the bean"), completed, failed and abandoned. It ends with a line for where the quest stands now ("In progress: <step text>", "Completed", "Abandoned" or "Failed").
  - A tab "All" shows the last 20 events of every quest, newest first.
  - The page opens on the first quest in progress, or else the newest quest, and the log keeps at most 50 events for each player. Changes of quest points are recorded in the debuglog only and are not shown here.
- **Dragon kills:** quest progress, points and the completed count are kept; the extra fight can be bought again at each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldper | Gold the gold reward gives per level of the player | 100 |
| cost_gold | Points the gold reward costs (0 is off) | 1 |
| cost_gem | Points the gem reward costs (0 is off) | 2 |
| cost_exp | Points the experience reward costs (0 is off) | 3 |
| exppct | Percent of the experience still needed that the experience reward gives | 5 |
| cost_fight | Points the extra forest fight costs (0 is off) | 5 |
| maxquests | Most quests a player may be on at once (1 to 10) | 1 |
| allowabandon | Players may abandon a quest from the hall | on |
| shownews | Add a news line when a player completes a quest | on |

## Player preferences
| Preference | Description |
|---|---|
| quests | The quests in progress, module name and title of each (view only; since 1.2.0) |
| quest | Module name of the quest in progress, from before 1.2.0 (view only; read as one more quest until it is moved to `quests`) |
| title | Title of that quest, from before 1.2.0 (view only) |
| completed | Quests completed |
| finished | When each quest was last completed, module name and unix time (view only; since 1.2.0) |
| earned | Quest points earned in all |
| spent | Quest points spent in all |
| fightday | Whether the extra fight was bought today (view only) |

A quest module keeps its own step in its own `queststep` preference.

## Hooks
Used: `village`, `newday`, `biostat`, `bioinfo`, `scene`, `charstats` (since 1.2.0), `faq-entries` (since 1.2.0), `delete_character`, `game-reset`.

Fired for other modules: `questhall-reward` (change the amounts of a quest's reward), `questhall-rewards` (add a reward to the hall), `questhall-deliver` (deliver a reward that was bought), `questhall-steptext` (give the text of a step), `questhall-points` (a module took or gave quest points, since 1.1.0), and, since 1.2.0, `questhall-offers` (put a quest on the board), `questhall-accept` (the player accepted a board entry), `questhall-actions` (give the buttons of a quest's current step), `questhall-act` (the player pressed a step button) and `questhall-abandon` (the player abandons a quest; only that quest's module is asked).

## Database & files
- Table `questhall_log` (id, acctid, quest, title, step, event, happened); `event` is new in 1.2.0. Uninstalling drops only this table.
- `modules/questhall.php`, `modules/lib/questhall.php` and the banner `assets/questhall/scene.webp`.

## Replaces
- [Quest Basic Installation](questbasics.md) (`questbasics`), the base of the XChrisX quest pack. The quests that need it (`questbook`, `quest_littlegirl`, `quest_gemtears`, `quest_lostson` and `qpconversion`) stay Not Started; converting one would switch it to Quest Hall. The beginner quest `quest_beanquest` is replaced by [The Lost Bean](lostbean.md) (`lostbean`), a clean-room rewrite that runs on Quest Hall.

## Credits
Quest Hall is a clean-room rewrite. Its ideas come from the quest pack by XChrisX (Christian Rutsch), 2004: the questbasics quest system with its quest points and Mysterious Hut, the quest log, and the plan to trade quest points for rewards. No code or text from it is used. The quest functions were also shaped by what the quests written for that system need, among them Christopher Phillips's Gemtears and Lost Son quests. The original module is described on its own page, [Quest Basic Installation](questbasics.md).
