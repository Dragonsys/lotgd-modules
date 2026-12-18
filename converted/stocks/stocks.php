<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

require_once("lib/http.php");

function stocks_getmoduleinfo(){
	$info = array(
		"name"=>"Village Stocks",
		"author"=>"Eric Stevens<br>Converted by Eric Baugh",
		"version"=>"2.1.0",
		"category"=>"Village",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/stocks/stocks.zip",
		"settings"=>array(
			"Village Stocks Settings,title",
			"victim"=>"Who is in the stocks? (account id)|",
		),
	);
	return $info;
}

function stocks_install(){
	module_addhook("village-desc");
	module_addhook("dragonkill");
	module_addhook("namechange");
	module_addhook("scene");
	return true;
}

function stocks_uninstall(){
	debug("Uninstalling module.");
	return true;
}

/** The victim's name as stored, or "" when the account is gone. */
function stocks_victimname(int $victim): string {
	$result = db_query_cached("SELECT name FROM " . db_prefix("accounts") . " WHERE acctid=?", "stocks", 900, array($victim));
	$row = db_fetch_assoc($result);
	return (string)($row['name'] ?? '');
}

/** The "Examine Stocks" button: examining changes who is in the stocks, so it is a POST with a one-use token. */
function stocks_button(): string {
	require_once("lib/content_editor.php");
	return resurrection_content_form("runmodule.php?module=stocks&op=examine", "stocks",
			stocks_context(), resurrection_presentation('inline-form'))
		. "<button class='".resurrection_button_class()."'>"
		. htmlspecialchars(translate_inline("Examine Stocks"), ENT_QUOTES, 'UTF-8') . "</button></form>";
}

function stocks_context(): string {
	global $session;
	return (string)$session['user']['acctid'].":examine";
}

function stocks_dohook($hookname, $args) {
	global $session;
	// The setting is "" while nobody is in the stocks; "" is not 0 on PHP 8, so read it as a whole number.
	$stocks = (int)get_module_setting("victim", "stocks");
	$capital = getsetting("villagename", LOCATION_FIELDS);

	switch($hookname){
	case "scene":
		if ($args['script'] === 'runmodule.php' && ($_GET['module'] ?? '') === 'stocks') {
			$args['file'] = 'assets/stocks/scene.webp';
			$args['alt'] = translate_inline("Village: Village Stocks");
		}
		break;
	case "village-desc":
		if ($session['user']['location']!=$capital) break;
		if ($stocks == 0) {
			output("`n`@Next to the stables is an empty set of stocks.");
			output_notl(" [");
			rawoutput(stocks_button());
			output_notl("]`0`n");
		} elseif ($stocks == (int)$session['user']['acctid']) {
			output("`n`@You are now stuck in the stocks!  All around you, people gape and stare. Small children climb on your back, waving wooden swords, and declaring you to be the slain dragon, with them the victor.  This really grates you because you know you could totally take any one of these kids!  Nearby, artists are drawing caricatures of paying patrons pretending to throw various vegetables at you.`0`n");
		} else {
			output("`n`@Next to the stables is a set of stocks in which `&%s`@ seems to have become stuck!",stocks_victimname($stocks));
			output_notl(" [");
			rawoutput(stocks_button());
			output_notl("]`0`n");
		}
		break;
	case "dragonkill":
	case "namechange":
		if ($stocks == (int)$session['user']['acctid']) {
			invalidatedatacache("stocks");
		}
		break;
	}
	return $args;
}

function stocks_run(){
	global $session;
	require_once("lib/villagenav.php");
	require_once("lib/player_mutation.php");

	// 1.1.2 handled village.php?op=stocks inside the village description, on a GET. Examining the stocks changes who is
	// in them, so it is now a POST to this page; a GET (a reload, a kept page) just goes back to the village.
	$post = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');
	if (!$post || httpget("op") !== "examine" || !$session['user']['alive']
			|| $session['user']['location'] != getsetting("villagename", LOCATION_FIELDS)) {
		redirect("village.php");
	}
	resurrection_consume_action("stocks", stocks_context());

	$stocks = (int)get_module_setting("victim", "stocks");
	page_header("The Stocks");
	if ($stocks == 0) {
		output("`n`^You head over to examine the stocks, and wondering how they work, you place your head and hands in the notches for them when SNAP, they clap shut, trapping you inside!`0`n");
		modulehook("stocksenter");
	} elseif ($stocks != (int)$session['user']['acctid']) {
		output("`n`^You head over to examine the stocks, and out of compassion, you help %s`^ out of the stocks.  ",stocks_victimname($stocks));
		output("Wondering how they got in there in the first place, you place your own head and hands in them when SNAP, they clap shut, trapping you inside! `0`n");
		modulehook("stocksenter");
	} else {
		output("`n`@You are already stuck in the stocks!`0`n");
	}
	set_module_setting("victim", (int)$session['user']['acctid'], "stocks");
	invalidatedatacache("stocks");
	villagenav();
	page_footer();
}
