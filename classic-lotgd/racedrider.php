<?php

function racedrider_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Dragon Rider",
		"version"=>"1.0",
		"author"=>"`b`!Rolland`b`^ - based on Samurai by Harry Balzitch",
		"category"=>"Races",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1285",
            "requires"=>array(
			"raceelf"=>"By Eric Stevens",
		),
		"settings"=>array(
		"Dragon Rider Race Settings,title",
		"minedeathchance"=>"Percent chance for Dragon Rider to die in the mine,range,0,10,1|1",
		"gemchance"=>"Percent chance for Dragon Rider to find a gem on battle victory,range,20,100,1|10",
		"gemmessage"=>"Message to display when finding a gem|`3Your Dragon see's a `%gem`&!",
		"mindk"=>"How many DKs do you need before the race is available?,int|0",
		),
	);
	return $info;
}

function racedrider_install(){

	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("charstats");
	module_addhook("raceminedeath");
	module_addhook("battle-victory");
	module_addhook("creatureencounter");
	module_addhook("pvpadjust");
	module_addhook("racenames");
	return true;
}

function racedrider_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Dragon Rider'";
	db_query($sql);
	if ($session['user']['race'] == 'Dragon Rider')
	$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racedrider_dohook($hookname,$args){
	global $session,$resline;

	if (is_module_active("raceelf")) {
	$city = get_module_setting("villagename","raceelf");
	}else{
	$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Dragon Rider";
	switch($hookname){
	case "racenames":
	$args[$race] = $race;
	break;
	case "pvpadjust":
	if ($args['race'] == $race) {
		$args['creaturedefense']+=(2+floor($args['creaturelevel']/5));
		$args['creaturehealth']-= round($args['creaturehealth']*.20, 0);
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
			$args['racesave'] = "Fortunately your Dragon is there to get you free.`n";
			$args['schema']="module-racedrider";
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", translate_inline($race));
		}
		break;
	case "chooserace":
		if ($session['user']['dragonkills'] < get_module_setting("mindk"))
			break;
		output("<a href='newday.php?setrace=DragonRider$resline'>In the city of %s</a>, a city of dragons and elves, you are race of `!Dragon Rider`0, You have great fighting abilty and lasting endurance.`n`n",$city, true);
		addnav("`!Dragon Rider`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
		output("`&As a Rider, your dragon defends you when it can, but also attacks your enemy.`n");
		output("You gain extra defense!`n");
		output("Your dragon has a keen eye for gems  not unusual for it's race, you are strong and are backed up by a stronger which is even stronger.`n");
		output("You gain extra gems from forest fights!");
		if (is_module_active("cities")) {
			if ($session['user']['dragonkills']==0 &&
			$session['user']['age']==0){
			set_module_setting("newest-$city",
				$session['user']['acctid'],"cities");
			}
			set_module_pref("homecity",$city,"cities");
			if ($session['user']['age'] == 0)
			$session['user']['location']=$city;
			}
		}
		break;
	case "battle-victory":
		if ($session['user']['race'] != $race) break;
		if ($args['type'] != "forest") break;
		if ($session['user']['level'] <=15 &&
			e_rand(1,100) <= get_module_setting("gemchance")) {
			output(get_module_setting("gemmessage")."`n`0");
			$session['user']['gems']+=5;
			$session['user']['gold']+=100;
			$session['user']['attack']++;
			$session['user']['hitpoints']+=25;
			debuglog("found a gem when slaying a monster, for being a Rider.");
		}
		break;

	case "creatureencounter":
		if ($session['user']['race']==$race){
			racedrider_checkcity();
			$loss = (100 - get_module_setting("goldloss"))/10;
			$args['creaturegold']=round($args['creaturegold']*$loss,0);
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racedrider_checkcity();
			apply_buff("racialbenefit",array(
			"name"=>"`!Dragon Help`0",
			"defmod"=>"(<defense>?(1+((3+floor(<level>/5))/<defense>)):0)",
			"badguydmgmod"=>1.4,
			"allowinpvp"=>1,
			"allowintrain"=>1,
			"rounds"=>200,
			"schema"=>"module-racedrider",
			)
			);
		}
		break;
	}

	return $args;
}

function racedrider_checkcity(){
	global $session;
	$race="Dragon Rider";
	if (is_module_active("raceelf")) {
		$city = get_module_setting("villagename", "raceelf");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		if (get_module_pref("homecity","cities")!=$city){
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racedrider_run(){
}
?>