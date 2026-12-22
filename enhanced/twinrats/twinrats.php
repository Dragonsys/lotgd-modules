<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/*Name: The Twin Rats
Author: Eric Baugh
Version: 1.0.2
About: A pair of linked forest events. A small white rat sits by the path and may be petted, fed, kicked or left alone. Later the great black rat, her twin, comes looking and answers in kind, with a blessing for kindness and a curse or a fight for cruelty. The memory lasts until the next dragon kill.
Translation Ready
*/
function twinrats_getmoduleinfo(){
	$info = array(
		"name"=>"The Twin Rats",
		"version"=>"1.0.2",
		"author"=>"Eric Baugh",
		"category"=>"Forest Specials",
		"description"=>"Two linked forest events. In the first a small white rat sits by the path, and the player may pet it, feed it, kick it or walk away. In the second, some time later, the great black rat that guards her comes by and acts on how she was treated: a blessing, some gold or a gem for kindness, a long look for indifference, and for cruelty a hunt, where he forces a fight or curses the player; beating him in the fight settles the grudge. The game remembers the treatment until the player's next dragon kill.",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/enhanced/twinrats/twinrats.zip",
		"settings"=>array(
			"The Twin Rats - Chances,title",
			"whitechance"=>"How likely the white rat is among the forest's special events (0 turns her off; 100 is about as likely as most of the others),int,0,100|25",
			"blackchance"=>"How likely the black rat is among the forest's special events (0 turns him off),int,0,100|25",
			"The Twin Rats - The white rat,title",
			"feedgold"=>"Gold it costs to buy the white rat a meal (0 takes this choice away),int,0,10000|10",
			"feedturns"=>"Forest fights it costs to share your own ration with the white rat (0 takes this choice away),int,0,5|1",
			"The Twin Rats - The black rat's reward,title",
			"rewardgold"=>"Gold in his gift per level of the player (0 for no gold),int,0,500|25",
			"blessrounds"=>"Rounds of fighting his blessing lasts (0 for no blessing),int,0,500|30",
			"blessbonus"=>"Percent his blessing adds to attack and defense,int,0,100|10",
			"The Twin Rats - The black rat's anger,title",
			"escapechance"=>"Chance in percent that a player who runs from him gets away (0 for never),int,0,100|50",
			"curserounds"=>"Rounds of fighting his curse lasts (0 for no curse),int,0,500|30",
			"cursepenalty"=>"Percent his curse takes off attack and defense,int,0,90|15",
			"sootstrength"=>"How hard Soot fights in percent (100 is meant to be a fair fight; 50 is easier and 200 much harder),int,50,200|100",
			"The Twin Rats - News,title",
			"news"=>"Add a line to the daily news when a rat is kicked and when the black rat blesses or curses or fights a player,bool|1",
		),
		"prefs"=>array(
			"The Twin Rats,title",
			"treat"=>"How the player treated the white rat since the last dragon kill (petted or fed or walked or kicked or settled; kept by the module),viewonly|",
			"soot"=>"What the black rat last answered to (kept by the module),viewonly|",
			"hunted"=>"The black rat hunted the player today (kept by the module),viewonly|0",
		),
	);
	return $info;
}

function twinrats_install(){
	// The game accepts only a plain number as an event's chance, so the one forest event is registered with 10. The collect-events
	// hook then gives it the share the settings say, or 0 when neither rat has anything to do with this player.
	module_addeventhook("forest", "return 10;");
	module_addhook("collect-events");
	module_addhook("newday");
	module_addhook("dragonkill");
	module_addhook("battle-victory");
	module_addhook("creatureportrait");
	module_addhook("scene");
	module_addhook("faq-entries");
	return true;
}

function twinrats_uninstall(){
	// The module has no table of its own. The players' preferences and the settings go when it is uninstalled.
	return true;
}

function twinrats_dohook($hookname,$args){
	switch ($hookname) {
	case "collect-events":
		require_once("modules/lib/twinrats.php");
		$args = twinrats_collect_events(is_array($args) ? $args : array());
		break;
	case "newday":
		// A new day, so the black rat may hunt the player again.
		require_once("modules/lib/twinrats.php");
		twinrats_newday();
		break;
	case "dragonkill":
		// The dragon is slain, so both rats forget how the player treated the white one, and the grudge is gone.
		require_once("modules/lib/twinrats.php");
		twinrats_forget();
		break;
	case "battle-victory":
		// The player beat a foe. If it was Soot, the fight settles the grudge.
		require_once("modules/lib/twinrats.php");
		$args = twinrats_battle_victory(is_array($args) ? $args : array());
		break;
	case "creatureportrait":
		// The fight page asks which picture to give a foe that has none of its own. Soot gets a beast's.
		require_once("modules/lib/twinrats.php");
		$args = twinrats_creature_portrait(is_array($args) ? $args : array());
		break;
	case "scene":
		// The event page shows its banner if the picture is there. The module works without it.
		require_once("modules/lib/twinrats.php");
		if (twinrats_scene() && empty($args['file']) && is_file(__DIR__ . '/../assets/twinrats/scene.webp')) {
			$args['file'] = 'assets/twinrats/scene.webp';
			$args['alt'] = translate_inline("The Twin Rats");
		}
		break;
	case "faq-entries":
		// Visitors are asked too, so nothing about the player is read here, only the module's settings. 'page' => true gives the
		// module its own F.A.Q. page (petition.php?op=faqmodules&module=twinrats), titled by 'pagetitle'.
		require_once("modules/lib/twinrats.php");
		$args['entries'] = array_merge(is_array($args['entries'] ?? null) ? $args['entries'] : array(), twinrats_faq_entries());
		$args['page'] = true;
		$args['pagetitle'] = "The Twin Rats: Frequently Asked Questions";
		break;
	}
	return $args;
}

function twinrats_runevent($type, $link = false){
	// $type is "forest". $link is the address the game runs the event under, and it ends in "?" or "&".
	require_once("modules/lib/twinrats.php");
	if (!is_string($link) || $link === '') $link = "forest.php?";
	twinrats_event((string)$type, $link);
}
