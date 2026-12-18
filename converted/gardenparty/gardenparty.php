<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// mail ready
// addnews ready
require_once("lib/buffs.php");
require_once("lib/commentary.php");

function gardenparty_getmoduleinfo(){
	$info = array(
		"name"=>"Garden Party",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"category"=>"Gardens",
		"version"=>"2.1.0",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/gardenparty/gardenparty.zip",
		"settings"=>array(
			"Garden Party Settings,title",
			"partytype"=>"Type of party?|birthday party for MightyE",
			"partystart"=>"When does the party start? (date and time as YYYY-MM-DD HH:MM:SS),string,30|2004-06-30 00:00:00",
			"partyduration"=>"How long does the party last? (for example 24 hours),string,30|24 hours",
			"cedrikclothes"=>"What is the barkeep wearing?|a Hawaiian shirt",
			"buff"=>"Text to output as the player fights in the forest?|In the distance you hear the sounds of \"Happy Birthday\" being sung.",
			"cakename"=>"Name of the cake?|Birthday Cake",
			"cakecost"=>"Cost per level for cake,int|20",
			"cakeemote"=>"What will display in the conversation when you order cake?,string,190|pigs out and takes a huge bite of Birthday Cake.",
			"maxcake"=>"How many slices of cake can a player buy in one day?,int|3",
			"drinkname"=>"Name of the drink?|Grape Soda",
			"drinkcost"=>"Cost per level for drink,int|50",
			"drinkemote"=>"What will display in the conversation when you order drink?,string,190|takes a big swig of Grape Soda.",
			"maxdrink"=>"How many party drinks can a player buy in one day?,int|3",
		),
		"prefs"=>array(
			"Garden Party User Preferences,title",
			"caketoday"=>"How many pieces of cake have they eaten today?,int|0",
			"drinkstoday"=>"How many drinks have they had today in the party?,int|0"
		)
	);
	return $info;
}

function gardenparty_install(){
	module_addhook("gardens");
	module_addhook("newday");
	module_addhook("scene");
	return true;
}

function gardenparty_uninstall(){
	debug("Uninstalling module.");
	return true;
}

/** Whether the party is on now: from partystart for partyduration (both read as text, as strtotime() reads them). */
function gardenparty_running(): bool {
	$start = strtotime((string)get_module_setting("partystart", "gardenparty"));
	if ($start === false) return false;
	$end = strtotime((string)get_module_setting("partyduration", "gardenparty"), $start);
	if ($end === false) return false;
	$now = time();
	return $start <= $now && $end >= $now;
}

/** The purchase's price per level times the level, and the daily limit and count, for "cake" or "drink". */
function gardenparty_item(string $buy): ?array {
	global $session;
	if ($buy !== "cake" && $buy !== "drink") return null;
	$level = (int)$session['user']['level'];
	return array(
		"name"=>(string)get_module_setting($buy."name", "gardenparty"),
		"cost"=>(int)get_module_setting($buy."cost", "gardenparty") * $level,
		"max"=>(int)get_module_setting("max".$buy, "gardenparty"),
		"today"=>(int)get_module_pref($buy == "cake" ? "caketoday" : "drinkstoday", "gardenparty"),
		"emote"=>(string)get_module_setting($buy."emote", "gardenparty"),
		"pref"=>$buy == "cake" ? "caketoday" : "drinkstoday",
	);
}

function gardenparty_context(string $buy, int $cost): string {
	global $session;
	return (string)$session['user']['acctid'].":".$buy.":".$cost;
}

function gardenparty_dohook($hookname, $args) {
	global $session;

	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'gardenparty') {
			$args['file'] = 'assets/gardenparty/scene.webp';
			$args['alt'] = translate_inline("Gardens: Garden Party");
		}
		break;
	case "newday":
		set_module_pref("caketoday",0,"gardenparty");
		set_module_pref("drinkstoday",0,"gardenparty");
		break;
	case "gardens":
		// See if the party is currently running.
		if (gardenparty_running()) {
			output("There's a party going on!  It's a %s!",
					get_module_setting("partytype", "gardenparty"));
			output("%s`0 is here, wearing (of all things) %s, serving food and drinks.`n`n", getsetting('barkeep', '`tCedrik'), get_module_setting("cedrikclothes", "gardenparty"));
			require_once("lib/content_editor.php");
			$buttons = "";
			foreach (array("cake", "drink") as $buy) {
				$item = gardenparty_item($buy);
				if ($item['today'] < $item['max'] && (int)$session['user']['gold'] >= $item['cost']) {
					// 1.1.2: addnav(...,"runmodule.php?module=gardenparty&buy=cake"), a GET that took the gold.
					// One token scope per button: the game keeps a single token per scope, so the second form of a page would
					// otherwise replace the first one's token and the cake button would always be refused.
					$label = full_sanitize(sprintf_translate("%s (%s gold)", $item['name'], $item['cost']));
					$buttons .= resurrection_content_form("runmodule.php?module=gardenparty&buy=".$buy, "gardenparty-".$buy,
							gardenparty_context($buy, $item['cost']), resurrection_presentation('inline-form'))
						. "<button class='".resurrection_button_class()."'>"
						. htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . "</button></form> ";
				}
			}
			if ($buttons !== "") {
				output_notl("`b%s`b`n", translate_inline("Party Treats!"));
				rawoutput($buttons);
				output_notl("`n`n");
			}
		}
		break;
	}
	return $args;
}

function gardenparty_run(){
	global $session;
	require_once("lib/http.php");
	require_once("lib/player_mutation.php");

	// Nothing here to see: the party is over, or the page was asked for without buying anything.
	$buy = (string)httpget("buy");
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if (!gardenparty_running() || !$post || gardenparty_item($buy) === null) {
		redirect("gardens.php");
	}

	$item = gardenparty_item($buy);
	$refusal = "You did not buy anything. Nothing was changed.";
	$way = array("Back to the party", "gardens.php");
	// A press from a page loaded before the day rolled over: the daily counts are already reset, so begin the day first.
	if (resurrection_day_rolled_over()) {
		resurrection_require_post();
		resurrection_refuse_page(409, $refusal, "The Gardens", $refusal, $way);
	}
	resurrection_consume_action("gardenparty-".$buy, gardenparty_context($buy, $item['cost']));
	$cantafford = false;
	try {
		resurrection_player_mutation(function () use ($buy) {
			global $session;
			$uid = (int)$session['user']['acctid'];
			db_query("SELECT modulename,setting FROM ".db_prefix("module_userprefs")." WHERE modulename=? AND userid=? FOR UPDATE",
				true, array("gardenparty", $uid));
			unset($GLOBALS['module_prefs'][$uid]['gardenparty']);
			$item = gardenparty_item($buy);
			if (!gardenparty_running()) throw new DomainException('The party is over.');
			if ($item['today'] >= $item['max']) throw new DomainException('Daily limit reached.');
			if ((int)$session['user']['gold'] < $item['cost']) throw new DomainException('Not enough gold.');
			$session['user']['gold'] = (int)$session['user']['gold'] - $item['cost'];
			set_module_pref($item['pref'], $item['today'] + 1, "gardenparty");
			// injectcommentary() stores the raw text (1.1.2 addslashes()'d it first); a comment is at most 200 characters.
			injectcommentary("gardens", "whispers", ":".mb_substr($item['emote'], 0, 190));
			$buff = array(
				"name"=>"Party Fever",
				"minioncount"=>1,
				"maxbadguydamage"=>0,
				"minbadguydamage"=>0,
				"effectmsg"=>(string)get_module_setting("buff", "gardenparty"),
				"effectnodmgmsg"=>(string)get_module_setting("buff", "gardenparty"),
				"effectfailmsg"=>(string)get_module_setting("buff", "gardenparty"),
				"rounds"=>-1,
				"schema"=>"module-gardenparty",
			);
			apply_buff('gardenparty', $buff);
		});
	} catch (DomainException $error) {
		if ($error->getMessage() !== 'Not enough gold.') {
			resurrection_refuse_page(409, $refusal, "The Gardens", $refusal, $way);
		}
		$cantafford = true;
	}

	if ($cantafford){
		//they probably timed out, and got PK'd.
		//Let's handle it gracefully.
		page_header("%s in %s", getsetting("barkeep", "`tCedrik"), get_module_setting("cedrikclothes", "gardenparty"));
		output("You wander over to where %s`0 is standing in the gardens, and ask to buy %s, but he tells you that you don't have enough gold to buy it.", getsetting("barkeep", "`tCedrik"), $item['name']);
		output("You think it's a little odd that you're being charged for food and drinks at %s, but ignore this, eager to get back to the revelry.", get_module_setting("partytype", "gardenparty"));
		addnav("Back to the party","gardens.php");
		page_footer();
	}else{
		redirect("gardens.php");
	}
}
