<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// mail ready
// addnews ready
function foursword_getmoduleinfo(){
	$info = array(
		"name"=>"Four Sword",
		"version"=>"2.0.1",
		"author"=>"Soj Services w/ coding support from L and Kala of dragonprime.net<br>Converted by Eric Baugh",
		"category"=>"Forest Specials",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/foursword/foursword.zip",
		// Added in the conversion; the defaults keep the original's strength and chance (see README).
		"settings"=>array(
			"Four Sword Settings,title",
			"chance"=>"Chance to encounter in the forest,range,0,100,1|100",
			"perday"=>"How many times a player can find the sword each day (0 for no limit),int|0",
			"strength"=>"Strength of each copy in percent of the player's own stats,range,10,100,5|100",
		),
		"prefs"=>array(
			"Four Sword User Preferences,title",
			"found"=>"Times the sword was found today,int|0",
		),
	);
	return $info;
}

function foursword_install(){
	// Resurrection accepts only a plain event chance; the collect-events hook below applies the chance and the
	// daily limit settings on every draw (with the defaults, the original's 100 and no limit).
	module_addeventhook("forest", "return 100;");
	// Kept, but never fires: travel events belong to the Cities module, which Resurrection does not have.
	module_addeventhook("travel", "return 20;");
	module_addhook("newday");
	module_addhook("collect-events");
	return true;
}

function foursword_uninstall(){
	return true;
}

function foursword_chance(){
	$chance = (int)get_module_setting("chance","foursword");
	$perday = (int)get_module_setting("perday","foursword");
	if ($perday > 0 && (int)get_module_pref("found","foursword") >= $perday) return 0;
	return $chance;
}

function foursword_dohook($hookname,$args){
	switch ($hookname) {
	case "newday":
		set_module_pref("found",0,"foursword");
		break;
	case "collect-events":
		// Give this event the chance the settings give it, then share the draw out again as
		// module_collect_events() does. An event the game blocked (rawchance 0) stays at 0.
		$changed = false;
		foreach ($args as $index=>$event) {
			if (is_array($event) && ($event['modulename'] ?? '') === 'foursword' && ($event['rawchance'] ?? 0) > 0) {
				$args[$index]['rawchance'] = max(0, min(100, foursword_chance()));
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

/** One copy of the player, as the original built it, scaled by the strength setting. */
function foursword_copy($name, $dyingtext){
	global $session;
	$pct = max(10, min(100, (int)get_module_setting("strength","foursword"))) / 100;
	$maxhp = max(1, (int)round((int)$session['user']['maxhitpoints'] * $pct, 0));
	// A companion may not start above its maximum (the game refuses it), so a player healed above maximum gives
	// copies at full health.
	$hp = max(1, min($maxhp, (int)round((int)$session['user']['hitpoints'] * $pct, 0)));
	return array(
		"name"=>$name,
		"hitpoints"=>$hp,
		"maxhitpoints"=>$maxhp,
		"attack"=>max(0, (int)round((int)$session['user']['attack'] * $pct, 0)),
		"defense"=>max(0, (int)round((int)$session['user']['defense'] * $pct, 0)),
		"dyingtext"=>$dyingtext,
		"abilities"=>array(
			"fight"=>true,
		),
		"ignorelimit"=>true, // Does not count towards companion limit...
	);
}

function foursword_runevent($type,$link)
{
	global $session;
	set_module_pref("found", (int)get_module_pref("found","foursword") + 1, "foursword");
	output("`2You stumble across an empty field with an odd sword in the middle. A voice warns you that it is cursed.");
	output("`@You grab the sword out of it's pedastal, and find that you have morphed into FOUR VERSIONS OF YOURSELF!");
	if (getsetting("enablecompanions", true)) {
		require_once("lib/buffs.php");
		apply_companion('blueusername', foursword_copy("`1Blue ".$session['user']['name']."`0",
			"`1The Blue one dies, and becomes one with your' soul again.`n"), true);
		apply_companion('redusername', foursword_copy("`4Red ".$session['user']['name']."`0",
			"`4The red one dies, and becomes one with your' soul again.`n"), true);
		apply_companion('purpleusername', foursword_copy("`5Purple ".$session['user']['name']."`0",
			"`5The purple one dies, and becomes one with your' soul again.`n"), true);
	}else{
		output("You can't lift the sword out of it's pedastal!");
		output("it seems you are not the hero it is looking for.");
		output("You leave the little forest, hoping to ever see this embarassing place again.");
	}
}

function foursword_run(){
}
