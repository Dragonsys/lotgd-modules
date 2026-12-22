<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: The Dragon Hunts
Author: Eric Baugh
Version: 1.0.1
About: A warrior who stays at level 15 and keeps away from the Green Dragon is warned, then hunted: signs of the dragon show in the village and the forest, and in the end it swoops down and carries the warrior to its cave.
Translation Ready
*/
function dragonhunt_getmoduleinfo(){
	$info = array(
		"name"=>"The Dragon Hunts",
		"version"=>"1.0.1",
		"author"=>"Eric Baugh",
		"category"=>"Forest Specials",
		"description"=>"Players who stay at level 15 without facing the Green Dragon are pushed into it. After a grace period the dragon shows signs of itself in the village and the forest (a vast shadow, scorched fields, rumours, burned farms), and when the signs are over a forest or travel special event has it swoop down and carry the player to its cave, where the normal Green Dragon fight begins and cannot be fled.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/dragonhunt/dragonhunt.zip",
		"settings"=>array(
			"The Dragon Hunts - Timing,title",
			"gracedays"=>"New days at level 15 without facing the Green Dragon before the first sign,int,0,365|3",
			"warndays"=>"New days the signs last before the dragon starts to hunt (0 for no signs),int,0,60|5",
			"The Dragon Hunts - The swoop,title",
			"swoopchance"=>"Percent of the forest's and the road's special events that become the dragon's swoop once the signs are over (0 for never),int,0,100|30",
			"The Dragon Hunts - News,title",
			"news"=>"Add a line to the daily news for each sign and for the swoop,bool|1",
		),
		"prefs"=>array(
			"The Dragon Hunts,title",
			"days"=>"New days at level 15 without facing the Green Dragon (kept by the module),viewonly|0",
			"swoops"=>"Times the dragon has carried the player off (kept by the module),viewonly|0",
		),
	);
	return $info;
}

function dragonhunt_install(){
	module_addhook("newday");
	module_addhook("buffdragon");
	module_addhook("dragonkill");
	module_addhook("village-desc");
	module_addhook("forest-desc");
	module_addhook("scene");
	module_addhook("faq-entries");
	// Resurrection takes only a plain number as an event chance, so both events are registered with 100. The
	// collect-events hook then gives the swoop the share from the setting, and only for a player the dragon is hunting.
	// The hook runs late (priority 90; the default is 50), so a share another module worked out earlier is scaled in
	// proportion and the swoop keeps the percentage from the setting.
	module_addhook_priority("collect-events", 90);
	module_addeventhook("forest", "return 100;");
	module_addeventhook("travel", "return 100;");
	return true;
}

function dragonhunt_uninstall(){
	// The module keeps no table: its settings and the players' preferences go with it.
	return true;
}

/** Set while the swoop is shown, so the scene hook can name the banner. */
function dragonhunt_event_shown(?bool $set = null): bool {
	static $shown = false;
	if ($set !== null) $shown = $set;
	return $shown;
}

function dragonhunt_dohook($hookname,$args){
	switch ($hookname) {
	case "newday":
		require_once("modules/lib/dragonhunt.php");
		$args = dragonhunt_newday(is_array($args) ? $args : array());
		break;
	case "buffdragon":
	case "dragonkill":
		// The fight with the dragon has started (buffdragon) or been won (dragonkill). Either way the player has faced it, so the count starts again.
		require_once("modules/lib/dragonhunt.php");
		dragonhunt_reset();
		break;
	case "village-desc":
		require_once("modules/lib/dragonhunt.php");
		dragonhunt_show_signs("village");
		break;
	case "forest-desc":
		require_once("modules/lib/dragonhunt.php");
		dragonhunt_show_signs("forest");
		break;
	case "collect-events":
		require_once("modules/lib/dragonhunt.php");
		if (dragonhunt_event_type() !== "") $args = dragonhunt_share_events($args, dragonhunt_swoop_ready() ? dragonhunt_chance() : 0);
		break;
	case "scene":
		// The swoop shows its banner when the picture is there; the module works without it.
		if (dragonhunt_event_shown() && empty($args['file']) && is_file(__DIR__ . '/../assets/dragonhunt/scene.webp')) {
			$args['file'] = 'assets/dragonhunt/scene.webp';
			$args['alt'] = translate_inline("The Dragon Hunts");
		}
		break;
	case "faq-entries":
		// Asked for visitors too: nothing per player is read here, only the module's settings. 'page' => true gives the module
		// its own F.A.Q. page (petition.php?op=faqmodules&module=dragonhunt), titled by 'pagetitle'.
		require_once("modules/lib/dragonhunt.php");
		$args['entries'] = array_merge(is_array($args['entries'] ?? null) ? $args['entries'] : array(), dragonhunt_faq_entries());
		$args['page'] = true;
		$args['pagetitle'] = "The Dragon Hunts: Frequently Asked Questions";
		break;
	}
	return $args;
}

/**
 * The swoop, shown as a forest or travel special event to a player the dragon is hunting. It never touches the player's
 * gold, gems or fights. It records the swoop and shows one link to the game's own Green Dragon page, which runs the fight.
 */
function dragonhunt_runevent($type, $link = "forest.php?"){
	require_once("modules/lib/dragonhunt.php");
	if (!dragonhunt_swoop_ready()) {
		// The player is no longer hunted (the event was drawn, then things changed), so show a harmless line and no link.
		output("`7A vast shadow slides over you and is gone. You look up, but the sky is empty.`n");
		return;
	}
	dragonhunt_event_shown(true);
	dragonhunt_swoop($type === "travel" ? "travel" : "forest");
	addnav("E?Enter the cave", "dragon.php?nointro=1");
}
