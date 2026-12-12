<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// mail ready
// translator ready

function dragonattack_getmoduleinfo(){
	$info = array(
		"name"=>"The Dragon Attacks",
		"version"=>"2.0.1",
		"author"=>"JT Traub<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/dragonattack/dragonattack.zip",
		"settings"=>array(
			"Dragon Attack Settings,title",
			"daysfree"=>"Days until player is a potential victim,int|2",
		),
		"prefs"=>array(
			"Dragon Attack Preferences,title",
			"dayspast"=>"Days since user hit level 15,int|0",
		),
	);
	return $info;
}

function dragonattack_victimtest() {
	global $session;
	if ((int)$session['user']['level'] < 15) return 0;
	if ((int)get_module_pref("dayspast", "dragonattack") <
			(int)get_module_setting("daysfree", "dragonattack")) return 0;
	return 100;
}

function dragonattack_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called dragonattack_victimtest(); the collect-events hook
	// below now gives the event that same chance (0 or 100) on every draw.
	module_addeventhook("forest", "return 100;");
	// Travel events belong to the Cities module, which Resurrection does not have: this one never fires (harmless).
	module_addeventhook("travel", "return 100;");
	module_addhook("collect-events");
	module_addhook("newday");
	module_addhook("battle-defeat");
	return true;
}

function dragonattack_uninstall(){
	return true;
}

function dragonattack_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
	case "newday":
		$dayspast=(int)get_module_pref("dayspast","dragonattack");
		$dayspast++;
		set_module_pref("dayspast",
				((int)$session['user']['level']==15?$dayspast:0),"dragonattack");
		break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'dragonattack' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, dragonattack_victimtest()));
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
		if ($session['user']['specialinc'] == "module:dragonattack" && is_array($options) && ($options['type'] ?? '') == "dragon") {
			$session['user']['specialinc'] = "";
		}
		break;
	}
	return $args;
}

function dragonattack_runevent($type)
{
	global $session;
	// The event ends on this page: the Dragon's cave (dragon.php) refuses to begin while an event is pending.
	$session['user']['specialinc']="";
	// Only a living level-15 player with no stored fight can be carried off (the cave would refuse anyone else, and
	// after a Dragon kill the player is back at level 1).
	if ((int)$session['user']['level'] < 15 || empty($session['user']['alive']) ||
			(int)$session['user']['hitpoints'] <= 0 || (string)$session['user']['badguy'] !== '') {
		output("`2A loud roar echoes from somewhere far overhead, but whatever made it does not come any closer.`0");
		return;
	}
	output("`2A loud roar from overhead causes you to look up.");
	output("You are utterly astounded to see a very large, very angry `@Green Dragon`2 winging right toward you!`n`n");
	output("You quickly look around for a place to hide, but the dragon was wily enough to have caught you in a relatively large clearing and you have no way of getting back to the trees in time.`n`n");
	output("You have a brief moment to wonder if perhaps you shouldn't have boasted so much about your prowess before the dragon swoops down and snags you in its talons with a deafening roar.`n`n");
	output("Moments later, it drops you unceremoniously to the ground inside the entrance of its cave, blocking your way out and starts advancing toward you with drool falling from its gaping jaws.`n`n");
	addnav("Attack the Dragon", "dragon.php?nointro=1");
}

function dragonattack_run(){
}
