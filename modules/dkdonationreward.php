<?php

function dkdonationreward_getmoduleinfo(){
	$info = array(
		"name"=>"Donation points for DKs",
		"version"=>"1.0",
		"author"=>"Qwyxzl",
		"category"=>"Rewards",
		"download"=>"http://www.geocities.com/qwyxzl/dkdonationreward.zip",
		"settings"=>array(
			"Donation points for DKs - Settings,title",
			"note"=>"This module simply divides a player's DKs by the number below and if there is no remainder it applies the reward.,note",
			"dks"=>"Number of Dragon Kills between rewards, minmum of 1.,int|10",
			"numpoints"=>"Number of donation points to give as a reward.,int|100",
			"message"=>"Message to display when reward is given.,text|"
			),
		"prefs"=>array(
			"Donation points for DKs - Preferences,title"
		)
	);
	return $info;
}

function dkdonationreward_install(){
	module_addhook("dragonkill");
	module_addhook("dragonkilltext");
	return true;
}

function dkdonationreward_uninstall(){
	return true;
}

function dkdonationreward_dohook($hookname,$args){	
	global $session;
	$kills = $session['user']['dragonkills'];
	$between = get_module_setting("dks");
	if($between < 1){
		$between = 1;
	}
	
	if($kills % $between == 0 && $kills > 0){
		switch($hookname){
			case "dragonkill":
				$points = $session['user']['donation'] + get_module_setting("numpoints");
				$session['user']['donation'] = $points;
				break;
			case "dragonkilltext":
				output("`n`n`n`@%s",get_module_setting("message"));
				break;
		}
	}
	return $args;
}

?>
