<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Quest Hall
Author: Eric Baugh
Version: 1.2.0
About: A shared base for quest modules, and a hall in the village where players pick up quests, follow their steps,
read their quest log and spend the quest points they earn.
Translation Ready
*/
function questhall_getmoduleinfo(){
	$info = array(
		"name"=>"Quest Hall",
		"version"=>"1.2.0",
		"author"=>"Eric Baugh",
		"category"=>"Village",
		"description"=>"A hall in the village where players pick up quests, take each step, read their quest log and spend the quest points they earn on rewards. Also the shared base that quest modules are built on.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/questhall/questhall.zip",
		"settings"=>array(
			"Quest Hall - Rewards,title",
			"goldper"=>"Gold the gold reward gives for each level of the player,int,1,100000|100",
			"cost_gold"=>"Quest points the gold reward costs (0 turns it off),int,0,1000|1",
			"cost_gem"=>"Quest points the gem reward costs (0 turns it off),int,0,1000|2",
			"cost_exp"=>"Quest points the experience reward costs (0 turns it off),int,0,1000|3",
			"exppct"=>"Percent of the experience still needed for the next level that the experience reward gives,range,1,50,1|5",
			"cost_fight"=>"Quest points the extra forest fight costs (0 turns it off; once a game day),int,0,1000|5",
			"Quest Hall - Quests,title",
			"maxquests"=>"Most quests a player may be on at once,range,1,10,1|1",
			"allowabandon"=>"Players may abandon a quest from the hall,bool|1",
			"Quest Hall - News,title",
			"shownews"=>"Add a news line when a player completes a quest,bool|1",
		),
		"prefs"=>array(
			"Quest Hall,title",
			"quests"=>"Quests in progress (module name and title; kept by the Quest Hall),viewonly|",
			"quest"=>"Module name of the quest in progress (before 1.2.0; moved to the quests the next time it changes),viewonly|",
			"title"=>"Title of the quest in progress (before 1.2.0),viewonly|",
			"completed"=>"Quests completed,int,0,1000000|0",
			"finished"=>"When each quest was last completed (module name and unix time; kept by the Quest Hall),viewonly|",
			"earned"=>"Quest points earned in all,int,0,1000000|0",
			"spent"=>"Quest points spent in all,int,0,1000000|0",
			"fightday"=>"Bought the extra forest fight today,viewonly|0",
		),
	);
	return $info;
}

function questhall_install(){
	module_addhook("village");
	module_addhook("newday");
	module_addhook("biostat");
	module_addhook("bioinfo");
	module_addhook("scene");
	module_addhook("charstats");
	module_addhook("delete_character");
	module_addhook("game-reset");
	module_addhook("faq-entries");
	$table = db_prefix("questhall_log");
	if (!db_table_exists($table)) {
		db_query("CREATE TABLE " . $table . " (
			id int(11) unsigned NOT NULL auto_increment,
			acctid int(11) unsigned NOT NULL default '0',
			quest varchar(41) NOT NULL default '',
			title varchar(100) NOT NULL default '',
			step int(11) NOT NULL default '0',
			`event` varchar(100) NOT NULL default '',
			happened datetime NOT NULL,
			PRIMARY KEY (id),
			INDEX (acctid)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
	}
	// A table from before 1.2.0 gets the column for the event text of a step. An upgrade runs this function again.
	$columns = db_query("SHOW COLUMNS FROM " . $table . " LIKE 'event'");
	if (is_array($columns) && count($columns) === 0) {
		db_query("ALTER TABLE " . $table . " ADD COLUMN `event` varchar(100) NOT NULL default '' AFTER step");
	}
	// Versions before 1.2.0 wrote a line for each change of quest points; 1.2.0 does not, so those lines go.
	db_query("DELETE FROM " . $table . " WHERE quest='*points'");
	return true;
}

function questhall_uninstall(){
	// Only the log table is the hall's own. Players' progress and points are preferences, which the game removes.
	db_query("DROP TABLE IF EXISTS " . db_prefix("questhall_log"));
	return true;
}

function questhall_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "scene":
		// A quest whose accept or step action runs on this page may show its own banner (it answers the hook too).
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'questhall' && empty($args['file'])) {
			$args['file'] = 'assets/questhall/scene.webp';
			$args['alt'] = translate_inline("The Quest Hall");
		}
		break;
	case "village":
		tlschema($args['schemas']['fightnav'] ?? 'village');
		addnav($args['fightnav'] ?? 'Fight');
		tlschema();
		addnav(" ?The Quest Hall", "runmodule.php?module=questhall");
		break;
	case "newday":
		// Ramius's early resurrection is not a new day.
		if (($args['resurrection'] ?? '') !== 'true') set_module_pref("fightday", 0, "questhall");
		break;
	case "biostat":
		$target = (int)($args['acctid'] ?? 0);
		if ($target < 1) break;
		require_once("modules/lib/questhall.php");
		output("`^Quests completed: `@%s`0`n", number_format(questhall_completed($target)));
		break;
	case "bioinfo":
		$target = (int)($args['acctid'] ?? 0);
		if ($target < 1) break;
		require_once("modules/lib/questhall.php");
		$quests = questhall_quests($target);
		if (count($quests) > 0) {
			output("`^On a quest: `@%s`0`n", implode("`0, `@", $quests));
		}
		break;
	case "charstats":
		// A card for the quests in progress. The panel draws the rows a module adds after the Buffs card, and the same
		// label for the section and the row makes the game draw a card, as it draws Buffs.
		if (empty($session['user']['loggedin'])) break;
		require_once("modules/lib/questhall.php");
		$card = questhall_stat_card();
		if ($card !== '') setcharstat("Quests", "Quests", $card);
		break;
	case "delete_character":
		db_query("DELETE FROM " . db_prefix("questhall_log") . " WHERE acctid=?", true, array((int)($args['acctid'] ?? 0)));
		break;
	case "game-reset":
		db_query("DELETE FROM " . db_prefix("questhall_log"));
		break;
	case "faq-entries":
		// Asked for visitors too: nothing per player is read here, only the hall's settings.
		$args['entries'] = questhall_faq_entries();
		break;
	}
	return $args;
}

/**
 * The questions the hall adds to the F.A.Q. (hook faq-entries): plain data, texts in English (the
 * game translates them in the schema of this module), and the settings of the hall read now, so the answers match the
 * game. Nothing about a player is read: the hook is asked for visitors too.
 */
function questhall_faq_entries(): array {
	require_once("modules/lib/questhall.php");
	$max = questhall_max_quests();
	$entries = array();
	$entries[] = array('title' => "What is the Quest Hall?", 'section' => 'Places', 'order' => 0,
		'text' => "The Quest Hall is a hall in the village; its link is in the village menu. It shows the quests on offer, the quests you are on with the next thing to do in each, your quest log, and what your quest points can buy.");
	$entries[] = array('title' => "How do quests work?", 'section' => 'Game play', 'order' => 0,
		'text' => "Accept a quest in the Quest Hall, or someone may stop you in the village and ask for your help. Each step of a quest gives you an action, shown as a button in the hall under your quest; some steps happen in the forest instead. The Quests card in your character panel shows where you are in each quest. "
			. ($max === 1 ? "You can be on one quest at a time." : "You can be on up to " . $max . " quests at once."));
	$buys = array();
	if (($cost = questhall_cost("cost_gold")) > 0) $buys[] = "gold, " . number_format((int)get_module_setting("goldper", "questhall")) . " for each of your levels (" . $cost . " " . ($cost === 1 ? "point" : "points") . ")";
	if (($cost = questhall_cost("cost_gem")) > 0) $buys[] = "a gem (" . $cost . " " . ($cost === 1 ? "point" : "points") . ")";
	if (($cost = questhall_cost("cost_exp")) > 0) {
		$percent = max(1, min(50, (int)get_module_setting("exppct", "questhall")));
		$buys[] = "experience, " . $percent . " percent of what you still need for the next level, never enough to level up (" . $cost . " " . ($cost === 1 ? "point" : "points") . ")";
	}
	if (($cost = questhall_cost("cost_fight")) > 0) $buys[] = "one extra forest fight, once a day (" . $cost . " " . ($cost === 1 ? "point" : "points") . ")";
	$text = "Quest points are earned only by finishing quests. They cannot be bought. You keep them through every dragon you slay, and spend them in the Quest Hall. ";
	if (count($buys) > 0) $text .= "Right now they buy: " . implode("; ", $buys) . ". ";
	else $text .= "Nothing is on sale for them at the moment. ";
	$text .= "Other modules may also put rewards on sale in the hall.";
	$entries[] = array('title' => "What are quest points, and what can I buy with them?", 'section' => 'Money and items', 'order' => 0, 'text' => $text);
	$entries[] = array('title' => "Can I do a quest again?", 'section' => 'Game play', 'order' => 10,
		'text' => "That depends on the quest. Some can be done only once; others come back after a wait. A quest you failed or abandoned can be started again at once.");
	if (questhall_abandon_allowed()) {
		$entries[] = array('title' => "Can I give up a quest?", 'section' => 'Game play', 'order' => 20,
			'text' => "Yes. Press Abandon quest under the quest in the Quest Hall and confirm. You get no reward, and the quest no longer counts against the number of quests you may be on.");
	}
	$entries[] = array('title' => "Does killing the dragon reset my quests?", 'section' => 'Game play', 'order' => 30,
		'text' => "No. The quests you are on, your quest points and the quests you have completed are all kept.");
	return $entries;
}

/**
 * The text of the Quests card of the character panel: each quest in progress, its title and the text of its current
 * step (cut to 60 characters, colour codes dropped), or "" when the player is on no quest. Text from other modules is
 * made safe for the panel, which accepts markup.
 */
function questhall_stat_card(): string {
	$safe = static fn (string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	$lines = array();
	foreach (questhall_quests() as $quest => $title) {
		$text = questhall_clean_text((string)preg_replace('/`./su', '', questhall_step_text($quest)), 200);
		if (mb_strlen($text) > 60) $text = rtrim(mb_substr($text, 0, 57)) . '...';
		$lines[] = '`@' . $safe($title) . "`0`n`7" . $safe($text) . '`0';
	}
	return implode("`n", $lines);
}

/** The experience the experience reward gives now: a share of what the player still needs, never all of it. */
function questhall_exp_amount(): int {
	global $session;
	require_once("lib/experience.php");
	$need = max(0, (int)exp_for_next_level((int)$session['user']['level'], (int)$session['user']['dragonkills']) - (int)$session['user']['experience']);
	$percent = max(1, min(50, (int)get_module_setting("exppct", "questhall")));
	$amount = (int)floor($need * $percent / 100);
	if ($need > 0 && $amount >= $need) $amount = $need - 1;
	return max(0, $amount);
}

/** The gold the gold reward gives now. */
function questhall_gold_amount(): int {
	global $session;
	return max(0, (int)get_module_setting("goldper", "questhall")) * max(1, (int)$session['user']['level']);
}

/** A cost setting as a whole number of points; 0 is off. */
function questhall_cost(string $setting): int {
	return max(0, min(1000, (int)get_module_setting($setting, "questhall")));
}

/**
 * The rewards other modules put on sale in the hook questhall-rewards, each array('module'=>, 'id'=>, 'label'=>,
 * 'cost'=>), checked and cleaned. The first entry for a module and id wins.
 */
function questhall_hook_offers(): array {
	$result = modulehook("questhall-rewards", array("rewards" => array()));
	$list = is_array($result) && is_array($result['rewards'] ?? null) ? $result['rewards'] : array();
	$offers = array();
	foreach ($list as $entry) {
		if (!is_array($entry)) continue;
		$module = $entry['module'] ?? '';
		$id = $entry['id'] ?? '';
		$label = trim((string)($entry['label'] ?? ''));
		$cost = (int)($entry['cost'] ?? 0);
		if (!is_string($module) || !preg_match('/\A[A-Za-z][A-Za-z0-9_]{0,40}\z/', $module) || !is_module_active($module)) continue;
		if (!is_string($id) || !preg_match('/\A[A-Za-z0-9_]{1,30}\z/', $id)) continue;
		if ($label === '' || $cost < 1 || $cost > 1000000) continue;
		$key = $module . ':' . $id;
		if (isset($offers[$key])) continue;
		$offers[$key] = array('module' => $module, 'id' => $id, 'label' => mb_substr($label, 0, 80), 'cost' => $cost);
	}
	return array_values($offers);
}

/**
 * Everything on sale now, the built-in rewards first. Each entry has key, label, cost, and blocked: "" when it can be
 * bought, else why not (the hall shows that in place of the button). Hook entries also have module and id.
 */
function questhall_offers(): array {
	global $session;
	$offers = array();
	if (($cost = questhall_cost("cost_gold")) > 0) {
		$offers[] = array('key' => 'gold', 'cost' => $cost, 'blocked' => '',
			'label' => sprintf_translate("Gold: %s for each of your levels (%s now)", number_format((int)get_module_setting("goldper", "questhall")), number_format(questhall_gold_amount())));
	}
	if (($cost = questhall_cost("cost_gem")) > 0) {
		$offers[] = array('key' => 'gem', 'cost' => $cost, 'blocked' => '', 'label' => translate_inline("One gem"));
	}
	if (($cost = questhall_cost("cost_exp")) > 0) {
		$amount = questhall_exp_amount();
		$offers[] = array('key' => 'exp', 'cost' => $cost,
			'blocked' => $amount > 0 ? '' : translate_inline("Your next level is too close for this to give you anything."),
			'label' => sprintf_translate("Experience: about %s now, a share of what you still need for the next level", number_format($amount)));
	}
	if (($cost = questhall_cost("cost_fight")) > 0) {
		$offers[] = array('key' => 'fight', 'cost' => $cost,
			'blocked' => (int)get_module_pref("fightday", "questhall") > 0 ? translate_inline("You have bought this today.") : '',
			'label' => translate_inline("One extra forest fight today (once a day)"));
	}
	foreach (questhall_hook_offers() as $offer) {
		$offers[] = array('key' => 'hook', 'cost' => $offer['cost'], 'blocked' => '', 'label' => $offer['label'],
			'module' => $offer['module'], 'id' => $offer['id']);
	}
	return $offers;
}

/** The address a purchase is posted to. */
function questhall_buy_url(array $offer): string {
	$url = "runmodule.php?module=questhall&op=buy&what=" . $offer['key'];
	if ($offer['key'] === 'hook') $url .= "&from=" . $offer['module'] . "&id=" . $offer['id'];
	return $url;
}

/** The name of a purchase's action token: one for each reward, as the game keeps one token for each name. */
function questhall_buy_scope(array $offer): string {
	return "questhall-" . $offer['key'] . ($offer['key'] === 'hook' ? "-" . $offer['module'] . "-" . $offer['id'] : "");
}

/** What a purchase's token is bound to: the player, the reward, its price and the points spent so far. */
function questhall_buy_context(array $offer): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $offer['key'] . ":" . $offer['cost'] . ":" . questhall_spent();
}

/** The player's points as the database holds them now, read with a lock. Call it inside a player mutation. */
function questhall_fresh(): array {
	global $session;
	$rows = db_query("SELECT setting,value FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND userid=? AND setting IN (?,?,?) FOR UPDATE",
		true, array('questhall', (int)$session['user']['acctid'], 'earned', 'spent', 'fightday'));
	$fresh = array('earned' => 0, 'spent' => 0, 'fightday' => 0);
	foreach ($rows as $row) $fresh[$row['setting']] = max(0, (int)$row['value']);
	return $fresh;
}

/**
 * Buys one reward for the player, all or nothing: the points, the reward and the debuglog line are written in one
 * player mutation. Returns the text to show. Throws a DomainException when nothing was bought.
 */
function questhall_buy(array $offer): string {
	global $session;
	$what = $offer['key'];
	$cost = (int)$offer['cost'];
	$message = resurrection_player_mutation(function () use ($offer, $what, $cost) {
		global $session;
		$fresh = questhall_fresh();
		if ($cost < 1 || $fresh['earned'] - $fresh['spent'] < $cost) throw new DomainException('points');
		$text = '';
		$log = '';
		switch ($what) {
		case 'gold':
			$amount = min(questhall_gold_amount(), QUESTHALL_MAX_AMOUNT - (int)$session['user']['gold']);
			if ($amount < 1) throw new DomainException('nothing');
			$session['user']['gold'] += $amount;
			$text = sprintf_translate("`#The keeper counts out `^%s`# gold for you.`n", number_format($amount));
			$log = "$amount gold";
			break;
		case 'gem':
			if ((int)$session['user']['gems'] >= QUESTHALL_MAX_AMOUNT) throw new DomainException('nothing');
			$session['user']['gems'] += 1;
			$text = translate_inline("`#The keeper hands you a gem.`n");
			$log = "1 gem";
			break;
		case 'exp':
			$amount = min(questhall_exp_amount(), QUESTHALL_MAX_AMOUNT - (int)$session['user']['experience']);
			if ($amount < 1) throw new DomainException('nothing');
			$session['user']['experience'] += $amount;
			$text = sprintf_translate("`#You listen to the keeper's counsel and gain `^%s`# experience.`n", number_format($amount));
			$log = "$amount experience";
			break;
		case 'fight':
			if ($fresh['fightday'] > 0) throw new DomainException('day');
			$session['user']['turns'] += 1;
			set_module_pref('fightday', 1, 'questhall');
			$text = translate_inline("`#You feel rested and ready for one more fight in the forest today.`n");
			$log = "1 extra forest fight";
			break;
		case 'hook':
			$found = false;
			foreach (questhall_hook_offers() as $listed) {
				if ($listed['module'] === $offer['module'] && $listed['id'] === $offer['id'] && $listed['cost'] === $cost) { $found = $listed; break; }
			}
			if ($found === false) throw new DomainException('gone');
			// The points are taken first. If no module confirms the delivery, the throw below undoes everything,
			// the points included.
			set_module_pref('spent', $fresh['spent'] + $cost, 'questhall');
			$result = modulehook("questhall-deliver", array('module' => $found['module'], 'id' => $found['id'], 'cost' => $cost,
				'label' => $found['label'], 'delivered' => false, 'message' => ''));
			if (!is_array($result) || ($result['delivered'] ?? false) !== true) throw new DomainException('undelivered');
			$text = trim((string)($result['message'] ?? '')) !== '' ? (string)$result['message'] . "`n"
				: sprintf_translate("`#You receive: %s`n", $found['label']);
			$log = $found['module'] . ":" . $found['id'];
			break;
		default:
			throw new DomainException('gone');
		}
		if ($what !== 'hook') set_module_pref('spent', $fresh['spent'] + $cost, 'questhall');
		debuglog(sprintf('spent %d quest points at the Quest Hall for %s', $cost, $log));
		return $text;
	});
	return (string)$message;
}

/** The text of a quest's current step: what the quest module sets in the hook questhall-steptext, else "Step N.". */
function questhall_step_text(string $quest): string {
	$step = questhall_step($quest);
	$shown = modulehook("questhall-steptext", array('quest' => $quest, 'step' => $step, 'text' => ''));
	$text = is_array($shown) && is_string($shown['text'] ?? null) ? trim($shown['text']) : '';
	return $text !== '' ? $text : sprintf_translate("Step %s.", $step);
}

/** True for an id another module gives an entry: letters, digits and underscores, 1 to 30. */
function questhall_valid_id($id): bool {
	return is_string($id) && preg_match('/\A[A-Za-z0-9_]{1,30}\z/', $id) === 1;
}

/**
 * The quests other modules put on the board with the hook questhall-offers, each array('module'=>, 'id'=>, 'title'=>,
 * 'text'=>), checked and cleaned. An entry counts only while its module is switched on, its id is valid, it has a title
 * and the player may start the module's quest now (questhall_can_start()); the first entry for a module and id wins.
 * The list is empty when the player is on as many quests as the hall allows.
 */
function questhall_board(): array {
	if (!is_module_active('questhall') || count(questhall_quests()) >= questhall_max_quests()) return array();
	$result = modulehook("questhall-offers", array("offers" => array()));
	$list = is_array($result) && is_array($result['offers'] ?? null) ? $result['offers'] : array();
	$board = array();
	foreach ($list as $entry) {
		if (!is_array($entry)) continue;
		$module = $entry['module'] ?? '';
		$id = $entry['id'] ?? '';
		$title = questhall_clean_text($entry['title'] ?? '', 80);
		$text = questhall_clean_text($entry['text'] ?? '', 200);
		if (!questhall_valid_name($module) || !questhall_valid_id($id) || $title === '') continue;
		if (!is_module_active($module) || !questhall_can_start($module)) continue;
		$key = $module . ':' . $id;
		if (!isset($board[$key])) $board[$key] = array('module' => $module, 'id' => $id, 'title' => $title, 'text' => $text);
	}
	return array_values($board);
}

/**
 * The step actions the quest $quest, a quest the player is on, offers for its current step with the hook
 * questhall-actions (only that module is asked), each array('module'=>, 'id'=>, 'label'=>), checked and cleaned. An entry
 * counts only when its module is the quest itself and it has a valid id and a label; the first entry for an id wins.
 */
function questhall_step_actions(string $quest): array {
	if (!questhall_on_quest($quest)) return array();
	$result = modulehook("questhall-actions", array('quest' => $quest, 'step' => questhall_step($quest), 'actions' => array()), false, $quest);
	$list = is_array($result) && is_array($result['actions'] ?? null) ? $result['actions'] : array();
	$actions = array();
	foreach ($list as $entry) {
		if (!is_array($entry) || ($entry['module'] ?? '') !== $quest) continue;
		$id = $entry['id'] ?? '';
		$label = questhall_clean_text($entry['label'] ?? '', 80);
		if (!questhall_valid_id($id) || $label === '' || isset($actions[$id])) continue;
		$actions[$id] = array('module' => $quest, 'id' => $id, 'label' => $label);
	}
	return array_values($actions);
}

/** The entry of a list with this module and id, or false. */
function questhall_find_entry(array $list, string $module, string $id) {
	foreach ($list as $entry) {
		if ($entry['module'] === $module && $entry['id'] === $id) return $entry;
	}
	return false;
}

/** The name of the action token of a board entry ("accept") or a step action ("act"): one for each entry. */
function questhall_entry_scope(string $op, array $entry): string {
	return "questhall-" . $op . "-" . $entry['module'] . "-" . $entry['id'];
}

/** What that token is bound to: the player, the entry and, for a step action, the step it was offered at. */
function questhall_entry_context(string $op, array $entry, int $step): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $op . ":" . $entry['module'] . ":" . $entry['id'] . ":" . $step;
}

/** The form with one button for a board entry ($op "accept") or a step action ($op "act"), a POST with a one-use token. */
function questhall_button_form(array $entry, string $op, int $step): string {
	$label = $op === 'accept' ? translate_inline("Accept") : $entry['label'];
	$url = "runmodule.php?module=questhall&op=" . $op . "&from=" . $entry['module'] . "&id=" . $entry['id'];
	return resurrection_content_form($url, questhall_entry_scope($op, $entry), questhall_entry_context($op, $entry, $step), resurrection_presentation('inline-form'))
		. '<button class="' . resurrection_button_class(true) . '">' . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button></form>';
}

/**
 * Runs an accepted quest ($op "accept") or a step action ($op "act") after its token was consumed. The module named in
 * the entry answers the hook questhall-accept or questhall-act with its own text and sets accepted or done to true; if it
 * does not, or the entry is false (not on offer now), the page says that nothing happens.
 */
function questhall_page_action(string $op, $entry): void {
	$done = false;
	if (is_array($entry)) {
		if ($op === 'accept') {
			$result = modulehook("questhall-accept", array('module' => $entry['module'], 'id' => $entry['id'], 'accepted' => false), false, $entry['module']);
			$done = is_array($result) && ($result['accepted'] ?? false) === true;
		} else {
			$result = modulehook("questhall-act", array('module' => $entry['module'], 'id' => $entry['id'], 'done' => false), false, $entry['module']);
			$done = is_array($result) && ($result['done'] ?? false) === true;
		}
	}
	if (!$done) output("`7Nothing happens.`n");
}

/** The name of the action token of "Abandon quest" ($op "abandon") or its confirmation ($op "abandonyes"): one for each quest. */
function questhall_abandon_scope(string $op, string $quest): string {
	return "questhall-" . $op . "-" . $quest;
}

/** What that token is bound to: the player, the operation and the quest. */
function questhall_abandon_context(string $op, string $quest): string {
	global $session;
	return (int)$session['user']['acctid'] . ":" . $op . ":" . $quest;
}

/** The form with one button for "Abandon quest" ($op "abandon") or its confirmation "Abandon" ($op "abandonyes"): a POST with a one-use token. */
function questhall_abandon_form(string $quest, string $op): string {
	$label = $op === 'abandon' ? translate_inline("Abandon quest") : translate_inline("Abandon");
	$url = "runmodule.php?module=questhall&op=" . $op . "&quest=" . $quest;
	return resurrection_content_form($url, questhall_abandon_scope($op, $quest), questhall_abandon_context($op, $quest), resurrection_presentation('inline-form'))
		. '<button class="' . resurrection_button_class(true) . '">' . htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button></form>';
}

/**
 * The page of "Abandon quest" ($op "abandon": asks, with "Abandon" and "Keep it") and of its confirmation ($op "abandonyes":
 * drops the quest). $quest is "" when the request was not a valid one (see questhall_run()), and the page says that
 * nothing happens.
 */
function questhall_page_abandon(string $op, string $quest): void {
	if ($quest === '') {
		output("`7Nothing happens.`n");
		return;
	}
	$title = questhall_title(false, $quest);
	if ($op === 'abandonyes') {
		if (questhall_abandon($quest)) output("`7You abandon `@%s`7.`n", $title);
		else output("`7Nothing happens.`n");
		return;
	}
	output("`7Abandon `@%s`7? Your progress on it will be lost.`n`n", $title);
	rawoutput(questhall_abandon_form($quest, 'abandonyes'));
	rawoutput('<form method="GET" action="runmodule.php"' . resurrection_presentation('inline-form') . '><input type="hidden" name="module" value="questhall">'
		. '<button class="' . resurrection_button_class(true) . '">' . htmlspecialchars(translate_inline("Keep it"), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</button></form>');
	output_notl("`n");
}

function questhall_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("modules/lib/questhall.php");
	$op = (string)httpget('op');
	if (!in_array($op, array('info', 'log', 'buy', 'accept', 'act', 'abandon', 'abandonyes'), true)) $op = 'hall';
	$hall = "runmodule.php?module=questhall";
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$welcome = false;
	$report = '';

	if ($op === 'buy' && $post && questhall_earned() >= 1) {
		$what = (string)httpget('what');
		$offer = false;
		foreach (questhall_offers() as $listed) {
			if ($listed['key'] !== $what) continue;
			if ($what === 'hook' && ($listed['module'] !== (string)httpget('from') || $listed['id'] !== (string)httpget('id'))) continue;
			$offer = $listed;
			break;
		}
		$refusal = "You did not buy anything. Nothing was changed.";
		if ($offer === false || $offer['blocked'] !== '') {
			resurrection_refuse_page(409, $refusal, "The Quest Hall", $refusal, array("Return to the Quest Hall", $hall));
		}
		resurrection_consume_action(questhall_buy_scope($offer), questhall_buy_context($offer));
		try {
			$report = questhall_buy($offer);
		} catch (DomainException $error) {
			$reason = $error->getMessage();
			$why = array(
				'points' => "You do not have enough quest points. Nothing was changed.",
				'day' => "You have already bought that today. Nothing was changed.",
				'nothing' => "That would give you nothing. Nothing was changed.",
				'undelivered' => "The reward could not be delivered, so your points were not taken. Nothing was changed.",
			);
			$text = $why[$reason] ?? $refusal;
			resurrection_refuse_page(409, $text, "The Quest Hall", $text, array("Return to the Quest Hall", $hall));
		}
	}
	if ($op === 'buy') $op = 'hall';

	// A quest accepted from the board, or a step action: the entry must be on offer now. The token is consumed first, so a
	// reloaded or forged form stops here; the module answers the hook after the page is open, so its text is on the page.
	$ran = null;
	if (($op === 'accept' || $op === 'act') && $post) {
		$from = (string)httpget('from');
		$id = (string)httpget('id');
		if ($op === 'accept') {
			$entry = questhall_find_entry(questhall_board(), $from, $id);
		} else {
			$entry = questhall_find_entry(isset(questhall_quests()[$from]) ? questhall_step_actions($from) : array(), $from, $id);
		}
		if ($entry !== false) {
			$step = $op === 'act' ? questhall_step($from) : 0;
			resurrection_consume_action(questhall_entry_scope($op, $entry), questhall_entry_context($op, $entry, $step));
		}
		$ran = array($op, $entry);
	}
	if ($op === 'accept' || $op === 'act') $op = 'hall';

	// Abandoning a quest, in two POSTs: "Abandon quest" opens a page that asks, and its "Abandon" button does it. Each has its
	// own one-use token, bound to the player and the quest. A GET, a setting that is off or a quest the player is not on
	// changes nothing and the page says that nothing happens; a stale token is refused like the other actions.
	$abandon = null;
	if ($op === 'abandon' || $op === 'abandonyes') {
		$quest = (string)httpget('quest');
		$valid = $post && questhall_abandon_allowed() && questhall_valid_name($quest) && questhall_on_quest($quest);
		if ($valid) resurrection_consume_action(questhall_abandon_scope($op, $quest), questhall_abandon_context($op, $quest));
		$abandon = array($op, $valid ? $quest : '');
		$op = 'hall';
	}

	page_header("The Quest Hall");

	if ($abandon !== null) {
		questhall_page_abandon($abandon[0], $abandon[1]);
		addnav("Quest Hall");
		addnav("Back to the hall", $hall);
	} elseif ($ran !== null) {
		questhall_page_action($ran[0], $ran[1]);
		addnav("Quest Hall");
		addnav("Back to the hall", $hall);
	} elseif ($op !== 'info' && questhall_earned() < 1 && count(questhall_quests()) === 0 && count(questhall_board()) === 0) {
		output("`7At the edge of the village stands a quiet hall of weathered stone. A robed keeper looks up from his ledger and studies you for a moment.`n`n");
		output("\"`&There is nothing under your name in my ledger,`7\" he says kindly. \"Come back when you have done a quest, and we shall see what the hall can do for you.`7\"`n`n");
		addnav("Quest Hall");
		addnav("What are quest points?", $hall . "&op=info");
	} elseif ($op === 'info') {
		questhall_page_info();
		addnav("Quest Hall");
		addnav("Back to the hall", $hall);
	} elseif ($op === 'log') {
		questhall_page_log();
		addnav("Quest Hall");
		addnav("Back to the hall", $hall);
	} else {
		questhall_page_hall($report);
		addnav("Quest Hall");
		addnav("Your quest log", $hall . "&op=log");
		addnav("What are quest points?", $hall . "&op=info");
	}
	villagenav();
	page_footer();
}

function questhall_page_hall(string $report){
	global $session;
	if ($report !== '') output_notl("%s`n", $report);
	output("`7Candles burn along the walls of the hall. Behind a carved lectern the keeper writes in his great ledger, and he nods to you as you come in.`n`n");
	output("`^Quest points earned in all: `@%s`n", number_format(questhall_earned()));
	output("`^Quest points spent: `@%s`n", number_format(questhall_spent()));
	output("`^Quest points available: `@%s`n`n", number_format(questhall_points()));

	$quests = questhall_quests();
	$canabandon = questhall_abandon_allowed();
	if (count($quests) > 0) {
		output(count($quests) === 1 ? "`^Your quest:`n" : "`^Your quests:`n");
		foreach ($quests as $quest => $title) {
			output_notl("`@%s`0`n", $title);
			output_notl("`7%s`0`n", questhall_step_text($quest));
			foreach (questhall_step_actions($quest) as $action) {
				rawoutput(questhall_button_form($action, 'act', questhall_step($quest)));
			}
			if ($canabandon) rawoutput(questhall_abandon_form($quest, 'abandon'));
			output_notl("`n");
		}
	} else {
		output("`7You are not on a quest.`n`n");
	}

	$max = questhall_max_quests();
	if (count($quests) >= $max) {
		if ($max === 1) output("`7You are already on a quest, so the board has nothing for you until you finish it.`n`n");
		else output_notl("`7%s`0`n`n", sprintf_translate("You are on as many quests as you may take at once (%s), so the board has nothing for you until you finish one.", $max));
	} else {
		$board = questhall_board();
		output("`^Quests on offer:`n");
		if (count($board) === 0) {
			output("`7Nothing is on the board at the moment.`n`n");
		}
		foreach ($board as $entry) {
			output_notl("`@%s`0`n", $entry['title']);
			if ($entry['text'] !== '') output_notl("`7%s`0`n", $entry['text']);
			rawoutput(questhall_button_form($entry, 'accept', 0));
			output_notl("`n");
		}
	}

	$offers = questhall_offers();
	output("`^The hall offers these in return for quest points:`n`n");
	if (count($offers) === 0) {
		output("`7Nothing is on sale at the moment.`n");
		return;
	}
	$points = questhall_points();
	$buy = htmlspecialchars(translate_inline("Buy"), ENT_QUOTES, 'UTF-8');
	rawoutput('<table border="0" cellpadding="2" cellspacing="1" align="center"' . resurrection_presentation('grid-fit') . '>');
	rawoutput('<tr class="trhead"><td>' . htmlspecialchars(translate_inline("Reward"), ENT_QUOTES, 'UTF-8') . '</td><td>'
		. htmlspecialchars(translate_inline("Points"), ENT_QUOTES, 'UTF-8') . '</td><td></td></tr>');
	$i = 0;
	foreach ($offers as $offer) {
		rawoutput('<tr class="' . ($i % 2 ? 'trdark' : 'trlight') . '"><td>');
		output_notl("`7%s`0", $offer['label']);
		rawoutput('</td><td align="right">');
		output_notl("`^%s`0", number_format($offer['cost']));
		rawoutput('</td><td>');
		if ($offer['blocked'] !== '') {
			output_notl("`7%s`0", $offer['blocked']);
		} elseif ($points < $offer['cost']) {
			output("`7Not enough points.`0");
		} else {
			rawoutput(resurrection_content_form(questhall_buy_url($offer), questhall_buy_scope($offer), questhall_buy_context($offer), resurrection_presentation('inline-form'))
				. '<button class="' . resurrection_button_class(true) . '">' . $buy . '</button></form>');
		}
		rawoutput('</td></tr>');
		$i++;
	}
	rawoutput('</table>');
}

function questhall_page_info(){
	output("`7The keeper lays down his quill. \"`&Every quest that is finished and put to the ledger can earn you quest points,`7\" he says. \"`&They cannot be bought or begged, only earned by deeds, and what you have earned is yours to keep through every dragon you slay. Spend them here, in the hall.`7\"`n`n");
	$offers = questhall_offers();
	if (count($offers) === 0) {
		output("`7Nothing is on sale at the moment.`n");
		return;
	}
	output("`^Quest points buy:`n");
	foreach ($offers as $offer) {
		output_notl("`7- %s`0 (`^%s`0 ", $offer['label'], number_format($offer['cost']));
		output($offer['cost'] == 1 ? "point)`n" : "points)`n");
	}
}

/** The text the quest log shows for one line: a named event, else the default for the step. */
function questhall_log_text(array $row): string {
	$step = (int)$row['step'];
	if ((string)($row['event'] ?? '') !== '') return (string)$row['event'];
	if ($step === -1) return translate_inline("Completed");
	if ($step === -2) return translate_inline("Failed");
	if ($step === 1) return translate_inline("Started");
	return sprintf_translate("Reached step %s", $step);
}

/** The most quest tabs the log page shows, and the most lines of one quest. */
const QUESTHALL_LOG_TABS = 30;
const QUESTHALL_LOG_LINES = 100;

/**
 * What the quest log page shows (1.2.0), worked out from the player's log lines, oldest first, and the quests in
 * progress (module => title, in the order they were started). The tabs are the quests in progress first, then the other
 * quests by their newest line, newest first (at most QUESTHALL_LOG_TABS), and "All". Lines of the old quest
 * QUESTHALL_POINTS_EVENT (written by versions before 1.2.0) are ignored. $quest is the quest asked for and $show 'all';
 * anything else, or a quest with no line for this player, gives the first tab. Returns array(
 *   'tabs' => list of array('key' => module or 'all', 'title' => label without colour codes),
 *   'view' => 'quest' | 'all' | 'none', 'key' => the selected tab's key,
 *   'rows' => the lines to show (a quest: its newest QUESTHALL_LOG_LINES, oldest first; all: the newest 20, newest first),
 *   'status' => for a quest: array('state' => 'progress'|'completed'|'abandoned'|'failed'|'', 'count' => times completed)).
 */
function questhall_log_view(array $rows, array $active, $quest = '', $show = ''): array {
	$last = array();
	$rows = array_values(array_filter($rows, static function ($row) {
		return (string)$row['quest'] !== QUESTHALL_POINTS_EVENT;
	}));
	foreach ($rows as $index => $row) {
		$name = (string)$row['quest'];
		if (!questhall_valid_name($name)) continue;
		$last[$name] = $index;
	}
	$order = array();
	foreach (array_keys($active) as $name) {
		if (isset($last[$name])) $order[] = $name;
	}
	$others = array_diff_key($last, array_flip($order));
	arsort($others);
	foreach (array_keys($others) as $name) $order[] = (string)$name;
	$order = array_slice($order, 0, QUESTHALL_LOG_TABS);

	$tabs = array();
	foreach ($order as $name) {
		$title = trim((string)sanitize((string)$rows[$last[$name]]['title']));
		$tabs[] = array('key' => $name, 'title' => $title !== '' ? $title : $name);
	}
	if (count($rows) > 0) $tabs[] = array('key' => 'all', 'title' => translate_inline("All"));

	$view = array('tabs' => $tabs, 'view' => 'none', 'key' => '', 'rows' => array(), 'status' => array('state' => '', 'count' => 0));
	if (count($rows) === 0) return $view;
	$show = is_string($show) ? $show : '';
	$pick = '';
	if ($show === 'all') $pick = 'all';
	elseif (questhall_valid_name($quest) && in_array($quest, $order, true)) $pick = $quest;
	elseif (count($order) > 0) $pick = $order[0];
	else $pick = 'all';

	$view['key'] = $pick;
	if ($pick === 'all') {
		$view['view'] = 'all';
		$view['rows'] = array_slice(array_reverse($rows), 0, 20);
	} else {
		$view['view'] = 'quest';
		$own = array();
		$completed = 0;
		foreach ($rows as $row) {
			if ((string)$row['quest'] !== $pick) continue;
			$own[] = $row;
			if ((int)$row['step'] === -1) $completed++;
		}
		$latest = $own[count($own) - 1];
		$state = '';
		if (isset($active[$pick])) $state = 'progress';
		elseif ((int)$latest['step'] === -1) $state = 'completed';
		elseif ((int)$latest['step'] === -2) $state = ((string)($latest['event'] ?? '') === translate_inline("Abandoned")) ? 'abandoned' : 'failed';
		$view['rows'] = array_slice($own, -QUESTHALL_LOG_LINES);
		$view['status'] = array('state' => $state, 'count' => $completed);
	}
	return $view;
}

function questhall_log_url(string $key): string {
	if ($key === 'all') return "runmodule.php?module=questhall&op=log&show=" . $key;
	return "runmodule.php?module=questhall&op=log&quest=" . $key;
}

function questhall_page_log(){
	global $session;
	$acctid = (int)$session['user']['acctid'];
	$rows = db_query("SELECT quest,title,step,`event`,happened FROM " . db_prefix("questhall_log") . " WHERE acctid=? ORDER BY id DESC LIMIT 200",
		false, array($acctid));
	if ($rows === false) {
		// A table from before 1.2.0 that has not been upgraded has no event column.
		$rows = db_query("SELECT quest,title,step,happened FROM " . db_prefix("questhall_log") . " WHERE acctid=? ORDER BY id DESC LIMIT 200",
			true, array($acctid));
	}
	output("`7The keeper turns the pages of the ledger back to your name.`n`n");
	// Lines of the old quest '*points' (versions before 1.2.0) are not shown.
	if (is_array($rows)) $rows = array_values(array_filter($rows, static function ($row) {
		return (string)$row['quest'] !== QUESTHALL_POINTS_EVENT;
	}));
	if (!is_array($rows) || count($rows) === 0) {
		output("`7Nothing is written there yet.`n");
		return;
	}
	$active = questhall_quests();
	$view = questhall_log_view(array_reverse($rows), $active, httpget("quest"), httpget("show"));

	// The game's tab row (.rz-tabs is a flex row); no list, so no bullets (inline styles are blocked by the CSP).
	rawoutput("<div class='rz-tabs' role='tablist' aria-label='" . htmlspecialchars(translate_inline("Your quest log"), ENT_QUOTES, 'UTF-8') . "'>");
	foreach ($view['tabs'] as $tab) {
		$url = questhall_log_url($tab['key']);
		addnav("", $url);
		rawoutput("<a class='button rz-tab-button' role='tab' aria-selected='" . ($tab['key'] === $view['key'] ? 'true' : 'false')
			. "' href='" . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($tab['title'], ENT_QUOTES, 'UTF-8') . "</a>");
	}
	rawoutput("</div>");

	$single = ($view['view'] !== 'all');
	rawoutput('<table border="0" cellpadding="2" cellspacing="1" align="center"' . resurrection_presentation('grid-fit') . '>');
	rawoutput('<tr class="trhead"><td>' . htmlspecialchars(translate_inline("Date"), ENT_QUOTES, 'UTF-8') . '</td>'
		. ($single ? '' : '<td>' . htmlspecialchars(translate_inline("Quest"), ENT_QUOTES, 'UTF-8') . '</td>')
		. '<td>' . htmlspecialchars(translate_inline("Event"), ENT_QUOTES, 'UTF-8') . '</td></tr>');
	$i = 0;
	foreach ($view['rows'] as $row) {
		rawoutput('<tr class="' . ($i % 2 ? 'trdark' : 'trlight') . '"><td>');
		output_notl("`7%s`0", (string)$row['happened']);
		rawoutput('</td>');
		if (!$single) {
			$title = (string)$row['title'] !== '' ? (string)$row['title'] : (string)$row['quest'];
			rawoutput('<td>');
			output_notl("`7%s`0", $title);
			rawoutput('</td>');
		}
		rawoutput('<td>');
		output_notl("`7%s`0", questhall_log_text($row));
		rawoutput('</td></tr>');
		$i++;
	}
	rawoutput('</table>');

	if ($view['view'] === 'quest') {
		$state = $view['status']['state'];
		output_notl("`n");
		if ($state === 'progress') output_notl("`^%s`0 `7%s`0`n", translate_inline("In progress:"), questhall_step_text($view['key']));
		elseif ($state === 'completed') {
			if ($view['status']['count'] > 1) output_notl("`^%s`0`n", sprintf_translate("Completed (%s times)", $view['status']['count']));
			else output_notl("`^%s`0`n", translate_inline("Completed"));
		}
		elseif ($state === 'abandoned') output_notl("`^%s`0`n", translate_inline("Abandoned"));
		elseif ($state === 'failed') output_notl("`^%s`0`n", translate_inline("Failed"));
	}
}
