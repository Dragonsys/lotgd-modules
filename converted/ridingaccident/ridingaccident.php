<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// Finished on August 4 2005
// Set chance of encounter lower to decrease the amount of times you encounter this module.
// addnews ready
function ridingaccident_getmoduleinfo(){
	$info = array(
		"name"=>"Riding Accident 1.1",
		"version"=>"2.0.1",
		"author"=>"Fliquid<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/ridingaccident/ridingaccident.zip",
		// Added in the conversion; the default (25, the registered forest chance) keeps the original's behaviour.
		"settings"=>array(
			"Riding Accident Settings,title",
			"mountchance"=>"Forest event chance for players with a mount (the accident that loses it),range,0,100,1|25",
		),
	);
	return $info;
}

function ridingaccident_install(){
	module_addeventhook("forest", "return 25;");
	// Travel events belong to the Cities module, which Resurrection does not have: this one never fires (harmless).
	module_addeventhook("travel", "return 10;");
	module_addhook("collect-events");
	return true;
}

function ridingaccident_uninstall(){
	return true;
}

function ridingaccident_dohook($hookname,$args){
	global $session;
	switch ($hookname) {
		case "collect-events":
			// A player with a mount meets the event with the mountchance setting (default 25, as registered); a
			// player without one keeps the registered chance. The draw is then shared out again as
			// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
			if ((int)($session['user']['hashorse'] ?? 0) <= 0) break;
			$changed = false;
			foreach ($args as $index=>$event) {
				if (is_array($event) && ($event['modulename'] ?? '') === 'ridingaccident' && ($event['rawchance'] ?? 0) > 0) {
					$args[$index]['rawchance'] = max(0, min(100, (int)get_module_setting("mountchance","ridingaccident")));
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

function ridingaccident_runevent($type,$link)
{
	global $session;
	if ($session['user']['hashorse'] > 0) {
	output("`n`^As you ride your mount it suddenly trips and falls on the ground.`0");
	output("`^You quickly rush over to see if it's alright.`0");
	output("`^The poor animal has a broken leg and suffers enormously.`0");
	output("`^You release the animal from its suffering.`0");
	$session['user']['hashorse'] = 0;
	if (isset($session['bufflist']['mount'])) strip_buff("mount");
	// The page's stat bar reads the mount loaded at the start of the request; load the new one (none).
	global $playermount;
	require_once("lib/mounts.php");
	$playermount = getmount($session['user']['hashorse']);
	debuglog("your mount has died");
	addnews("%s mount had an accident in the forest today, it died.",$session['user']['name']);
	} else {
	output("`n`^As you walk you almost trip over a loose branch!`0");
	output("`^You move it aside, those things can be dangerous for horses.`0");
	output("`n`^You find a gem underneath it!.`0");
	$session['user']['gems']++;
	debuglog("found a gem under a branch");
	}
}
function ridingaccident_run(){
}
