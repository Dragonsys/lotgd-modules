# Quest Hall

`enhanced/questhall/questhall.php` · **Category:** Village · **Version:** 1.1.0 · **Author:** Eric Baugh
**Requires:** Legend of the Green Dragon Resurrection Enhanced (the banner picture needs 1.8.0 or later; older versions ignore it)

> **New for Resurrection Enhanced.** Quest Hall is a clean-room rewrite of the quest pack's `questbasics` module. I wrote it from a description of what that module does, without using its code or text. It lives in [enhanced/questhall/](../../enhanced/questhall/README.md), is tested and listed like a converted module, and installs only from the compatible module list.

## Summary
A shared base for quest modules, and a hall in the village where players spend the quest points they earn. A player is on at most one quest at a time; each quest is its own module that moves the player through numbered steps and ends in success or failure, with rewards of experience, gold, gems and quest points.

## What it does
- **Quest base:** other modules call a small set of `questhall_` functions (`lib/questhall.php`) to check whether a player may start a quest, start it, move it on, finish or fail it, and give its rewards. Since 1.1.0 they can also take quest points from a player with `questhall_spend()` (only when enough are available) or give points with `questhall_add()`; each change is written to the debuglog with the calling module's name, shown on the player's quest log and announced to other modules by the `questhall-points` hook. The base keeps one quest at a time per player, counts completed quests, keeps a log and adds a news line when a quest is completed.
- **The Quest Hall:** a village link under the fight links opens the hall. A player who has never earned a quest point is turned away. Everyone else sees the points earned, spent and available, the quest in progress with the text of its current step, and the rewards on sale.
- **Rewards on sale (built in):** each has a price in quest points, and a price of 0 turns it off.
  - 1 point: gold, 100 for each level of the player;
  - 2 points: one gem;
  - 3 points: 5 percent of the experience the player still needs for the next level (never enough to level up);
  - 5 points: one extra forest fight, once a game day.
- **Rewards from other modules:** a module can put its own reward on sale through the `questhall-rewards` hook and deliver it through the `questhall-deliver` hook. The hall takes the points only if the module confirms the delivery.
- **Every purchase** is a POST with the game's one-use action token. The server checks the price, the points and the state again, and writes a debuglog line.
- **Quest points page:** "What are quest points?" explains them and lists what is on sale.
- **Bio:** "Quests completed: N" for every player, and "On a quest: title" while one is in progress.
- **Quest log:** the player's last 20 quest events (started, step reached, completed, failed, and quest points spent or received), with dates. The log keeps at most 50 events for each player.
- **Dragon kills:** quest progress, points and the completed count are kept; the extra fight can be bought again at each new day.

## Settings
| Setting | Description | Default |
|---|---|---|
| goldper | Gold the gold reward gives for each level | 100 |
| cost_gold | Points the gold reward costs (0 is off) | 1 |
| cost_gem | Points the gem reward costs (0 is off) | 2 |
| cost_exp | Points the experience reward costs (0 is off) | 3 |
| exppct | Percent of the experience still needed that the experience reward gives | 5 |
| cost_fight | Points the extra forest fight costs (0 is off) | 5 |
| shownews | Add a news line when a player completes a quest | on |

## Player preferences
| Preference | Description |
|---|---|
| quest | Module name of the quest in progress (view only) |
| title | Title of the quest in progress (view only) |
| completed | Quests completed |
| earned | Quest points earned in all |
| spent | Quest points spent in all |
| fightday | Whether the extra fight was bought today (view only) |

A quest module keeps its own step in its own `queststep` preference.

## Hooks
Used: `village`, `newday`, `biostat`, `bioinfo`, `scene`, `delete_character`, `game-reset`.

Fired for other modules: `questhall-reward` (change the amounts of a quest's reward), `questhall-rewards` (add a reward to the hall), `questhall-deliver` (deliver a reward that was bought), `questhall-steptext` (give the text of a step) and `questhall-points` (a module took or gave quest points, since 1.1.0).

## Database & files
- Table `questhall_log` (id, acctid, quest, title, step, happened). Uninstalling drops only this table.
- `modules/questhall.php`, `modules/lib/questhall.php` and the banner `assets/questhall/scene.webp`.

## Replaces
- [Quest Basic Installation](questbasics.md) (`questbasics`), the base of the XChrisX quest pack. The quests that need it (`questbook`, `quest_littlegirl`, `quest_gemtears`, `quest_lostson` and `qpconversion`) stay Not Started; converting one would switch it to Quest Hall. The beginner quest `quest_beanquest` is replaced by [The Lost Bean](lostbean.md) (`lostbean`), a clean-room rewrite that runs on Quest Hall.

## Credits
Quest Hall is a clean-room rewrite. Its ideas come from the quest pack by XChrisX (Christian Rutsch), 2004: the questbasics quest system with its quest points and Mysterious Hut, the quest log, and the plan to trade quest points for rewards. No code or text from it is used. The quest functions were also shaped by what the quests written for that system need, among them Christopher Phillips's Gemtears and Lost Son quests. The original module is described on its own page, [Quest Basic Installation](questbasics.md).
