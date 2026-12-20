<?php

function racedragonr_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Donator only Dragon Rider",
		"version"=>"1.01",
		"author"=>"`b`!Rolland `b`^- based on Storm Giant by Chris Vorndran",
		"category"=>"Races",
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=dlview;id=1286",
		"requires"=>array(
			"raceelf"=>"1.0|By Eric Stevens,part of core download",
		),
		"settings"=>array(
			"Dragon Rider Race Settings,title",
			"minedeathchance"=>"Percent chance for a Dragon Rider to die in the mine,range,0,100,1|10",
			"cost"=>"Cost of Race in Lodge Points,int|100",
		),
		"prefs"=>array(
			"Dragon Rider Preferences,title",
			"bought"=>"Has Dragon Rider race been bought,bool|0",
		)
	);
	return $info;
}

function racedragonr_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("charstats");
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

function racedragonr_uninstall(){
	global $session;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Dragon Rider'";
	db_query($sql);
	if ($session['user']['race'] == 'Dragon Rider')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racedragonr_dohook($hookname,$args){
	global $session,$resline;

	if (is_module_active("raceelf")) {
		$city = get_module_setting("villagename", "raceelf");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Dragon Rider";
	$cost = get_module_setting("cost");
	$bought = get_module_pref("bought");
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "pointsdesc":
		$args['count']++;
		$format = $args['format'];
		$str = translate("The race: Dragon Rider; The companions of dragons.  This costs %s points");
		$str = sprintf($str, $cost);
		output($format, $str, true);
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			apply_buff("targetracialbenefit",array(
				"name"=>"",
				"minioncount"=>1,
				"mingoodguydamage"=>0,
				"maxgoodguydamage"=>3+ceil($args['creaturelevel']/2),
				"effectmsg"=>"`#{badguy} `#slashes at you for `\${damage}`# damage.",
				"effectnodmgmsg"=>"`#{badguy} slashes at you,`# but `\$MISSES`)!",
				"allowinpvp"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedragonr",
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
		if ($args['type'] == 'pvp') {
			strip_buff("targetracialbenefit");
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
			$args['racesave'] = "Thanks to your dragon's help, you escape unharmed.`n";
			$args['schema']="module-racedragonr";
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", translate_inline($race));
		}
		break;
	case "chooserace":
		if ($bought == 1){
		output("<a href='newday.php?setrace=$race$resline'>Over the mountains of %s</a>, the city of elves, your race of `#Dragon Riders `3dwell in peace with there dragons.",$city, true);
		output("They are the companions of dragons, and are extremely powerful.`n`n");
		addnav("`!Dragon Rider`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		}
		break;
	case "lodge":
		if (!$bought) {
			addnav(array("Acquire Dragon Rider blood (%s points)",$cost),
					"runmodule.php?module=racedragonr&op=start");
		}
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`!Dragon Riders `3are known for their powers, and their mastership in flight.`n");
			output("`3You jump on your `qDragon`3 and head out for battle!`n");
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
	case "newday":
		if ($session['user']['race']==$race){
			racedragonr_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`!Dragon Mount`0",
				"minioncount"=>1,
				"minbadguydamage"=>0,
				"maxbadguydamage"=>"3+ceil(<level>/2)",
				"effectmsg"=>"`#Your dragon sends flames at {badguy}`# for `^{damage}`# damage.",
				"effectnodmgmsg"=>"`#Your dragon sends flames at {badguy},`# but it `\$MISSES`)!",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/3))/<defense>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racedragonr",
				)
			);
		}
		break;
	}

	return $args;
}

function racedragonr_checkcity(){
	global $session;
	$race = "Dragon Rider";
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

function racedragonr_run(){
	global $session;
	page_header("Hunter's Lodge");
	$race = 'Dragon Rider';
	$cost = get_module_setting("cost");
	$bought = get_module_pref("bought");
	$op = httpget('op');

	switch ($op){
		case "start":
			$pointsavailable = $session['user']['donation'] -
			$session['user']['donationspent'];
			if ($pointsavailable >= $cost && $bought == 0){
				output("`3J. C. Petersen looks upon you with a caustic grin.`n`n");
				output("\"`\$So, you wish to purchase the `!Dragon Rider blood`\$?`3\" he says with a smile.");
				addnav("Choices");
				addnav("Yes","runmodule.php?module=racedragonr&op=yes");
				addnav("No","runmodule.php?module=racedragonr&op=no");
			} else {
				output("`3J. C. Petersen stares at you for a moment then looks away as you realize that you don't have enough points to purchase this item.");
			}
			break;
		case "yes":
			output("`3J. C. Petersen hands you a tiny vial, with a cold crimson liquid in it.`n`n");
			output("\"`\$That is pure `!Rider's Blood`\$.");
			output("Now, drink it all up!`3\"`n`n");
			output("You double over, spasming on the ground.");
			output("J. C. Petersen grins, \"`\$Your body shall finish its change upon newday... I suggest you rest.`3\"");
			$session['user']['race'] = $race;
			$session['user']['donationspent'] += $cost;
			set_module_pref("bought",1);
			break;
		case "no":
			output("`3J. C. Petersen looks at you and shakes his head.");
			output("\"`\$I swear to you, this stuff is top notch.");
			output("This isn't like the crud that `%Cedrik `\$is selling.`3\"");
			break;
	}
	addnav("Return");
	addnav("L?Return to the Lodge","lodge.php");
	page_footer();
}	
?>
