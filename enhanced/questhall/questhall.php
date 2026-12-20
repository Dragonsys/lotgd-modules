<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: Quest Hall
Author: Eric Baugh
Version: 1.1.0
About: A shared base for quest modules, and a hall in the village where players spend the quest points they earn.
A clean-room rewrite of the quest pack's questbasics module: no code or text is taken from it.
Translation Ready
*/
function questhall_getmoduleinfo(){
	$info = array(
		"name"=>"Quest Hall",
		"version"=>"1.1.0",
		"author"=>"Eric Baugh",
		"category"=>"Village",
		"description"=>"A clean-room rewrite of the quest pack's questbasics. The ideas come from the quest pack by XChrisX (Christian Rutsch); no code or text from it is used.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/questhall/questhall.zip",
		"settings"=>array(
			"Quest Hall - Rewards,title",
			"goldper"=>"Gold the gold reward gives for each level of the player,int,1,100000|100",
			"cost_gold"=>"Quest points the gold reward costs (0 turns it off),int,0,1000|1",
			"cost_gem"=>"Quest points the gem reward costs (0 turns it off),int,0,1000|2",
			"cost_exp"=>"Quest points the experience reward costs (0 turns it off),int,0,1000|3",
			"exppct"=>"Percent of the experience still needed for the next level that the experience reward gives,range,1,50,1|5",
			"cost_fight"=>"Quest points the extra forest fight costs (0 turns it off; once a game day),int,0,1000|5",
			"Quest Hall - News,title",
			"shownews"=>"Add a news line when a player completes a quest,bool|1",
		),
		"prefs"=>array(
			"Quest Hall,title",
			"quest"=>"Module name of the quest in progress,viewonly|",
			"title"=>"Title of the quest in progress,viewonly|",
			"completed"=>"Quests completed,int,0,1000000|0",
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
	module_addhook("delete_character");
	module_addhook("game-reset");
	$table = db_prefix("questhall_log");
	if (!db_table_exists($table)) {
		db_query("CREATE TABLE " . $table . " (
			id int(11) unsigned NOT NULL auto_increment,
			acctid int(11) unsigned NOT NULL default '0',
			quest varchar(41) NOT NULL default '',
			title varchar(100) NOT NULL default '',
			step int(11) NOT NULL default '0',
			happened datetime NOT NULL,
			PRIMARY KEY (id),
			INDEX (acctid)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
	}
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
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'questhall') {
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
		if (questhall_in_progress($target) !== '') {
			output("`^On a quest: `@%s`0`n", questhall_title($target));
		}
		break;
	case "delete_character":
		db_query("DELETE FROM " . db_prefix("questhall_log") . " WHERE acctid=?", true, array((int)($args['acctid'] ?? 0)));
		break;
	case "game-reset":
		db_query("DELETE FROM " . db_prefix("questhall_log"));
		break;
	}
	return $args;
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

function questhall_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/villagenav.php");
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	require_once("modules/lib/questhall.php");
	$op = (string)httpget('op');
	if (!in_array($op, array('info', 'log', 'buy'), true)) $op = 'hall';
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

	page_header("The Quest Hall");

	if ($op !== 'info' && questhall_earned() < 1) {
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

	$quest = questhall_in_progress();
	if ($quest !== '') {
		$step = questhall_step($quest);
		$shown = modulehook("questhall-steptext", array('quest' => $quest, 'step' => $step, 'text' => ''));
		$text = is_array($shown) ? trim((string)($shown['text'] ?? '')) : '';
		if ($text === '') $text = sprintf_translate("Step %s.", $step);
		output("`^Your quest: `@%s`0`n", questhall_title());
		output_notl("`7%s`0`n`n", $text);
	} else {
		output("`7You are not on a quest.`n`n");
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

function questhall_page_log(){
	global $session;
	$rows = db_query("SELECT quest,title,step,happened FROM " . db_prefix("questhall_log") . " WHERE acctid=? ORDER BY id DESC LIMIT 20",
		true, array((int)$session['user']['acctid']));
	output("`7The keeper turns the pages of the ledger back to your name.`n`n");
	if (!is_array($rows) || count($rows) === 0) {
		output("`7Nothing is written there yet.`n");
		return;
	}
	rawoutput('<table border="0" cellpadding="2" cellspacing="1" align="center"' . resurrection_presentation('grid-fit') . '>');
	rawoutput('<tr class="trhead"><td>' . htmlspecialchars(translate_inline("Date"), ENT_QUOTES, 'UTF-8') . '</td><td>'
		. htmlspecialchars(translate_inline("Quest"), ENT_QUOTES, 'UTF-8') . '</td><td>'
		. htmlspecialchars(translate_inline("Event"), ENT_QUOTES, 'UTF-8') . '</td></tr>');
	$i = 0;
	foreach ($rows as $row) {
		$step = (int)$row['step'];
		$points = ($row['quest'] === QUESTHALL_POINTS_EVENT);
		if ($points) {
			$count = number_format(abs($step));
			$reason = (string)$row['title'];
			if ($step < 0) $event = abs($step) === 1 ? sprintf_translate("Spent %s quest point: %s", $count, $reason) : sprintf_translate("Spent %s quest points: %s", $count, $reason);
			else $event = abs($step) === 1 ? sprintf_translate("Received %s quest point: %s", $count, $reason) : sprintf_translate("Received %s quest points: %s", $count, $reason);
		}
		elseif ($step === -1) $event = translate_inline("Completed");
		elseif ($step === -2) $event = translate_inline("Failed");
		elseif ($step === 1) $event = translate_inline("Started");
		else $event = sprintf_translate("Reached step %s", $step);
		$title = (string)$row['title'] !== '' ? (string)$row['title'] : (string)$row['quest'];
		if ($points) $title = translate_inline("Quest points");
		rawoutput('<tr class="' . ($i % 2 ? 'trdark' : 'trlight') . '"><td>');
		output_notl("`7%s`0", (string)$row['happened']);
		rawoutput('</td><td>');
		output_notl("`7%s`0", $title);
		rawoutput('</td><td>');
		output_notl("`7%s`0", $event);
		rawoutput('</td></tr>');
		$i++;
	}
	rawoutput('</table>');
}
