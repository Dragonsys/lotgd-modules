<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: The Rune Stones
Author: Eric Baugh
Version: 1.0.0
About: Twenty unique rune stones lie in a spring that players find in the forest and on the roads. A player holds one at a time and gets a small gift from it on every new day; two of the stones are cursed. A Hall of Fame page lists the stones and their holders.
Translation Ready
*/
function runestones_getmoduleinfo(){
	$info = array(
		"name"=>"The Rune Stones",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Forest Specials",
		"description"=>"Twenty unique rune stones lie in a spring that players find as a forest and travel special event. Each stone belongs to one player at a time and gives its holder a small gift on every new day (an extra fight, gold, a gem, a buff and so on); a player holds only one, and taking another puts the first back. Two of the stones are cursed and cost their holder something each day until the curse runs out or is paid off at the spring. A stone goes back to the spring when its holder is deleted, stays away too long or kills the Green Dragon. A Hall of Fame page lists the twenty stones and who holds them.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/runestones/runestones.zip",
		"settings"=>array(
			"The Rune Stones - Chances,title",
			"forestchance"=>"Chance of the spring among the forest's special events (0 turns it off; 100 is as likely as most of them),int,0,100|25",
			"travelchance"=>"Chance of the spring among the special events on the roads between villages (0 turns it off),int,0,100|25",
			"perday"=>"Times a player can find the spring in one new day (0 for no limit),int,0,20|1",
			"The Rune Stones - Rules,title",
			"idledays"=>"Days a player may stay away before the stone goes back to the spring (0 never),int,0,3650|30",
			"dkreturn"=>"A stone goes back to the spring when its holder kills the Green Dragon,bool|1",
			"cursedays"=>"New days a cursed stone stays with its holder before it goes back to the spring (0 for no end),int,0,365|5",
			"curseprice"=>"Gold for each level that casts a cursed stone back into the spring at once (0 so it cannot be bought off),int,0,10000|25",
			"giftstrength"=>"How strong the gifts are, in percent (100 is the normal amount, 0 turns the gifts off),int,0,300|100",
			"cursestrength"=>"How strong the curses are, in percent (100 is the normal amount, 0 turns the curses off),int,0,300|100",
			"warncursed"=>"The spring warns a finder before they take a stone that it is cursed,bool|0",
			"The Rune Stones - News,title",
			"news"=>"Add a line to the daily news when a stone is taken or a cursed stone is cast back,bool|1",
		),
		"prefs"=>array(
			"The Rune Stones,title",
			"days"=>"New days the player has held the current stone (kept by the module),viewonly|0",
			"finds"=>"Times the player has found the spring in this new day (kept by the module),viewonly|0",
		),
	);
	return $info;
}

function runestones_install(){
	// The two events carry the chances 10 and 20 only to be told apart: the chance that counts is the setting forestchance or
	// travelchance, which the collect-events hook applies (the game takes only a plain number here).
	module_addeventhook("forest", "return 10;");
	module_addeventhook("travel", "return 20;");
	module_addhook("collect-events");
	module_addhook("newday");
	module_addhook("newday-runonce");
	module_addhook("dragonkill");
	module_addhook("delete_character");
	module_addhook("game-reset");
	module_addhook("footer-hof");
	module_addhook("charstats");
	module_addhook("biostat");
	module_addhook("scene");
	module_addhook("faq-entries");
	// One row for each stone, with no holder. The game keeps these in the object preferences of the module, so no table is needed.
	require_once("modules/lib/runestones.php");
	runestones_ensure_rows();
	return true;
}

function runestones_uninstall(){
	// The module keeps no table of its own. The stones' rows, the settings and the players' preferences go with the module.
	return true;
}

function runestones_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "collect-events":
		require_once("modules/lib/runestones.php");
		$args = runestones_collect_events(is_array($args) ? $args : array());
		break;
	case "newday":
		require_once("modules/lib/runestones.php");
		$args = runestones_newday(is_array($args) ? $args : array());
		break;
	case "newday-runonce":
		// The daily maintenance: stones whose holder is gone or idle go back to the spring, even when nobody looks at them.
		require_once("modules/lib/runestones.php");
		runestones_sweep();
		break;
	case "dragonkill":
		require_once("modules/lib/runestones.php");
		runestones_dragonkill();
		break;
	case "delete_character":
		// The stone of a deleted character goes back to the spring (the account row is still there while the hook runs).
		require_once("modules/lib/runestones.php");
		runestones_release_player((int)($args['acctid'] ?? 0));
		break;
	case "game-reset":
		require_once("modules/lib/runestones.php");
		runestones_release_all();
		break;
	case "footer-hof":
		addnav("Warrior Rankings");
		addnav("The Rune Stones", "runmodule.php?module=runestones");
		break;
	case "charstats":
		if (empty($session['user']['loggedin']) || empty($session['user']['acctid'])) break;
		require_once("modules/lib/runestones.php");
		$label = runestones_held_label((int)$session['user']['acctid']);
		if ($label !== '') setcharstat("Equipment Info", "Rune Stone", $label);
		break;
	case "biostat":
		$target = (int)($args['acctid'] ?? 0);
		if ($target < 1) break;
		require_once("modules/lib/runestones.php");
		$label = runestones_held_label($target);
		if ($label !== '') output("`^Rune stone: `@%s`0`n", $label);
		break;
	case "scene":
		// The spring's page and the Hall of Fame page show the banner when the picture is there; the module works without it.
		require_once("modules/lib/runestones.php");
		$page = ($args['script'] ?? '') === 'runmodule.php' && ($_GET['module'] ?? '') === 'runestones';
		if (($page || runestones_scene()) && empty($args['file']) && is_file(__DIR__ . '/../assets/runestones/scene.webp')) {
			$args['file'] = 'assets/runestones/scene.webp';
			$args['alt'] = translate_inline("The Rune Stones");
		}
		break;
	case "faq-entries":
		// Asked for visitors too: nothing per player is read here, only the module's settings. 'page' => true gives the module
		// its own F.A.Q. page (petition.php?op=faqmodules&module=runestones), titled by 'pagetitle'.
		require_once("modules/lib/runestones.php");
		$args['entries'] = array_merge(is_array($args['entries'] ?? null) ? $args['entries'] : array(), runestones_faq_entries());
		$args['page'] = true;
		$args['pagetitle'] = "The Rune Stones: Frequently Asked Questions";
		break;
	}
	return $args;
}

function runestones_runevent($type, $link = false){
	// $type is "forest" or "travel"; $link is the address the game runs the event under (it ends in "?" or "&").
	require_once("modules/lib/runestones.php");
	if (!is_string($link) || $link === '') $link = "forest.php?";
	runestones_event((string)$type, $link);
}

function runestones_run(){
	require_once("modules/lib/runestones.php");
	runestones_page();
}
