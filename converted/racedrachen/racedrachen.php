<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
/**************************************************************\
|  Races by Lord Eliwood,                                      |
|  Marquis of Pherae,                                          |
|  Admin of http://eliwood.dyndns.org/lotgd                    |
|  With the kind help of Meteore with a small error           |
\**************************************************************/

function racedrachen_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Dragon",
		"version"=>"2.0.1",
		"author"=>"Lord Eliwood<br>Converted by Eric Baugh",
		"category"=>"Races",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/racedrachen/racedrachen.zip",
		"settings"=>array(
		"Dragon Race Settings,title",
		"minedeathchance"=>"Chance for Dragons to die in the mine,range,0,100,1|90",
		),
	);
	return $info;
}

function racedrachen_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("raceminedeath");
	module_addhook("racenames");
	return true;
}

function racedrachen_uninstall(){
	global $session;
	// Force anyone who was a Dragon to rechoose race
	db_query("UPDATE " . db_prefix("accounts") . " SET race=? WHERE race=?", true, array(RACE_UNKNOWN, 'Dragon'));
	if ($session['user']['race'] == 'Dragon')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racedrachen_dohook($hookname,$args){
	global $session;
	$race = "Dragon";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = (int)get_module_setting("minedeathchance", "racedrachen");
		}
		break;
	case "chooserace":
		output("`0In the dark forest of Drachenberg, the city of the `2Dragons`0; growing up there, you learned how to despise elves and murder them brutally.`n`n");
		require_once('lib/race_onboarding.php');
		resurrection_race_form($race);
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`2Despised by the whole world as a dragon, and related to the Green Dragon, you are particularly strong and steady on your feet, but you are slow.`n`^You gain extra attack and defense!`n");
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			// The game works out a buff's size from a fixed set of formulas (only a divisor of 5 for the level is among them), so the
			// size the original's formula gave is worked out here, once, for today's attack, defense and level.
			$bonus = 1 + intdiv(max(0, (int)$session['user']['level']), 2);
			$attack = (int)$session['user']['attack'];
			$defense = (int)$session['user']['defense'];
			apply_buff("racialbenefit",array(
				"name"=>"`@Dragon Fire`0",
				"atkmod"=>$attack > 0 ? round(1 + $bonus / $attack, 4) : 1,
				"defmod"=>$defense > 0 ? round(1 + $bonus / $defense, 4) : 1,
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedrachen",
				)
			);
		}
		break;
	}
	return $args;
}

function racedrachen_run(){

}
