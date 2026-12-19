<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
//This is my first attempt at writing a module.
//It is a special buff to max hit points based on how much gold the player is carrying.  
//It is intended for dwarves, but race is selectable by admin.  If loss of gold causes
//player to reach 0 hp's (or less), the dwarf dies of gold fever.

function rbuffdwarf_getmoduleinfo(){
	$info = array(
		"name"=>"Gold Fever",
		"version"=>"2.0.1",
		"author"=>"Jason Tomlinson<br>Converted by Eric Baugh",
		"category"=>"Racial Buff",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/rbuffdwarf/rbuffdwarf.zip",
		"settings"=>array(
			"Gold Fever,title",
			//The amount of max hp's and xp loss on death is adjustable by the user
			"goldperhp"=>"Amount of Gold per Max Hp Gained,int,1,1000000|100",
			"feverloss"=>"XP% Loss for Gold Fever,range,0,100,1|15",
			"availablerace"=>"Which Race?,string,25|Dwarf",
			"maxbonus"=>"Most max hp's the gold can give (0 for no limit),int|0",
		),
		"prefs"=>array(
			"Gold Fever Preferences,title",
			"hpgained"=>"Hit Points Gained from Gold Fever,int|0",
			"goldfeverdeath"=>"Died From Gold Fever?,int|0"
		),
	);
	return $info;
}

//Most of the hooks are there so a dwarf can die as soon as the gold is gone
function rbuffdwarf_install(){
	module_addhook("forest");
	module_addhook("village");
	module_addhook("lumberyard");
	module_addhook("lostruins");
	module_addhook("quarry");
	module_addhook("travel");
	module_addhook("shades");
	module_addhook("hprecalc");
	return true;
}

function rbuffdwarf_uninstall(){
	global $session;
	// The bonus lives in the players' real max hit points: give it back, so removing the module leaves nobody with it.
	// A dead player keeps 0 hit points, a living one never drops below 1.
	$rows = db_query("SELECT userid, value FROM " . db_prefix("module_userprefs") . " WHERE modulename=? AND setting=?", true, array("rbuffdwarf", "hpgained"));
	foreach ($rows as $row) {
		$bonus = preg_match('/^[0-9]{1,9}$/', (string)$row['value']) ? (int)$row['value'] : 0;
		if ($bonus < 1) continue;
		db_query("UPDATE " . db_prefix("accounts") . " SET hitpoints=IF(alive=1, GREATEST(1, CAST(hitpoints AS SIGNED)-?), hitpoints), maxhitpoints=GREATEST(1, CAST(maxhitpoints AS SIGNED)-?) WHERE acctid=?", true, array($bonus, $bonus, (int)$row['userid']));
	}
	$mine = (int)get_module_pref("hpgained", "rbuffdwarf");
	if ($mine > 0 && !empty($session['user'])) {
		$session['user']['maxhitpoints'] = max(1, (int)$session['user']['maxhitpoints'] - $mine);
		if ($session['user']['alive']) $session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] - $mine);
	}
	return true;
}

/**
 * Bring the signed-in player's gold-fever bonus in line with the gold carried. The bonus is worked out from the gold
 * each time and only the difference from what was applied before is added or taken (the original did the same, but a
 * dragon kill rebuilt the max hit points without it and left the old figure behind, so it was taken a second time).
 */
function rbuffdwarf_sync(){
	global $session;
	$dwarf = ((string)$session['user']['race'] === (string)get_module_setting("availablerace", "rbuffdwarf"));
	$old = max(0, (int)get_module_pref("hpgained", "rbuffdwarf"));
	if (!$dwarf) {
		// No longer (or never) of the race: nothing is carried, and anything still applied is taken off.
		if (isset($session['bufflist']['rbuffdwarfSTAT'])) strip_buff("rbuffdwarfSTAT");
		if ($old > 0) {
			$session['user']['maxhitpoints'] = max(1, (int)$session['user']['maxhitpoints'] - $old);
			$session['user']['hitpoints'] = max(1, (int)$session['user']['hitpoints'] - $old);
			set_module_pref("hpgained", 0, "rbuffdwarf");
		}
		return;
	}
	//Calculates and adjusts max hp's, also compensates current hp's
	$perhp = max(1, (int)get_module_setting("goldperhp", "rbuffdwarf"));
	$new = (int)round(((int)$session['user']['gold'] / $perhp));
	$cap = (int)get_module_setting("maxbonus", "rbuffdwarf");
	if ($cap > 0) $new = min($new, $cap);
	$oldmax = (int)$session['user']['maxhitpoints'];
	$newmax = max(1, $oldmax + $new - $old);
	$applied = $newmax - $oldmax;
	$new = $old + $applied;
	set_module_pref("hpgained", $new, "rbuffdwarf");

	//Adds a visual so player knows what's going on.  Note the buff does not affect stats.  If this buff is
	//removed, it will only remove the display, not the buff
	apply_buff("rbuffdwarfSTAT",
		array(
			"name"=>"`^Gold Fever `6(+" . $new . " Max Hp's)",
			"rounds"=>-1,
			"schema"=>"module-rbuffdwarf",
		)
	);
	if ($applied > 0){
		//a visual prompt to help clue the player in, along with the debug line.
		output("`n`^Your insane passion for gold increases your fortitude`^!`0`n");
		debuglog("maxhp's were increased 'cuz he or she is a greedy s.o.b");
	}
	if ($applied < 0){
		output("`n`^Your insane passion for gold decreases your fortitude`^!`0`n");
		debuglog("maxhp's were decreased 'cuz he or she is a greedy s.o.b");
	}
	//HP stat adjustment made
	$session['user']['maxhitpoints'] = $newmax;
	$session['user']['hitpoints'] = (int)$session['user']['hitpoints'] + $applied;

	//This is the gold fever part if you die.
	if ($session['user']['hitpoints'] <= 0 && $session['user']['alive']){
		$loss = (int)get_module_setting("feverloss", "rbuffdwarf");
		$session['user']['alive'] = 0;
		$session['user']['hitpoints'] = 0;
		set_module_pref("goldfeverdeath", 1, "rbuffdwarf");
		$session['user']['experience'] = (int)floor((100 - $loss) * .01 * (int)$session['user']['experience']);
		$session['user']['gold'] = 0;
		debuglog("died of gold fever");
		redirect("shades.php", "Gold fever");
	}
}

function rbuffdwarf_dohook($hookname,$args){
	global $session;
	switch($hookname){
		case "hprecalc":
			// A dragon kill rebuilds the max hit points: the bonus is not part of what is kept, and the next page
			// works it out again from the gold then carried.
			$bonus = max(0, (int)get_module_pref("hpgained", "rbuffdwarf"));
			$args['total'] = ($args['total'] ?? 0) - $bonus;
			$args['extra'] = ($args['extra'] ?? 0) - $bonus;
			set_module_pref("hpgained", 0, "rbuffdwarf");
			break;
		case "shades":
			//tells you why you died.
			if ((int)get_module_pref("goldfeverdeath", "rbuffdwarf") == 1){
				output("`^Your lust for gold is no longer enough to sustain you...  You have died.");
				output("You lose %s%% of your experience.  You have lost all of your precious gold.`n", (int)get_module_setting("feverloss", "rbuffdwarf"));
				set_module_pref("goldfeverdeath", 0, "rbuffdwarf");
			}
			break;
		default:
			if (!empty($session['user']['alive'])) rbuffdwarf_sync();
			break;
	}
	return $args;
}
