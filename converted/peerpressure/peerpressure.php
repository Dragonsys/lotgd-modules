<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

function peerpressure_getmoduleinfo(){
	$info = array(
		"name"=>"Peer Pressure",
		"version"=>"2.0.1",
		"author"=>"`\$Red Yates`0<br>Converted by Eric Baugh",
		"category"=>"Village Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/peerpressure/peerpressure.zip",
		"settings"=>array(
			"Peer Pressure Settings,title",
			"daysfree"=>"Days until player is a potential victim,int|2",
		),
		"prefs"=>array(
			"Peer Pressure Preferences,title",
			"dayspast"=>"Days since user hit level 15,int|0",
		),
	);
	return $info;
}

function peerpressure_victimtest(){
	global $session;
	if ((int)$session['user']['level'] != 15) return 0;
	if ((int)get_module_pref("dayspast", "peerpressure") <
			(int)get_module_setting("daysfree", "peerpressure")) return 0;
	return 100;
}


function peerpressure_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called peerpressure_victimtest(); the collect-events hook
	// below now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("village", "return 100;");
	module_addhook("collect-events");
	module_addhook("newday");
	module_addhook("battle-defeat");
	return true;
}

function peerpressure_uninstall(){
	return true;
}

function peerpressure_dohook($hookname,$args){
	global $session;
	switch($hookname){
	case "newday":
		$dayspast=(int)get_module_pref("dayspast","peerpressure");
		$dayspast++;
		set_module_pref("dayspast",
				((int)$session['user']['level']==15?$dayspast:0),"peerpressure");
		break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'peerpressure' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, peerpressure_victimtest()));
				$changed = true;
			}
		}
		if ($changed) {
			$sum = 0;
			foreach ($args as $event) if (is_array($event)) $sum += $event['rawchance'] ?? 0;
			foreach ($args as $index=>$event) {
				if (!is_array($event)) continue;
				$raw = $event['rawchance'] ?? 0;
				if ($sum == 0) {
					$args[$index]['normchance'] = 0;
				} else {
					$args[$index]['normchance'] = round($raw/$sum*100,3);
					if ($args[$index]['normchance'] > $raw) $args[$index]['normchance'] = $raw;
				}
			}
		}
		break;
	case "battle-defeat":
		// If they have a special inc set for the dragon and they just
		// lost, reset it so they don't keep coming back here!
		// (On Resurrection the event ends before the fight, so this is only a safety net.)
		global $options;
		if ($session['user']['specialinc'] == "module:peerpressure" && is_array($options) && ($options['type'] ?? '') == "dragon") {
			$session['user']['specialinc'] = "";
		}
		break;
	}
	return $args;
}

function peerpressure_runevent($type)
{
	global $session;
	// The event ends on this page: the Dragon's cave (dragon.php) refuses to begin while an event is pending.
	$session['user']['specialinc']="";
	// Only a living level-15 player with no stored fight can be carried to the cave (the cave would refuse anyone
	// else, and after a Dragon kill the player is back at level 1).
	if ((int)$session['user']['level'] < 15 || empty($session['user']['alive']) ||
			(int)$session['user']['hitpoints'] <= 0 || (string)$session['user']['badguy'] !== '') {
		output("`2Wandering the village, going about your business, you notice a few villagers whispering about you, but nobody comes any closer.`0");
		return;
	}
	// For translation reasons, you cannot really substitute in his/her
	// since the gender can change other things
	if ($session['user']['sex']) {
		addnews("`&%s`7 heroically decided to seek out `@The Green Dragon`7 with cheers of encouragement from her peers ringing in her ears.",$session['user']['name']);
	} else {
		addnews("`&%s`7 heroically decided to seek out `@The Green Dragon`7 with cheers of encouragement from his peers ringing in his ears.",$session['user']['name']);
	}
	output("`2Wandering the village, going about your business, you are suddenly surrounded by a group of villagers.");
	output("They wonder why such an experienced adventurer as yourself hasn't slain a dragon yet.");
	output("You mutter some embarrassed excuses but they aren't listening.");
	output("They crowd around you closer, and lift you up on their shoulders.");
	$isforest = 0;
	$vloc = modulehook('validforestloc', array());
	if (!is_array($vloc)) $vloc = array();
	foreach($vloc as $i=>$l) {
		// The game's forest compares the player's location with the keys of this list.
		if ($session['user']['location'] == $i) {
			$isforest = 1;
			break;
		}
	}
	if ($isforest || count($vloc)==0) {
		output("`n`nCheering your name the whole way, they carry you into the forest, and right to the mouth of a cave outside the town!`n`n");
	} else {
		$key = array_rand($vloc);
		output("`n`nCheering your name the whole way, they carry you far into the forest, and right to the mouth of a cave outside the town of %s!`n`n", $key);
		$session['user']['location'] = $key;
	}
	output("Still cheering your name, they put you down and eagerly wait for you to enter and slay that dragon.`n`n");
	output("You know that you'd never live it down if you tried to back out now.");
	output("Swallowing your fear as best you can, you enter the cave.");
	if (is_module_active("dragonplace")) {
		addnav("Enter the cave", "runmodule.php?module=dragonplace&op=cave");
	} else {
		addnav("Enter the cave", "dragon.php?nointro=1");
	}
	checkday(); //increment buffs, newday buffs, and heal... and probably throw people off in general
	apply_buff('peerpressure', array(
		"name"=>"`2Heroic Valor",
		"rounds"=>20,
		"atkmod"=>(1+((int)get_module_pref("dayspast","peerpressure")/100)),
		"defmod"=>(1+((int)get_module_pref("dayspast","peerpressure")/100)),
		"startmsg"=>"`2You fight bravely, considering the pressure you're under.",
		"wearoff"=>"`@The Green Dragon`2 has beaten and burnt the bravery out of you.",
		"schema"=>"module-peerpressure",
		)
	);
}

function peerpressure_run(){
}
