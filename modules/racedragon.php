<?php
///This was originally adapted from the "Storm Giant" file written by Chris Vorndran
function racedragon_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Green Dragon",
		"version"=>"2.0",
		///Version 1.0 was glitchy and didn't even work properly... hence why it's not available. XD
		"author"=>"Adam Churchill",
		"category"=>"Races",
		"download"=>"not available for public use",
		"requires"=>array(
			"racehuman"=>"1.0|By Eric Stevens,part of core download",
			"specialtygreendragon"=>"1.0|By Adam Churchill, Not available for public download"		
		),
		"settings"=>array(
			"Green Dragon Race Settings,title",
			"minedeathchance"=>"Percent chance for a Storm Giant to die in the mine,range,0,100,1|100",
			"mindk"=>"How many DKs do you need before the race is available?,int|3",		
		),
		
	);
	return $info;
}

function racedragon_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("raceminedeath");
	module_addhook("pvpadjust");
	module_addhook("adjuststats");
	module_addhook("pointsdesc");
	module_addhook("lodge");
	module_addhook("racenames");
	module_addhook("battle-victory");
	module_addhook("battle-defeat");

	return true;
}

function racedragon_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Green Dragon'";
	db_query($sql);
	if ($session['user']['race'] == 'Green Dragon')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racedragon_dohook($hookname,$args){
	global $session,$resline;
	if (is_module_active("racehuman")) {
		$city = get_module_setting("villagename", "racehuman");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Green dragon";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			apply_buff("targetracialbenefit",array(
				"name"=>"",
				"minioncount"=>1,
				"mingoodguydamage"=>0,
				"maxgoodguydamage"=>3+ceil($args['creaturelevel']/2),
				"effectmsg"=>"`#{badguy} `#brings breathes fire on you for `\${damage}`# damage.",
				"effectnodmgmsg"=>"`#{badguy} breathes fire at you,`# but it `\$MISSES`)!",
				"allowinpvp"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedragon",
				)
			);
			$args['creaturedefense']+=(2+floor($args['creaturelevel']/3));
		}
		break;
	case "adjuststats":
		if ($args['race'] == $race) {
			$args['defense']+=(2+floor($args['level']/3));
		}
		break;
	case "battle-victory":
	case "battle-defeat":
		global $options;
		if ($options['type'] == 'pvp') {
			strip_buff("targetracialbenefit");
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
			$args['racesave'] = "You are the Green Dragon. No stupid gem mine is going to kill you.`n";
			$args['schema']="module-racedragon";
		}
		break;
	case "chooserace":
   if ($session['user']['dragonkills'] < get_module_setting("mindk"))
			break;
        output("As a young dragon, you spent much of your time in your egg,however you DO remember how tasty monsters are.". true);
        addnav("Green Dragon`0","newday.php?setrace=$race$resline");
        addnav("","newday.php?setrace=$race$resline");
        break;
	case "setrace":

		if ($session['user']['race']==$race){
			output("`#Green Dragons `3are known for their superb strength, and the ability to install fear into any opponent.`n");
			output("`3You bare your `qTeeth`3 and smile at the thought of all the tasty monsters you will meet in battle!`n");
			if ($session['user']['specialty'] =$setspecialtygreendragon);
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
					$session['user']['age']==0){
						set_module_setting("newest-$city",
						$session['user']['acctid'],"cities");
						set_module_pref("homecity",$city,"cities");
						}
				if ($session['user']['age'] == 0)
					$session['user']['location']=$city;
										}
		if ($session['user']['specialty'] =$specialtygreendragon);						
		}
		break;		
	case "newday":
		if ($session['user']['race']==$race){
			racedragon_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`#Green Dragon's Flame`0",
				"minioncount"=>1,
				"minbadguydamage"=>0,
				"maxbadguydamage"=>"3+ceil(<level>/2)",
				"effectmsg"=>"`#You breathe fire at {badguy}`# for `^{damage}`# damage.",
				"effectnodmgmsg"=>"`#You breathe fire at {badguy},`# but it `\$MISSES`), how that happened your not exactly sure...",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/3))/<defense>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedragon",
				)
			);
		}
		break;
	}

	return $args;
}

function racedragon_checkcity(){
	global $session;
	$race = "Green Dragon";
	if (is_module_active("racehuman")) {
		$city = get_module_setting("villagename", "racehuman");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}

		return true;
}

function racedragon_run(){
}
?>
