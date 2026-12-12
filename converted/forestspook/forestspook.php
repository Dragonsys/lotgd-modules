<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
/**************
Name: Forest Spook
Author: Eth - ethstavern(at)gmail(dot)com
Version: 1.0
Release Date: 03-07-2005
Rerelease Date: 12-24-2005 (for 1.0.x)
About: Encounter a ghost in the forest. Exciting.
Translation compatible.
*****************/
require_once("lib/villagenav.php");
function forestspook_getmoduleinfo(){
	$info = array(
		"name"=>"Forest Spook",
		"version"=>"2.0.1",
		"author"=>"Eth<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/forestspook/forestspook.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Eth/",
		"settings"=>array(
			"Forest Spook - Main,title",
			"spookchance"=>"Chance of encountering spook?,range,0,100,5|50",
		),
		"prefs"=>array(
			"seenspook"=>"Seen spook yet?,bool|0"
		),
	);
	return $info;
}
function forestspook_install(){
	// Resurrection accepts only a plain event chance. 1.1.2 called forestspook_test(); the collect-events hook
	// below now gives the event that same chance (the setting, or 0 once met today) on every draw.
	module_addeventhook("forest", "return 50;");
	module_addhook("newday");
	module_addhook("collect-events");
	return true;
}
function forestspook_uninstall(){
	return true;
}
function forestspook_test(){
	global $session;
	$chance = (int)get_module_setting("spookchance","forestspook");
	if ((int)get_module_pref("seenspook","forestspook") == 1) return 0;
	return $chance;
}
function forestspook_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "newday":
		// 1.1.2 checked a setting "spookencounter" that the module never declares; it read as empty, so the reset
		// always happened. It now happens without that check.
		set_module_pref("seenspook",0,"forestspook");
		break;
		case "collect-events":
		// Give this event the chance 1.1.2's computed event chance gave it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'forestspook' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, forestspook_test()));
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
function forestspook_runevent($type){
	global $session;
	$op = httpget('op');
	$from = "forest.php?";
	$session['user']['specialinc'] = "module:forestspook";
	output("`n");
	switch($type){
		case "forest":
		if ($op=="" || $op=="search"){
			output("`2You suddenly stop in midstep as you see the nebulous form of a ghost approaching you!");
			output(" `2Teeth chattering and hair standing up on the back of your neck, you quickly try to think of what to do.`n`n");
			addnav("Yell Boo!",$from."op=boo");
			addnav("Run Away!",$from."op=runaway");
		}else if ($op=="boo"){
			set_module_pref("seenspook",1,"forestspook");
			output("`2Using all the strength you have, you scream `3\"BOO\" `2at the ghost as it draws closer.`n`n");
			switch(e_rand(1,15)){
				case 1:
				case 2:
				case 3:
				output("`3The ghost pauses a moment and stares at you in confusion.");
				output(" `3After a minute, it simply floats away.`n`n");
				$session['user']['specialinc'] = "";
				break;
				case 4:
				case 5:
				case 6:
				output("`3Noticing the ghost is unfazed, you decide your best course of action would be to simply run away, which you do with great gusto.`n`n");
				$session['user']['specialinc'] = "";
				break;
				case 7:
				case 8:
				case 9:
				output("`3It pauses a moment and looks at you with it's burning blue eyes, then bursts out laughing.`n`n");
				output("`2\"Ye gods, everyone thinks they're a comedian these days...\" it says wryly, and floats off in the direction it came.`n`n");
				$session['user']['specialinc'] = "";
				break;
				case 10:
				case 11:
				case 12:
				output("`3Pausing a moment to stare at you in confusion, the ghost suddenly yells \"BOO\" right back at you!`n`n");
				output("`3Before you know it, you're running away in sheer terror.`n`n");
				if ($session['user']['turns']>0) { $session['user']['turns']--; }
				$session['user']['specialinc'] = "";
				break;
				case 13:
				case 14:
				case 15:
				//this idea is borrowed from Lonny's Castle mod.
				output("`3The ghost seems to ignore you, and instead, floats on right `ithrough`i you!");
				output(" `3You grimace as you wipe the slime off your face and clothes.`n`n");
				output("`2This is not your day, you think, as you return to your journeys covered in ghost slime.`n`n");
				addnews("`3%s `2was `@slimed `2by a ghost in the forest today!",$session['user']['name']);
				$session['user']['specialinc'] = "";
				break;
			}
		}else if ($op=="runaway"){
			set_module_pref("seenspook",1,"forestspook");
			output("`2Not one to challenge a ghost, you take off running into the woods like a coward, the ghost's laughter echoing in your wake.`n`n");
			$session['user']['specialinc'] = "";
		}
		break;
	}
}
function forestspook_run(){
}
