<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready

function drunkard_getmoduleinfo(){
	$info = array(
		"name"=>"Drunkard",
		"version"=>"2.0.1",
		"author"=>"JT Traub, with mods suggested by Jason Still<br>Converted by Eric Baugh",
		"category"=>"Inn Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/drunkard/drunkard.zip",
		"settings"=>array(
			"Drunkard Event Settings,title",
			"spillchance"=>"Chance that the drunk spills beer on you.,range,0,100,1|30",
			"maxseen"=>"How many times per day (0 unlimited),int|2"
		),
		"prefs"=>array(
			"Drunkard User Preferences,title",
			"seen"=>"How many times has the drunkard been seen?,int|0"
		),
	);
	return $info;
}

/** The chance of the event for this player: 100 until the drunk has been met maxseen times today (0 means no limit). */
function drunkard_chance() {
	$maxseen = (int)get_module_setting("maxseen", "drunkard");
	if ($maxseen <= 0 || (int)get_module_pref("seen", "drunkard") < $maxseen)
		return 100;
	return 0;
}

function drunkard_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called drunkard_chance(); the collect-events hook below
	// gives the event that same chance on every draw.
	module_addeventhook("inn", "return 100;");
	module_addhook("collect-events");
	module_addhook("newday");
	return true;
}

function drunkard_uninstall(){
	return true;
}

function drunkard_dohook($hookname,$args){
	switch ($hookname) {
	case "newday":
		set_module_pref("seen", 0, "drunkard");
		break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'drunkard' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = min(100, max(0, drunkard_chance()));
				$changed = true;
			}
		}
		if ($changed) {
			$sum = 0;
			foreach ($args as $event) $sum += is_array($event) ? ($event['rawchance'] ?? 0) : 0;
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
	}
	return $args;
}

function drunkard_runevent($type)
{
	global $session;

	require_once("lib/partner.php");
	$partner = get_partner();

	$chance = (int)get_module_setting("spillchance", "drunkard");
	$roll = e_rand(1, 100);
	$seen = (int)get_module_pref("seen", "drunkard");
	set_module_pref("seen", $seen+1, "drunkard");
	output("`5A very drunk patron stumbles into you as you make your way across the crowded room.`n`n");
	// 1.1.2 tested "<": a setting of 100 spilled 99 times in 100, and the player's 1 point lower than the setting said.
	if ($roll <= $chance) {
		// He spills on you
		output("`5He is carrying a nearly full glass of ale.");
		output("As he collides with you, it spills all over your nearly clean clothes!");
		output("As you look up, you notice %s`5 watching you and become acutely embarrassed.", $partner);
		output("You notice %s`5 is trying to keep from laughing out loud at your mishap.",$partner);
		output("`n`n`&You `\$lose 1`& charm point.");
		if ((int)$session['user']['charm'] > 0)
			$session['user']['charm'] = (int)$session['user']['charm'] - 1;
	} else {
		// You're safe
		output("`5Fortunately his glass was already empty.");
		output("You escort him over to a chair where he can sit without running into everyone else.");
		output("As you stand up, you catch %s's`5 eye and receive a big smile for your kindness.",$partner);
		output("`n`n`&You gain `^1`& charm.");
		$session['user']['charm'] = (int)$session['user']['charm'] + 1;
	}
}

function drunkard_run(){
}
