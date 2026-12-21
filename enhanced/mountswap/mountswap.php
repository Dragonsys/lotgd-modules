<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: The Mount Swap
Author: Eric Baugh
Version: 1.0.0
About: A special event for the forest and the roads: a weary stranger offers to swap a mount hidden under a blanket for the
player's own, sight unseen. The mounts he may offer are the ones the staff flag in the Mount Editor.
Translation Ready
*/
function mountswap_getmoduleinfo(){
	$info = array(
		"name"=>"The Mount Swap",
		"version"=>"1.0.0",
		"author"=>"Eric Baugh",
		"category"=>"Forest Specials",
		"description"=>"A forest and travel special event. A weary stranger leading a mount hidden under a blanket offers to swap it for the player's own, sight unseen: a pure gamble, with no gold or gems changing hands. He picks at random among the mounts the staff have flagged swappable in the Mount Editor, and only stops for a player who has a mount and for whom at least one other mount is flagged.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/mountswap/mountswap.zip",
		"settings"=>array(
			"The Mount Swap - Chances,title",
			"forestchance"=>"Chance of the stranger among the forest's special events (0 turns it off; 100 is as likely as most of them),int,0,100|25",
			"travelchance"=>"Chance of the stranger among the special events on the roads between villages (0 turns it off),int,0,100|25",
			"The Mount Swap - Rules,title",
			"reveal"=>"When a player declines the swap the stranger shows what was under the blanket,bool|1",
			"respectdk"=>"A swap never gives a mount that needs more dragon kills than the player has,bool|1",
		),
		"prefs-mounts"=>array(
			"The Mount Swap,title",
			"swappable"=>"The stranger may have this mount under his blanket (a swap can give it to a player),bool|0",
		),
	);
	return $info;
}

function mountswap_install(){
	// The two events carry the chances 10 and 20 only to be told apart: the chance that counts is the setting forestchance or
	// travelchance, which the collect-events hook applies (the game takes only a plain number here).
	module_addeventhook("forest", "return 10;");
	module_addeventhook("travel", "return 20;");
	module_addhook("collect-events");
	module_addhook("mountfeatures");
	module_addhook("scene");
	module_addhook("faq-entries");
	return true;
}

function mountswap_uninstall(){
	// The module keeps no table of its own. The mounts' swappable preferences and the settings go with the module.
	return true;
}

function mountswap_dohook($hookname,$args){
	switch ($hookname) {
	case "collect-events":
		require_once("modules/lib/mountswap.php");
		$args = mountswap_collect_events(is_array($args) ? $args : array());
		break;
	case "mountfeatures":
		// The Mount Editor's list shows whether a mount is one the stranger may have.
		$flag = get_module_objpref("mounts", (int)($args['id'] ?? 0), "swappable", "mountswap");
		$args['features']['Swappable'] = translate_inline((int)$flag === 1 ? "Yes" : "No");
		break;
	case "scene":
		// The event's page shows its banner when the picture is there; the module works without it.
		require_once("modules/lib/mountswap.php");
		if (mountswap_scene() && empty($args['file']) && is_file(__DIR__ . '/../assets/mountswap/scene.webp')) {
			$args['file'] = 'assets/mountswap/scene.webp';
			$args['alt'] = translate_inline("The Mount Swap");
		}
		break;
	case "faq-entries":
		// Asked for visitors too: nothing per player is read here, only the module's settings. 'page' => true gives the module
		// its own F.A.Q. page (petition.php?op=faqmodules&module=mountswap), titled by 'pagetitle'.
		require_once("modules/lib/mountswap.php");
		$args['entries'] = array_merge(is_array($args['entries'] ?? null) ? $args['entries'] : array(), mountswap_faq_entries());
		$args['page'] = true;
		$args['pagetitle'] = "The Mount Swap: Frequently Asked Questions";
		break;
	}
	return $args;
}

function mountswap_runevent($type, $link = false){
	// $type is "forest" or "travel"; $link is the address the game runs the event under (it ends in "?" or "&").
	require_once("modules/lib/mountswap.php");
	if (!is_string($link) || $link === '') $link = "forest.php?";
	mountswap_event((string)$type, $link);
}
