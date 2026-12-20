# Quest Hall

`questhall.php` · **Category:** Village · **Version:** 1.1.0 · **Author:** Eric Baugh

**Status:** ✨ New for Resurrection Enhanced

Replaces `questbasics` (the XChrisX quest pack). Quest Hall is a clean-room rewrite: I wrote it from a description of what the old module does, and no code and no text is taken from it.

Download: <https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/questhall/questhall.zip>

## What it does
Quest Hall is a shared base that quest modules build on, plus a place where players spend the quest points they earn.

- A player is on at most one quest at a time.
- Each quest is its own module. It moves the player through numbered steps and ends in success or failure.
- Finishing a quest gives the rewards the quest sets: experience, gold, gems and quest points.
- Quest points can only be earned by playing. They are spent at the Quest Hall.
- No quests are included. Quest modules use the functions below.

### What players see
- **The Quest Hall:** a link "The Quest Hall" in the village, under the fight links. A player who has never earned a quest point is turned away with a friendly message. Everyone else sees the points earned in all, spent and available, the quest in progress with the text of its current step, and the rewards on sale.
- **Built-in rewards:** each has a price in quest points, and a price of 0 turns the reward off.

  | Reward | Default price |
  |---|---|
  | Gold, `goldper` (100) for each level of the player | 1 point |
  | One gem | 2 points |
  | Experience, 5 percent of what the player still needs for the next level (never enough to level up) | 3 points |
  | One extra forest fight, at most once a game day | 5 points |

- **Rewards from other modules:** the hall lists them with the built-in ones (see "Hooks" below).
- **Every purchase** is a POST with the game's one-use action token, checks the price and the player's points again on the server, and writes a debuglog line. A link, a stale form or a repeated form buys nothing.
- **"What are quest points?"** explains the points and lists what is on sale, or says that nothing is on sale yet.
- **Bio:** "Quests completed: N" for every player, and "On a quest: title" while a quest is in progress.
- **Quest log:** the player's last 20 quest events (started, step reached, completed, failed, and quest points spent or received), with dates. At most 50 events are kept for each player.
- **Dragon kills:** quest progress, points and the completed count are kept. The extra fight can be bought again at each new day.

## Installing on Resurrection
1. Unzip `questhall.zip` into the game's folder (the folder that holds `modules/` and `assets/`). It puts
   `questhall.php` in `modules/`, `lib/questhall.php` in `modules/lib/`, its banner and `LICENSE` in
   `assets/questhall/` and this README in `docs/questhall/`.
2. Leave the files exactly as they are. On Dragonsys/lotgd-resurrection-enhanced, `questhall` is on the game's compatible module list once it has been tested, and the Modules page installs it only while each of its PHP files is the tested one (line ends aside): an edited file is listed under Not installed with the reason, and is never loaded. On Resurrection itself, which installs only its bundled modules, add `'questhall'` to `resurrection_bundled_modules()` and `'questhall' => '1.1.0'` to `resurrection_bundled_module_versions()` in `lib/installer/bundled_modules.php` instead. That skips the check, and a Resurrection update replaces that file, so add them again after each update.
3. In the game, open the Modules page and its Not installed list, install the module, then activate it. Install the quest modules after it.

The banner picture is shown by the game's `scene` hook (Resurrection Enhanced 1.8.0 or later); older versions ignore it and show their usual scene.

## Settings
| Setting | Description | Type | Default |
|---|---|---|---|
| goldper | Gold the gold reward gives for each level of the player | int | 100 |
| cost_gold | Points the gold reward costs (0 turns it off) | int | 1 |
| cost_gem | Points the gem reward costs (0 turns it off) | int | 2 |
| cost_exp | Points the experience reward costs (0 turns it off) | int | 3 |
| exppct | Percent of the experience still needed for the next level that the experience reward gives | 1 to 50 | 5 |
| cost_fight | Points the extra forest fight costs (0 turns it off; once a game day) | int | 5 |
| shownews | Add a news line when a player completes a quest | bool | on |

## Preferences
Kept by the module (administrators can see them on the Accounts page; the counts can be edited).

| Preference | Description |
|---|---|
| quest | Module name of the quest in progress (view only) |
| title | Title of the quest in progress (view only) |
| completed | Quests completed |
| earned | Quest points earned in all |
| spent | Quest points spent in all |
| fightday | Whether the extra forest fight was bought today; reset at the new day (view only) |

Each quest module keeps its own step in a preference named `queststep`.

## Table
`questhall_log` (id, acctid, quest, title, step, happened): the quest log. Uninstalling the module drops only this table. A character's rows go when the character is deleted, and all of them at a game reset. A row whose quest is `*points` is a change of quest points made by `questhall_add()` or `questhall_spend()`: `step` is the change (negative when points were spent) and `title` is the reason.

## The API for quest authors
A quest module is an ordinary module. It loads the functions and calls them. Declare the module as a requirement in its `getmoduleinfo()`, and give it the optional settings below and a `queststep` preference.

```php
require_once("modules/lib/questhall.php");
```

| Function | What it does |
|---|---|
| `questhall_can_start($quest)` | True when the player may start the quest: on no other quest, has not finished this one (a failed quest may be tried again), and meets the quest's own optional settings `req_min_lev`, `req_max_lev`, `req_min_dk`, `req_max_dk` (0 or missing is no limit) and `req_quest` (the name of a quest that must be finished first). A superuser may always start a quest whose `req_superuser` setting is on, for testing; being on another quest stops even a superuser. |
| `questhall_start($quest, $title)` | Puts the quest in progress at step 1, stores its title and logs it. Returns false and changes nothing when `questhall_can_start()` is false. |
| `questhall_step($quest)` | The player's step: 0 not started, 1 and up in progress, -1 finished, -2 failed. |
| `questhall_advance($quest, $step = null)` | Moves to the next step, or to the given step (1 to 999), and logs it. Returns the new step, or false when the player is not on this quest. Give the step number to make a page that is loaded twice harmless. |
| `questhall_complete($quest, $reward = true)` | Marks the quest finished, adds 1 to the quests completed, clears the quest in progress, gives the rewards if asked, logs it and adds the news line "X has completed the quest title!" when `shownews` is on. Returns false when the player is not on this quest, so a reloaded page never pays twice. |
| `questhall_fail($quest)` | Marks the quest failed, clears the quest in progress and logs it. Returns false when the player is not on it. |
| `questhall_reward($quest)` | Gives the quest's reward settings: `reward_exp` plus `reward_explevel` times the level, `reward_gold` plus `reward_goldlevel` times the level, `reward_gems` and `reward_quest` (quest points). All are optional; a missing one is 0. It prints one line for each reward above 0, writes one debuglog line and returns the amounts given as `array('exp'=>, 'gold'=>, 'gems'=>, 'points'=>)`. `questhall_complete()` calls it; call it yourself only with `$reward = false`. |
| `questhall_in_progress()` | The module name of the quest in progress, or "". A quest whose module is switched off does not count, so a removed quest never keeps a player from starting another. |
| `questhall_points()` | The quest points available: earned minus spent, never below 0. |
| `questhall_spend($amount, $reason, $acctid = null)` | Takes quest points, only when enough are available. See "Spending and giving quest points" below. |
| `questhall_add($amount, $reason, $acctid = null)` | Gives quest points that count as earned. See the same section. |

There is no way to run code from a setting. Every function begins with `questhall_`, and the file defines the constants `QUESTHALL_MAX_AMOUNT`, `QUESTHALL_MAX_POINTS` and `QUESTHALL_POINTS_EVENT`.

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
- Each change writes a debuglog line that names the calling module (the module that is running when you call) and the reason, adds a line to the player's quest log ("Spent 3 quest points: reason" or "Received 3 quest points: reason"; these lines count toward the 50 kept) and fires the hook `questhall-points`.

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

### An example quest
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
		"requires"=>array("questhall"=>"1.0.0|Eric Baugh, https://github.com/Dragonsys/lotgd-modules/tree/master/enhanced/questhall"),
		"settings"=>array(
			"Requirements,title",
			"req_min_lev"=>"Minimum level,int|1",
			"req_max_lev"=>"Maximum level (0 for none),int|0",
			"req_quest"=>"Quest that must be finished first (module name),text|",
			"req_superuser"=>"Superusers may always start it,bool|1",
			"Rewards,title",
			"reward_exp"=>"Experience,int|200",
			"reward_explevel"=>"More experience for each level,int|20",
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
	module_addhook("village");
	module_addhook("questhall-steptext");
	return true;
}

function quest_lamp_uninstall(){
	return true;
}

function quest_lamp_dohook($hookname, $args){
	if ($hookname === "village" && questhall_step("quest_lamp") === 0 && questhall_can_start("quest_lamp")) {
		addnav("Quests");
		addnav("Talk to the old lamplighter", "runmodule.php?module=quest_lamp&op=start");
	} elseif ($hookname === "village" && questhall_step("quest_lamp") === 1) {
		addnav("Quests");
		addnav("Return the lamp", "runmodule.php?module=quest_lamp&op=finish");
	} elseif ($hookname === "questhall-steptext" && $args['quest'] === "quest_lamp") {
		$args['text'] = translate_inline("Find the lamp in the forest and bring it back to the lamplighter.");
	}
	return $args;
}

function quest_lamp_run(){
	$op = httpget('op');
	page_header("The Lost Lamp");
	if ($op === "start" && questhall_start("quest_lamp", "The Lost Lamp")) {
		output("`7The old lamplighter asks you to find his lamp.`n");
	} elseif ($op === "finish" && questhall_complete("quest_lamp")) {
		output("`7He lights the lamp and thanks you.`n");
	} else {
		output("`7Nothing happens.`n");
	}
	require_once("lib/villagenav.php");
	villagenav();
	page_footer();
}
```
A quest that fails calls `questhall_fail("quest_lamp")`. A quest that is offered by an event (`module_addeventhook`) calls the same functions from its `_runevent()`.

## Changes in 1.1.0
- New functions `questhall_spend()` and `questhall_add()`: a module can take quest points from a player, only when enough are available, or give points that count as earned.
- Both write a debuglog line that names the calling module, add a line to the quest log and fire the new hook `questhall-points`.
- `questhall_log_event()` takes an optional fourth argument, the account to log for. The quest log page shows the new lines, for example "Spent 3 quest points: Bought a lucky charm".
- Nothing to do when upgrading from 1.0.0: no hook is added and the table is the same. Copy the two PHP files; Reinstall is not needed.

## Limits on Resurrection
- A player on a quest keeps it through dragon kills. The module does nothing at a dragon kill, because the game keeps module preferences.

## Credits
Quest Hall is a clean-room rewrite. Its ideas come from the quest pack by XChrisX (Christian Rutsch), 2004: the questbasics quest system with its quest points and Mysterious Hut, the quest log, and the plan to trade quest points for rewards. No code or text from it is used. The quest functions were also shaped by what the quests written for that system need, among them Christopher Phillips's Gemtears and Lost Son quests.

## License
My own work, released under the Creative Commons Attribution-NonCommercial-ShareAlike 4.0 International license ([legal code](https://creativecommons.org/licenses/by-nc-sa/4.0/legalcode)), as stated in [LICENSE](../../LICENSE). If you share or change it, keep its credits, do not use it for commercial gain, and share your version under the same license. The banner picture (`assets/questhall/scene.webp`) was generated by Dragonsys and is licensed CC BY-SA 4.0; see `assets/questhall/LICENSE`.
