<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// addnews ready
// translator ready
// mail ready
/* Village Klutz ver 1.0 12th Sept 2004 => SaucyWench -at- gmail -dot- com */

function klutz_getmoduleinfo(){
    $info = array(
        "name"=>"Village Klutz",
        "version"=>"2.0.1",
        "author"=>"Shannon Brown<br>Converted by Eric Baugh",
        "category"=>"Village Specials",
        "download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/klutz/klutz.zip",
		"prefs"=>array(
			"Klutz User Preferences,title",
			"gotgem"=>"Has player received a gem today?,bool|0",
		),
    );
    return $info;
}

// The chance 1.1.2 gave the event: max(1, (200 - dragon kills) / 2), so 100 for a new player.
function klutz_chance(){
	global $session;
	return max(1, (200 - (int)$session['user']['dragonkills'])/2);
}

function klutz_install(){
	module_addhook("newday");
	// Resurrection accepts only a plain event chance. 1.1.2 computed the chance from the player's dragon kills; the
	// collect-events hook below gives the event that chance on every draw (100 is the chance of a new player).
	module_addhook("collect-events");
	module_addeventhook("village","return 100;");
    return true;
}

function klutz_uninstall(){
    return true;
}

function klutz_dohook($hookname,$args){
    global $session;
	switch($hookname){
    case "newday":
		set_module_pref("gotgem",0,"klutz");
		break;
	case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. A blocked event (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'klutz' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = klutz_chance();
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
    }
	return $args;
}

function klutz_runevent($type) {
    global $session;
	output("`7While you're minding your own business, a lady plows headlong into you.`n`n");
	output("`&\"Oh! Oh, I'm terribly sorry! I mustn't have been watching where I was going...\"`n`n");
	output("`7She scrambles on the ground, trying to collect all the things she has dropped.");
	output("You help her gather her belongings.`n`n");
	output("`^She is most grateful for your help!`n`n");
	if ((int)get_module_pref("gotgem","klutz") == 0 && e_rand(1, 4) == 1) {
		output("`7As a thank you, she hands you a `5gem`7!");
		$session['user']['gems']++;
		set_module_pref("gotgem", 1, "klutz");
	}
}

function klutz_run(){
}
