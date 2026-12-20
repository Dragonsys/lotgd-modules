<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
function finddp_getmoduleinfo(){
	$info = array(
		"name"=>"Find Donation Points",
		"version"=>"2.1.0",
		"author"=>"Daniel Kalchev<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/finddp/finddp.zip",
		"settings"=>array(
			"Find Donation Points Settings,title",
			"maxpoints"=>"How many points can the player find?,int|10",
			"dkcap"=>"Most points a player can find per dragon kill (0 = no limit),int|25",
		),
		"prefs"=>array(
			"Find Donation Points,title",
			"found"=>"Points found since the last dragon kill,int|0",
		),
	);
	return $info;
}

function finddp_install(){
	// The chance stays plain (Resurrection accepts only a plain event chance); the collect-events hook below
	// takes the event out of the draw once the player has reached the cap.
	module_addeventhook("forest", "return 100;");
	module_addeventhook("travel", "return 20;");
	module_addhook("dragonkill");
	module_addhook("collect-events");
	return true;
}

function finddp_uninstall(){
	return true;
}

/** Points the player may still find before the cap; -1 when the cap is off (dkcap 0). */
function finddp_room(){
	$cap = max(0, (int)get_module_setting("dkcap"));
	if ($cap == 0) return -1;
	return max(0, $cap - max(0, (int)get_module_pref("found")));
}

function finddp_dohook($hookname,$args){
	switch ($hookname) {
		case "dragonkill":
			set_module_pref("found", 0);
		break;
		case "collect-events":
		// Once the player is at the cap, give this event the chance 0, then share the draw out again as
		// module_collect_events() does.
		if (finddp_room() != 0) break;
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'finddp') {
				$args[$index]['rawchance'] = 0;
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

function finddp_runevent($type,$link)
{
	global $session;
	$room = finddp_room();
	if ($room == 0) {
		output("`^You search the dirt for a while, but find nothing more of value.`0");
		return;
	}
	$most = max(1, (int)get_module_setting("maxpoints"));
	if ($room > 0) $most = min($most, $room);
	$found=(int)max(e_rand(1,$most),1);
	if ($found == 1)
		output("`^Fortune smiles on you and you find `%1 donation point`^!`0");
	else
		output("`^Fortune smiles on you and you find `%%s donation points`^!`0", $found);
	$session['user']['donation']+=$found;
	set_module_pref("found", max(0, (int)get_module_pref("found")) + $found);
	debuglog("found $found donation points in the dirt");
}

function finddp_run(){
}
