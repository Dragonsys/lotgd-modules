<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: The Wishing Fountain
Author: Eric Baugh
Version: 1.0.2
About: A special event for the forest and the roads: the player finds a wishing fountain and may make a wish, one per game day or one every few game days as the staff set, for power, speed, experience or wealth, with up to three gems thrown in first to improve the odds. The wish can go well or badly.
Translation Ready
*/
function fountain_getmoduleinfo(){
	$info = array(
		"name"=>"The Wishing Fountain",
		"version"=>"1.0.2",
		"author"=>"Eric Baugh",
		"category"=>"Forest Specials",
		"description"=>"A forest and travel special event. The player finds an old wishing fountain and may make a wish (one per game day, or one every few game days as the staff set): for power (a fighting buff), speed (forest fights), experience or wealth (gold). Throwing in one, two or three gems first makes a good result likelier and a bad one rarer, but nothing is ever certain. The rewards and the penalties grow with the player's level. A player who has wished is not offered the fountain again until the set number of new game days has passed.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/fountain/fountain.zip",
		"settings"=>array(
			"The Wishing Fountain - Chances,title",
			"forestchance"=>"Chance of the fountain among the forest's special events (0 turns it off; 100 makes it as likely as most other events),int,0,100|25",
			"travelchance"=>"Chance of the fountain among the special events on the roads between villages (0 turns it off),int,0,100|25",
			"The Wishing Fountain - Rules,title",
			"waitdays"=>"Game days between wishes (1 means one wish per game day; after a wish the player must wait this many new game days before wishing again),range,1,30,1|1",
			"gemshift"=>"Percentage points each gem thrown in moves from a bad result to a good one (0 makes gems useless; 8 is the tested balance),int,0,15|8",
			"news"=>"Add a line to the daily news when a wish is granted in full,bool|1",
		),
		"prefs"=>array(
			"The Wishing Fountain,title",
			"wait"=>"New game days the player must still wait before the next wish (a wish sets it and each new day counts it down; set it to 0 to allow another wish),int|0",
		),
	);
	return $info;
}

function fountain_install(){
	// The game takes only a plain number here, so the two events carry the chances 10 and 20 just to tell them apart. The
	// chance that counts comes from the setting forestchance or travelchance, which the collect-events hook applies.
	module_addeventhook("forest", "return 10;");
	module_addeventhook("travel", "return 20;");
	module_addhook("collect-events");
	module_addhook("newday");
	module_addhook("scene");
	module_addhook("faq-entries");
	return true;
}

function fountain_uninstall(){
	// The module keeps no table of its own. The players' preference and the settings go with the module.
	return true;
}

function fountain_dohook($hookname,$args){
	switch ($hookname) {
	case "collect-events":
		require_once("modules/lib/fountain.php");
		$args = fountain_collect_events(is_array($args) ? $args : array());
		break;
	case "newday":
		// Each new day counts down the days the player must wait before the next wish (Ramius's resurrection is no new day).
		require_once("modules/lib/fountain.php");
		$args = fountain_newday(is_array($args) ? $args : array());
		break;
	case "scene":
		// The event's page shows its banner when the picture is there; the module works without it.
		require_once("modules/lib/fountain.php");
		if (fountain_scene() && empty($args['file']) && is_file(__DIR__ . '/../assets/fountain/scene.webp')) {
			$args['file'] = 'assets/fountain/scene.webp';
			$args['alt'] = translate_inline("The Wishing Fountain");
		}
		break;
	case "faq-entries":
		// Asked for visitors too: nothing per player is read here, only the module's settings. 'page' => true gives the module
		// its own F.A.Q. page (petition.php?op=faqmodules&module=fountain), titled by 'pagetitle'.
		require_once("modules/lib/fountain.php");
		$args['entries'] = array_merge(is_array($args['entries'] ?? null) ? $args['entries'] : array(), fountain_faq_entries());
		$args['page'] = true;
		$args['pagetitle'] = "The Wishing Fountain: Frequently Asked Questions";
		break;
	}
	return $args;
}

function fountain_runevent($type, $link = false){
	// $type is "forest" or "travel"; $link is the address the game runs the event under (it ends in "?" or "&").
	require_once("modules/lib/fountain.php");
	if (!is_string($link) || $link === '') $link = "forest.php?";
	fountain_event($link);
}
