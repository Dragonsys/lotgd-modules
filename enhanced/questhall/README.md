# Quest Hall

`questhall.php` · **Category:** Village · **Version:** 1.2.1 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Needs Resurrection Enhanced 1.8.0 or later.

Replaces `questbasics` (the XChrisX quest pack). Quest Hall is a clean-room rewrite: I wrote it from a description of what the old module does, and no code and no text is taken from it.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/questhall/questhall.zip>

## What it does
Quest Hall is a shared base that quest modules build on, plus a place where players spend the quest points they earn.

- A player is on as many quests at a time as the Quest Hall's `maxquests` setting allows: 1 by default, up to 10.
- Each quest is its own module. It moves the player through numbered steps and ends in success or failure.
- Quests are taken and played from the hall: a quest board lists the quests on offer, and the quest in progress puts the actions of its current step in the hall as buttons. A quest may also keep its own ways in, such as a village event.
- Finishing a quest gives the rewards the quest sets: experience, gold, gems and quest points.
- Quest points can only be earned by playing. They are spent at the Quest Hall.
- No quests are included. Quest modules use the functions below.

### What players see
- **The Quest Hall:** a link "The Quest Hall" in the village, under the fight links. A player who has never earned a quest point, is not on a quest and has no quest on the board is turned away with a friendly message. Everyone else, including a player on their first quest, sees the points earned in all, spent and available, the quests in progress with the text of each current step, the quest board and the rewards on sale.
- **Quest board:** under "Quests on offer", the hall lists each quest that a quest module offers (see the hook `questhall-offers`) with its title, one line of text and an Accept button. The board is shown while the player is on fewer quests than the limit; at the limit the hall says so and shows no offers. Accept is a POST with the game's one-use action token. The quest module starts the quest and shows its opening scene on the page, with the way back to the hall and the village.
- **Step actions:** under "Your quest" ("Your quests" with more than one), each quest in progress shows the buttons its module offers for its current step (the hook `questhall-actions`), for example "Look for the pedlar". A button is a POST with a one-use token, and the quest module runs the step and shows its text.
- **Abandon quest:** each quest in progress has an "Abandon quest" button under it (a POST with a one-use token, bound to the player and the quest). It opens a page that asks "Abandon <title>? Your progress on it will be lost." with two buttons: "Abandon" (a second POST with its own one-use token) and "Keep it" (back to the hall). Abandoning gives no rewards, frees the slot and lets the quest be started again at once, and the quest log says "Abandoned". A link, a stale or repeated form, or a quest the player is not on changes nothing. An administrator can turn the button off with the setting `allowabandon`.
- **Quests card:** the character panel gets a card "Quests" after the Buffs card (and the Companions card, if there is one) that lists each quest in progress with its title and the text of its current step, cut to 60 characters. A player on no quest gets no card.
- **Built-in rewards:** each has a price in quest points, and a price of 0 turns the reward off.

  | Reward | Default price |
  |---|---|
  | Gold, `goldper` (100) per level of the player | 1 point |
  | One gem | 2 points |
  | Experience, 5 percent of what the player still needs for the next level (never enough to level up) | 3 points |
  | One extra forest fight, at most once a game day | 5 points |

- **Rewards from other modules:** the hall lists them with the built-in ones (see "Hooks" below).
- **Every purchase** is a POST with the game's one-use action token, checks the price and the player's points again on the server, and writes a debuglog line. A link, a stale form or a repeated form buys nothing.
- **No points page:** what the quest points are and what is on sale is explained on the hall's own F.A.Q. page (see "F.A.Q." below). The hall lists the rewards that are on sale with their prices, or says that nothing is on sale yet.
- **Bio:** "Quests completed: N" for every player, and "On a quest: title" (the titles, separated by commas) while a quest is in progress.
- **Quest log:** one tab per quest the player has lines for, so a quest's story reads on its own, oldest line first (started, a step reached or the text the quest gave it, completed, failed, abandoned). Each line has a date, and a line under the story says where the quest stands now ("In progress: <step text>", "Completed", "Abandoned" or "Failed"). The quests in progress come first, then the others by their newest line, with at most 30 tabs and 100 lines of a quest. A tab "All" shows the player's last 20 events of every quest, newest first.
  - A tab is a plain link (`op=log&quest=<module>`). With no quest or a wrong one, the page opens on the first quest in progress, else the newest.
  - Only the player's own lines are ever read, and at most 50 events are kept per player.
  - A quest can name a step's line, for example "Found the bean", instead of "Reached step 3" (the third argument of `questhall_advance()`).
- **F.A.Q.:** the hall has its own page of questions in the game's F.A.Q., `petition.php?op=faqmodules&module=questhall`, titled "Quest Hall: Frequently Asked Questions", with a table of contents ("Questions on this page") and a link to it on the F.A.Q.'s contents page. Visitors and players can open it. The questions are not on the game's shared page of module questions, and the page is hidden while the game setting for module questions is off. It has seven questions:
  - what the hall is;
  - how quests work;
  - what quest points are (earned only by finishing quests, never bought, kept through every dragon, spent in the hall);
  - what can be bought with them (the built-in prices and amounts are read from the settings, so the text always matches);
  - whether a quest can be done again;
  - whether a quest can be given up (left out when `allowabandon` is off);
  - whether the dragon resets quests.
- **Dragon kills:** quest progress, points and the completed count are kept. The extra fight can be bought again at each new day.

## Installing on Resurrection
1. Unzip `questhall.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `questhall.php` in `modules/`, `lib/questhall.php` in `modules/lib/`, its banner and `LICENSE` in
   `assets/questhall/` and this README in `docs/questhall/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `questhall` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'questhall'` to `resurrection_bundled_modules()` and `'questhall' => '1.2.1'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Install the quest modules after it.

The banner picture is shown by the game's `scene` hook.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| goldper | Gold the gold reward gives per level of the player | int | 100 |
| cost_gold | Points the gold reward costs (0 turns it off) | int | 1 |
| cost_gem | Points the gem reward costs (0 turns it off) | int | 2 |
| cost_exp | Points the experience reward costs (0 turns it off) | int | 3 |
| exppct | Percent of the experience still needed for the next level that the experience reward gives | 1 to 50 | 5 |
| cost_fight | Points the extra forest fight costs (0 turns it off; once a game day) | int | 5 |
| maxquests | Most quests a player may be on at once | 1 to 10 | 1 |
| allowabandon | Players may abandon a quest from the hall (off: no "Abandon quest" button, and the abandon pages do nothing) | bool | on |
| shownews | Add a news line when a player completes a quest | bool | on |

## Preferences
Kept by the module (administrators can see them on the Accounts page; the counts can be edited).

| Preference | Description |
|---|---|
| quests | The quests in progress: module name and title of each, as JSON (view only) |
| quest | Module name of the quest in progress, from before 1.2.0 (view only). It is read as one more quest until the player's quests next change, then cleared. |
| title | Title of that quest, from before 1.2.0 (view only) |
| completed | Quests completed |
| finished | When each quest was last completed: module name and unix time, as JSON (view only; since 1.2.0). A finish from before 1.2.0 has no time and counts as long ago. |
| earned | Quest points earned in all |
| spent | Quest points spent in all |
| fightday | Whether the extra forest fight was bought today; reset at the new day (view only) |

Each quest module keeps its own step in a preference named `queststep`.

## Table
`questhall_log` (id, acctid, quest, title, step, event, happened): the quest log. `event` (new in 1.2.0) is the text a quest gave a step, empty for the default text. Uninstalling the module drops only this table. A character's rows go when the character is deleted, and all of them at a game reset. Versions before 1.2.0 wrote rows with the quest `*points` for each change of quest points; 1.2.0 writes none, deletes the old ones when the module is installed or upgraded, and the quest log page ignores any that remain.

## The API for quest authors
A quest module is an ordinary module. It loads the functions and calls them. Declare the module as a requirement in its `getmoduleinfo()`, and give it the optional settings below and a `queststep` preference.

Optional settings a quest module may have (the hall reads them from the quest's own settings; a missing one uses its default):

| Setting | Meaning | Default |
|---|---|---|
| `req_min_lev`, `req_max_lev` | Lowest and highest level that may start the quest (0 for no limit) | no limit |
| `req_min_dk`, `req_max_dk` | Fewest and most dragon kills that may start the quest (0 for no limit) | no limit |
| `req_quest` | Module name of a quest that must be finished first | none |
| `req_superuser` | A superuser may skip the level, dragon kill and `req_quest` limits, to test the quest | off |
| `repeatable` (1.2.0) | A finished quest is offered again. Off means never again once completed | off |
| `repeat_days` (1.2.0) | Real days after completing before a repeatable quest is offered again (0 is no wait; used only when `repeatable` is on) | 0 |

```php
require_once("modules/lib/questhall.php");
```

| Function | What it does |
|---|---|
| `questhall_can_start($quest)` | True when the player may start the quest: not on it already, on fewer quests than the hall's `maxquests` allows, and the quest is open: a finished quest is closed for good unless its own setting `repeatable` is on, and then it opens again once `repeat_days` real days have passed since the player finished it (0 or missing is no wait). A failed quest may be tried again at once. The player must also meet the quest's own optional settings `req_min_lev`, `req_max_lev`, `req_min_dk`, `req_max_dk` (0 or missing is no limit) and `req_quest` (the name of a quest that must be finished first). A superuser may skip those level, dragon kill and `req_quest` limits for a quest whose `req_superuser` setting is on, for testing; the limit of quests and the finished or waiting rule stop even a superuser. |
| `questhall_start($quest, $title)` | Puts the quest in progress at step 1, adds it to the player's quests with its title and logs it. Returns false and changes nothing when `questhall_can_start()` is false. |
| `questhall_step($quest)` | The player's step: 0 not started, 1 and up in progress, -1 finished, -2 failed. |
| `questhall_advance($quest, $step = null, $event = '')` | Moves to the next step, or to the given step (1 to 999), and logs it. Returns the new step, or false when the player is not on this quest. Give the step number to make a page that is loaded twice harmless. `$event` (1.2.0) is the text of the log line instead of "Reached step N", for example "Found the bean": control characters become spaces, it is cut to 100 characters, and an empty or non-text value means the default. |
| `questhall_complete($quest, $reward = true)` | Marks the quest finished and stores the time (see `repeatable` below), adds 1 to the quests completed, takes the quest out of the player's quests, gives the rewards if asked, logs it and adds the news line "X has completed the quest title!" when `shownews` is on. Returns false when the player is not on this quest, so a reloaded page never pays twice. |
| `questhall_fail($quest, $event = '')` | Marks the quest failed, takes it out of the player's quests and logs it. Returns false when the player is not on it. `$event` (1.2.0) is the text of the log line instead of "Failed", cleaned like the one of `questhall_advance()`; calls without it work as before. |
| `questhall_abandon($quest)` | Drops a quest the player is on (1.2.0): fires the hook `questhall-abandon` for that quest, then ends it as `questhall_fail()` does (no rewards, the slot is free, step -2, so it may be started again at once) with the log line "Abandoned". Returns false when the player is not on it. The hall's "Abandon quest" button uses it; it does not look at the `allowabandon` setting. |
| `questhall_reward($quest)` | Gives the quest's reward settings: `reward_exp` plus `reward_explevel` times the level, `reward_gold` plus `reward_goldlevel` times the level, `reward_gems` and `reward_quest` (quest points). All are optional; a missing one is 0. It prints one line per reward above 0, writes one debuglog line and returns the amounts given as `array('exp'=>, 'gold'=>, 'gems'=>, 'points'=>)`. `questhall_complete()` calls it; call it yourself only with `$reward = false`. |
| `questhall_quests()` | The quests the player is on, as `array(module => title)` in the order they were started (1.2.0). A quest whose module is switched off is left out and does not count against the limit, so a removed quest never keeps a player from starting another. |
| `questhall_on_quest($quest)` | True when the player is on this quest (1.2.0). |
| `questhall_in_progress()` | For quests written for 1.1.x: the module name of the first quest the player is on, or "". Use `questhall_on_quest()` or `questhall_quests()` in new code. |
| `questhall_title($acctid = false, $quest = '')` | The title of the quest `$quest`, or of the first quest when `$quest` is left out; "" when there is none. |
| `questhall_max_quests()` | The most quests a player may be on at once, from the hall's `maxquests` setting (1 to 10). |
| `questhall_points()` | The quest points available: earned minus spent, never below 0. |
| `questhall_spend($amount, $reason, $acctid = null)` | Takes quest points, only when enough are available. See "Spending and giving quest points" below. |
| `questhall_add($amount, $reason, $acctid = null)` | Gives quest points that count as earned. See the same section. |

There is no way to run code from a setting. Every function begins with `questhall_`, and the file defines the constants `QUESTHALL_MAX_AMOUNT`, `QUESTHALL_MAX_POINTS` and `QUESTHALL_POINTS_EVENT`. `questhall_log_event()` also takes the event text as its fifth argument (after the account), and `questhall_clean_text($text, $length)` cleans a line of text the way the log and the hall do.

### Spending and giving quest points
Two more functions let a module take points from a player, for example to sell something, or give points as a prize. They need Quest Hall 1.1.0 or later.

| Function | What it does |
|---|---|
| `questhall_spend($amount, $reason, $acctid = null)` | Takes `$amount` quest points, but only when the player has that many available (earned minus spent), so the points never go below 0. Returns `true` when they were taken and `false` when nothing was changed. |
| `questhall_add($amount, $reason, $acctid = null)` | Gives `$amount` quest points that count as earned. Returns `true` or `false`. |

- `$amount` must be an `int` from 1 to `QUESTHALL_MAX_POINTS` (1,000,000). A float, a string (even `"3"`), 0, a negative number, a bool or a larger number is refused with `false`.
- `$reason` is a short text, trimmed and cut to 100 characters, with control characters turned into spaces. A text that is empty afterwards, or that is not a string, is refused.
- `$acctid` is the account to change. Leave it out (or `null`) for the player of this request. Any other value must be an `int` of 1 or more, and an account that does not exist is refused.
- The points are read again from the database under a lock on the account, never taken from a copy kept earlier in the request, so two requests cannot spend the same points. Your module still has to make sure that a reloaded page does not call the function twice: check the game's one-use action token (a POST form made with `resurrection_content_form()` and checked with `resurrection_consume_action()`) before you call `questhall_spend()`.
- Each change writes a debuglog line that names the calling module (the module that is running when you call) and the reason, does not write to the quest log (the debuglog is the record of the change; versions 1.1.x wrote a quest log line too) and fires the hook `questhall-points`.

An example: a module that sells a charm for 4 quest points, behind its own token-checked POST.

```php
require_once("modules/lib/questhall.php");

function charmshop_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	$price = 4;
	page_header("The Charm Shop");
	if (httpget('op') === 'buy' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
		// A reloaded or forged form stops here, before any point is taken.
		resurrection_consume_action("charmshop-buy", (string)$session['user']['acctid']);
		if (questhall_spend($price, "Bought a lucky charm")) {
			// give the charm here
			output("`7The seller hands you a lucky charm.`n");
		} else {
			output("`7You do not have %s quest points.`n", $price);
		}
	} else {
		output("`7A lucky charm costs `^%s`7 quest points. You have `^%s`7.`n", $price, questhall_points());
		rawoutput(resurrection_content_form("runmodule.php?module=charmshop&op=buy", "charmshop-buy", (string)$session['user']['acctid'])
			. '<button>Buy</button></form>');
	}
	villagenav();
	page_footer();
}
```
Declare `"requires"=>array("questhall"=>"1.1.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall")` in the module's `getmoduleinfo()`.

### Hooks
Fired by the hall, for other modules to answer. Each hook answers only for its own module and returns `$args`.

| Hook | Arguments | What a module does |
|---|---|---|
| `questhall-reward` | `quest`, `exp`, `gold`, `gems`, `points` | Changes the amounts a finished quest gives. They are cleaned up afterwards (whole numbers, never below 0, within the limits of the columns). |
| `questhall-steptext` | `quest`, `step`, `text` | Sets `text` to the description of the player's current step when `quest` is its own quest. The hall shows it. Without it the hall says "Step N". |
| `questhall-rewards` | `rewards` (a list) | Adds entries `array('module'=>'mymodule', 'id'=>'mycharm', 'label'=>'...', 'cost'=>4)`: its own module name, an id of letters, digits and underscores (up to 30), a label and a price in points (1 or more). |
| `questhall-points` | `acctid`, `change`, `reason`, `available`, `module` | Fired after `questhall_add()` or `questhall_spend()` changed a player's points. `change` is positive for points given and negative for points taken, `available` is the player's points afterwards and `module` is the module that made the change. Nothing the hook returns is used. |
| `questhall-deliver` | `module`, `id`, `cost`, `label`, `delivered`, `message` | Called after the player presses Buy for an entry. The module whose name is in `module` gives the reward and sets `delivered` to `true` (and may set `message`). If nobody sets it, the whole purchase is undone: the points are not taken. |
| `questhall-offers` | `offers` (a list) | Puts a quest on the board (1.2.0). A quest module adds `array('module'=>'quest_lamp', 'id'=>'lamplighter', 'title'=>'The Lost Lamp', 'text'=>'One line that tells what it is about.')`: its own module name, an id of letters, digits and underscores (up to 30), a title (up to 80 characters) and one line of text (up to 200). It adds the entry only while `questhall_can_start()` is true for its quest, and the hall checks that again; the hall shows the board only while the player is on fewer quests than the limit. |
| `questhall-accept` | `module`, `id`, `accepted` | Fired when the player presses Accept on a board entry (1.2.0), after the hall checked that the entry is on offer now and consumed the one-use token. Only the module named in `module` is asked. It answers when `id` is its own entry: it calls `questhall_start()`, prints its opening scene and sets `accepted` to `true`. If nobody does, the hall says that nothing happens. |
| `questhall-actions` | `quest`, `step`, `actions` (a list) | Asked once for each quest the player is on, only of that quest's module (1.2.0). The quest adds `array('module'=>'quest_lamp', 'id'=>'search', 'label'=>'Look for the lamp')` for its current `step` (an id of letters, digits and underscores, up to 30; the label up to 80 characters). `module` must be the quest itself. The hall shows each action as a button under the quest. |
| `questhall-act` | `module`, `id`, `done` | Fired when the player presses a step action (1.2.0), after the hall checked that it is offered now and consumed the token. Only the module named in `module` is asked. It checks the player's step again, runs the step (text, `questhall_advance()` or `questhall_complete()`) and sets `done` to `true`. If it does not, the hall says that nothing happens. |
| `questhall-abandon` | `quest` | Fired by `questhall_abandon()` (1.2.0) before the quest is ended, when the player abandons a quest. Only that quest's module is asked. It clears whatever data the quest keeps of its own (a flag, an item, a place); nothing it returns is used, and it must not complete the quest. |

A module that answers `questhall-accept` or `questhall-act` must check its own rules again (the step, the place, whatever the quest needs): the hall only guarantees that the entry was offered a moment before and that the form was a fresh POST of this player. After the hook the hall shows the links back to the hall and to the village, so the module adds none of its own.

### An example quest
This quest is taken from the quest board and played with the hall's step buttons: it needs no link in the village.

```php
<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
require_once("modules/lib/questhall.php");

function quest_lamp_getmoduleinfo(){
	return array(
		"name"=>"Quest - The Lost Lamp",
		"version"=>"1.0.0",
		"author"=>"Your name",
		"category"=>"Quest",
		"requires"=>array("questhall"=>"1.2.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall"),
		"settings"=>array(
			"Requirements,title",
			"req_min_lev"=>"Minimum level,int|1",
			"req_max_lev"=>"Maximum level (0 for none),int|0",
			"req_quest"=>"Quest that must be finished first (module name),text|",
			"req_superuser"=>"Superusers may skip the level, dragon kill and quest limits,bool|1",
			"repeatable"=>"Can be done again after it is completed,bool|0",
			"repeat_days"=>"Days after completing before it is offered again,int,0,3650|7",
			"Rewards,title",
			"reward_exp"=>"Experience,int|200",
			"reward_explevel"=>"More experience per level,int|20",
			"reward_gold"=>"Gold,int|100",
			"reward_gems"=>"Gems,int|1",
			"reward_quest"=>"Quest points,int|2",
		),
		"prefs"=>array(
			"queststep"=>"Step of the quest (kept by the Quest Hall),viewonly|0",
		),
	);
}

function quest_lamp_install(){
	module_addhook("questhall-offers");
	module_addhook("questhall-accept");
	module_addhook("questhall-actions");
	module_addhook("questhall-act");
	module_addhook("questhall-steptext");
	return true;
}

function quest_lamp_uninstall(){
	return true;
}

function quest_lamp_dohook($hookname, $args){
	switch ($hookname) {
	case "questhall-offers":
		if (questhall_can_start("quest_lamp")) {
			$args['offers'][] = array('module'=>"quest_lamp", 'id'=>"lamplighter", 'title'=>translate_inline("The Lost Lamp"),
				'text'=>translate_inline("The old lamplighter has lost his lamp."));
		}
		break;
	case "questhall-accept":
		if ($args['module'] === "quest_lamp" && $args['id'] === "lamplighter" && questhall_start("quest_lamp", "The Lost Lamp")) {
			output("`7The old lamplighter asks you to find his lamp. He thinks he lost it in the forest.`n");
			$args['accepted'] = true;
		}
		break;
	case "questhall-actions":
		if ($args['quest'] === "quest_lamp") {
			if ((int)$args['step'] === 1) $args['actions'][] = array('module'=>"quest_lamp", 'id'=>"search", 'label'=>translate_inline("Search for the lamp"));
			if ((int)$args['step'] === 2) $args['actions'][] = array('module'=>"quest_lamp", 'id'=>"finish", 'label'=>translate_inline("Give the lamp back"));
		}
		break;
	case "questhall-act":
		if ($args['module'] !== "quest_lamp") break;
		// Check the step again: a page that is loaded twice must not pay twice.
		if ($args['id'] === "search" && questhall_step("quest_lamp") === 1 && questhall_advance("quest_lamp", 2, translate_inline("Found the lamp")) === 2) {
			output("`7After a long search you find the lamp under a bush.`n");
			$args['done'] = true;
		} elseif ($args['id'] === "finish" && questhall_step("quest_lamp") === 2 && questhall_complete("quest_lamp")) {
			output("`7He lights the lamp and thanks you.`n");
			$args['done'] = true;
		}
		break;
	case "questhall-steptext":
		if ($args['quest'] === "quest_lamp") {
			$args['text'] = (int)$args['step'] === 1 ? translate_inline("Search for the lamp. Use the button in the Quest Hall.")
				: translate_inline("Give the lamp back to the lamplighter. Use the button in the Quest Hall.");
		}
		break;
	}
	return $args;
}
```
A quest that fails calls `questhall_fail("quest_lamp")`. A player may drop the quest from the hall ("Abandon quest"); a quest that keeps data of its own answers the hook `questhall-abandon` to clear it. A quest may keep other ways in next to the board, such as an event (`module_addeventhook`) whose `_runevent()` calls the same functions. A quest from before 1.2.0 that adds links to the village still works.

## Changes in 1.2.1
- I cleaned up the wording of the setting description, the F.A.Q. answers, the shop labels and the code comments. Nothing else changed.

## Changes in 1.2.0
- Changes to quest points are no longer written to the quest log; the debuglog keeps them. The quest log page has no "Quest points" tab, and the old `*points` rows are deleted when the module is upgraded.
- A quest board: quest modules put their quests on it with the new hook `questhall-offers`, and the player accepts one with a button (a POST with the game's one-use token); the hook `questhall-accept` lets the quest start and show its opening scene. A player who has never earned a quest point and is on no quest is no longer turned away while the board has something to offer.
- Step actions: a quest in progress adds buttons for its current step to the hall with the hook `questhall-actions`, and runs them with `questhall-act`. A quest can now be played entirely from the hall, with no link in the village.
- Repeatable quests: a quest module may have the optional settings `repeatable` (yes or no, no by default: a finished quest is never offered again) and `repeat_days` (real days after completing before it is offered again, 0 for no wait; used only when `repeatable` is on). The hall stores when each quest was last completed in the new preference `finished`, and a player who finished a quest before this has no time and counts as having finished it long ago. Starting a repeatable quest again resets it to step 1, raises the completed count and pays the rewards each time.
- Fixed: a superuser was offered a quest again after finishing it. The superuser shortcut now skips only the level, dragon kill and `req_quest` limits, never the finished or waiting rule or the limit of quests.
- Named log events: `questhall_advance($quest, $step = null, $event = '')` takes the text the quest log shows for the step, for example "Found the bean", instead of "Reached step 3". `questhall_start()`, `questhall_complete()` and `questhall_fail()` keep their default log text ("Started", "Completed", "Failed"). The log table gets a column `event`.
- More than one quest at a time: the new setting `maxquests` (1 to 10, 1 by default) sets how many quests a player may be on, and the player's quests are kept in the preference `quests`. There are new functions `questhall_quests()`, `questhall_on_quest()` and `questhall_max_quests()`, and `questhall_in_progress()` still works for old callers and gives the first quest. A player who is on a quest from before 1.2.0 keeps it. The hall lists each quest in progress with its step text and its own buttons, and the bio lists the titles.
- The quest log has a tab per quest (plus "All"), with the quest's lines oldest first and a line for where it stands now, instead of one list of the last 20 events.
- A card "Quests" in the character panel, after the Buffs card, lists the quests in progress.
- F.A.Q. page: the hall answers the game's `faq-entries` hook with seven questions about the hall, quests, quest points, what they buy, repeating, giving up a quest and the dragon. It asks for a page of its own (`page` and `pagetitle`), so the questions have their own page with a table of contents and are not on the shared page. The answers read the hall's settings. The hook is registered when the module is installed or upgraded.
- The page "What are quest points?" (`op=info`) and its link in the hall are gone: the F.A.Q. page answers what quest points are and what they buy, and the hall still lists what is on sale. A page of its own for the module's questions needs Resurrection Enhanced 1.8.0 or later.
- Abandoning a quest: each quest in progress has an "Abandon quest" button in the hall, which asks first ("Abandon <title>? Your progress on it will be lost.", with "Abandon" and "Keep it"). Both steps are POSTs with the game's one-use tokens. The quest ends with no rewards, the slot is free, it may be started again at once, and the log says "Abandoned".
- Also new for abandoning: the setting `allowabandon` (on by default) turns the button off, the function `questhall_abandon()` does the work, and the hook `questhall-abandon`, fired for the quest's module only, lets the quest clear its own data. `questhall_fail()` takes an optional log text as its second argument.
- Fixed (1.1.1): a player who had never earned a quest point was turned away even while on a quest, so a player on their first quest could not see it or its step text in the hall. Now only a player who has never earned a point, is on no quest and has nothing on the board is turned away.
- A new banner (1.1.1).
- Upgrading from 1.1.x: copy the PHP files and the banner, then upgrade the module in the game (the game's upgrade runs the module's install again: it adds the `event` column and the character panel and F.A.Q. hooks). Reinstalling is not needed. Until the table has the column, a step's event text is not stored and the log shows the default text.

## Changes in 1.1.0
- New functions `questhall_spend()` and `questhall_add()`: a module can take quest points from a player, only when enough are available, or give points that count as earned.
- Both write a debuglog line that names the calling module, add a line to the quest log (removed again in 1.2.0) and fire the new hook `questhall-points`.
- `questhall_log_event()` takes an optional fourth argument, the account to log for.
- Nothing to do when upgrading from 1.0.0: no hook is added and the table is the same. Copy the two PHP files; Reinstall is not needed.

## Limits on Resurrection
- A player on a quest keeps it through dragon kills. The module does nothing at a dragon kill, because the game keeps module preferences.

## Credits
Quest Hall is a clean-room rewrite. Its ideas come from the quest pack by XChrisX (Christian Rutsch), 2004: the questbasics quest system with its quest points and Mysterious Hut, the quest log, and the plan to trade quest points for rewards. No code or text from it is used. The quest functions were also shaped by what the quests written for that system need, among them Christopher Phillips's Gemtears and Lost Son quests.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/questhall/scene.webp`) was generated by Dragonsys and is licensed CC BY-SA 4.0; see `assets/questhall/LICENSE`.
