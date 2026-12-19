<?php
if (!\defined('RESURRECTION_ENTRY') && \PHP_SAPI !== 'cli') { \http_response_code(404); exit; }
// translator ready
// addnews ready
// mail ready
/**************************************************************\
|  Races by Lord Eliwood,                                      |
|  Marquis of Pherae,                                          |
|  Admin of http://eliwood.dyndns.org/lotgd                    |
\**************************************************************/

function racedunkelelf_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Dark Elf",
		"version"=>"2.0.1",
		"author"=>"Eliwood<br>Converted by Eric Baugh",
		"category"=>"Races",
		"download"=>"https://github.com/Dragonsys/lotgd-modules/raw/master/converted/racedunkelelf/racedunkelelf.zip",
		"settings"=>array(
		"Dark Elf Race Settings,title",
		"minedeathchance"=>"Chance for Dark Elves to die in the mine,range,0,100,1|90",
		),
	);
	return $info;
}

function racedunkelelf_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("raceminedeath");
	module_addhook("racenames");
	return true;
}

function racedunkelelf_uninstall(){
	global $session;
	// Force anyone who was a Dark Elf to rechoose race
	db_query("UPDATE " . db_prefix("accounts") . " SET race=? WHERE race=?", true, array(RACE_UNKNOWN, 'Dark Elf'));
	if ($session['user']['race'] == 'Dark Elf')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racedunkelelf_dohook($hookname,$args){
	global $session;
	$race = "Dark Elf";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = (int)get_module_setting("minedeathchance", "racedunkelelf");
		}
		break;
	case "chooserace":
		output("`0In the dark forest of Ositia, the city of the `)Dark Elves`0; growing up there, you learned how to despise elves and murder them brutally.`n`n");
		require_once('lib/race_onboarding.php');
		resurrection_race_form($race);
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`)As a Dark Elf you know the darkest techniques and gain both attack and defense points.`n");
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			// The game works out a buff's size from a fixed set of formulas (only a divisor of 5 for the level is among them), so the
			// size the original's formula gave is worked out here, once, for today's attack, defense and level.
			$bonus = 1 + intdiv(max(0, (int)$session['user']['level']), 7);
			$attack = (int)$session['user']['attack'];
			$defense = (int)$session['user']['defense'];
			apply_buff("racialbenefit",array(
				"name"=>"`@Dark Elf Abilities`0",
				"atkmod"=>$attack > 0 ? round(1 + $bonus / $attack, 4) : 1,
				"defmod"=>$defense > 0 ? round(1 + $bonus / $defense, 4) : 1,
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedunkelelf",
				)
			);
		}
		break;
	}
	return $args;
}

function racedunkelelf_run(){

}
