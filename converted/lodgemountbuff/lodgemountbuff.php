<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function lodgemountbuff_getmoduleinfo(){
	$info = array(
		"name" => "Extended Mount Buff Rounds",
		"author" => "Iori, using Extra Forest Fights as a template<br>Converted by Eric Baugh",
		"version" => "2.1.0",
		"category" => "Lodge",
		"download" => "https://github.com/Dragonsys/lotgd-modules/raw/master/converted/lodgemountbuff/lodgemountbuff.zip",
		"settings" => array(
			"Extended Mount Buff Rounds Module Settings,title",
			"points" => "How many points per purchase?,int,0,1000000|200",
			"percent" => "percentage increase in buff rounds,range,5,200,5|50",
			"length" => "How many game days do purchase last for?,int,1,365|20",
		),
		"prefs" => array(
			"Extended Mount Buff Rounds User Preferences,title",
			"left" => "Days left on purchase,int,0,365|0",
		),
	);
	return $info;
}
function lodgemountbuff_install(){
	module_addhook("lodge");
	module_addhook("pointsdesc");
	module_addhook("modify-buff");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}
function lodgemountbuff_uninstall(){
	return true;
}

/** The price in donation points, never negative. */
function lodgemountbuff_cost(): int {
	return max(0, (int)get_module_setting("points", "lodgemountbuff"));
}

/** The increase in percent, kept to the 5 to 200 the setting allows. */
function lodgemountbuff_percent(): int {
	return max(5, min(200, (int)get_module_setting("percent", "lodgemountbuff")));
}

/** The days one purchase lasts, 1 to 365. */
function lodgemountbuff_length(): int {
	return max(1, min(365, (int)get_module_setting("length", "lodgemountbuff")));
}

/** The days left on the player's purchase. */
function lodgemountbuff_left(): int {
	return max(0, (int)get_module_pref("left", "lodgemountbuff"));
}

/** The donation points the player can still spend. */
function lodgemountbuff_points(): int {
	global $session;
	return max(0, (int)$session['user']['donation'] - (int)$session['user']['donationspent']);
}

function lodgemountbuff_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'lodgemountbuff') {
			$args['file'] = 'assets/lodgemountbuff/scene.webp';
			$args['alt'] = translate_inline("Hunter's Lodge: Extended Mount Buff Rounds");
		}
		break;
	case "modify-buff":
		// Only the mount's own buff (its key is "mount") and only a buff of a set number of rounds (-1 is permanent).
		if (($args['name'] ?? '') !== "mount") break;
		$rounds = $args['buff']['rounds'] ?? -1;
		if (!is_numeric($rounds) || (int)$rounds < 1) break;
		if (lodgemountbuff_left() > 0) {
			// The rounds must stay a whole number the buff schema accepts (1 to 100000).
			$args['buff']['rounds'] = min(100000, (int)$rounds + (int)ceil((int)$rounds * lodgemountbuff_percent() / 100));
		}
		break;
	case "newday":
		// The mount buff is applied before this hook runs, so the last paid day still gets its extra rounds.
		$left = lodgemountbuff_left();
		if ($left > 1) {
			$remain = $left - 1;
			set_module_pref("left", $remain, "lodgemountbuff");
			output("You have `^%s`@ day%s left on your mount buff rounds purchase.`n", $remain, ($remain==1?"":"s"));
		} elseif ($left == 1) {
			set_module_pref("left", 0, "lodgemountbuff");
			output("This purchase has expired.`n");
		} elseif ((int)get_module_pref("left", "lodgemountbuff") !== 0) {
			// A stored value below 0 is not a purchase; put it right.
			set_module_pref("left", 0, "lodgemountbuff");
		}
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("Giving your mount a %s percent longer buff for %s days costs %s points. The bonus starts the game day after you purchase them.");
		$str = sprintf($str, lodgemountbuff_percent(), lodgemountbuff_length(), lodgemountbuff_cost());
		output($format, $str, true);
		break;
	case "lodge":
		addnav(array("Extended Mount Buff Rounds (%s points)", lodgemountbuff_cost()), "runmodule.php?module=lodgemountbuff&op=buy");
		break;
	}
	return $args;
}

/** What the purchase form is bound to: the player, the price, the days and the days already left. */
function lodgemountbuff_context(): string {
	global $session;
	return (int)$session['user']['acctid'] . ":buy:" . lodgemountbuff_cost() . ":" . lodgemountbuff_length() . ":" . lodgemountbuff_percent() . ":" . lodgemountbuff_left();
}

function lodgemountbuff_run(){
	global $session;
	require_once("lib/content_editor.php");
	require_once("lib/player_mutation.php");
	$op = (string)httpget("op");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	$cost = lodgemountbuff_cost();
	$percent = lodgemountbuff_percent();
	$length = lodgemountbuff_length();
	$refusal = "You did not buy extended mount buff rounds. Nothing was changed.";
	$way = array("Return to the Lodge", "lodge.php");
	$bought = false;

	if ($post) {
		// Only the confirming form buys.
		if ($op !== "confirm") {
			resurrection_require_post();
			resurrection_refuse_page(400, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		resurrection_consume_action("lodgemountbuff-buy", lodgemountbuff_context());
		try {
			resurrection_player_mutation(function () {
				global $session;
				$cost = lodgemountbuff_cost();
				// What the offer was made on, checked again on the locked account.
				if (lodgemountbuff_left() > 0) throw new DomainException('A purchase is still running.');
				if (lodgemountbuff_points() < $cost) throw new DomainException('Not enough points.');
				$session['user']['donationspent'] = (int)$session['user']['donationspent'] + $cost;
				set_module_pref("left", lodgemountbuff_length(), "lodgemountbuff");
				debuglog("spent $cost donation points on extended mount buff rounds for " . lodgemountbuff_length() . " days");
			});
		} catch (DomainException $error) {
			resurrection_refuse_page(409, $refusal, "Hunter's Lodge", $refusal, $way);
		}
		$bought = true;
	}

	page_header("Hunter's Lodge");
	addnav("Lodge");
	addnav("L?Return to the Lodge","lodge.php");
	if ($bought) {
		output("`7J. C. Petersen nods and hopes you enjoy your extended mount buff rounds.");
	} else {
		output("`7J. C. Petersen looks at you carefully, \"`&Purchasing extra mount buff rounds will cost you %s points and will provide your mount with a %s percent longer buff each time its buff is refreshed, for the next %s game days you log on.`7\"`n`n", $cost, $percent, $length);
		$left = lodgemountbuff_left();
		if ($left > 0) {
			output("`7He flips through a small book for a moment. \"`&Ah yes, here we go. There are currently %s days left on your purchase.`7\"`n`n",$left);
		} elseif (lodgemountbuff_points() < $cost) {
			output("`7He then smiles regretfully, \"`&I'm sorry, but purchasing extended mount buff rounds costs %s points, which you do not seem to have.`7\"`n", $cost);
		} else {
			output("`7\"`&Are you sure you wish to spend %s points on extended mount buff rounds?`7\" he asks.`n`n", $cost);
			rawoutput(resurrection_content_form("runmodule.php?module=lodgemountbuff&op=confirm", "lodgemountbuff-buy", lodgemountbuff_context())
				. "<button class='" . resurrection_button_class(true) . "'>"
				. htmlspecialchars(translate_inline("Yes, buy extended mount buff rounds"), ENT_QUOTES, 'UTF-8') . "</button></form>");
			addnav("Buy Extended Mount Buffs");
			addnav("No", "lodge.php");
		}
	}
	page_footer();
}
