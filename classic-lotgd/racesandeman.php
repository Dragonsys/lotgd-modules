<?php
// translator ready
// addnews ready
// mail ready

/* Sandeman Race */
/* ver 1.0 */
/* Coded by Silverfox using Shannon Brown's Felyne as a template */
/* Sandeman Race created by Ann Wilson */
/* Race used with author's permission */

function racesandeman_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Sandeman",
		"version"=>"1.0",
		"author"=>"Coding by Silverfox<br>Sandeman Race created by Ann Wilson",
		"category"=>"Races",
		"download"=>"http://dragonprime.net/users/ladymari/sandemanrace.zip",
        "vertxtloc"=>"http://dragonprime.net/users/ladymari/",
		"settings"=>array(
			"Sandman Race Settings,title",
			"minedeathchance"=>"Percent chance for Sandemans to die in the mine,range,0,100,1|40",
			"gemchance"=>"Percent chance for Sandemans to find a gem on battle victory,range,0,100,1|5",
			"gemmessage"=>"Message to display when finding a gem|`&Ever alert, you notice a `%gem`&!",
			"goldloss"=>"How much less gold (in percent) do the Sandemans find?,range,0,100,1|15",
			"mindk"=>"How many DKs do you need before the race is available?,int|0",
		),
	);
	return $info;
}

function racesandeman_install(){
	// The Sandemans currently share the city with humans, so..
	if (!is_module_installed("racehuman")) {
		output("The Sandemans choose to live with humans.   You must install that race module.");
		return false;
	}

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

function racesandeman_uninstall(){
	global $session;
	// Force anyone who was a Sandeman to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Sandeman'";
	db_query($sql);
	if ($session['user']['race'] == 'Sandeman')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racesandeman_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	//to handle this.
	// It could be passed as a hook arg?
	global $session,$resline;

	if (is_module_active("racehuman")) {
		$city = get_module_setting("villagename", "racehuman");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	$race = "Sandeman";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			$args['creaturedefense']+=(2+floor($args['creaturelevel']/5));
			$args['creaturehealth']-= round($args['creaturehealth']*.05, 0);
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
			$args['racesave'] = "Fortunately your athleticism lets you escape unscathed.`n";
			$args['schema']="module-racesandeman";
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
		output("<a href='newday.php?setrace=Sandeman$resline'>Ages ago, your race settled in the city of %s</a>, the city of men. Having freed themselves from slavery, the Sandeman Warriors traveled far and wide. Your people have thrived since freeing themselves from slavery. Small, compact and muscular, many an uwary foe has underestimated your race's sheer strength and stamina.`n`n",$city, true);
		addnav("`5Sandeman`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){ // it helps if you capitalize correctly
			output("`&As a Sandeman Warrior, you are keenly aware of your surroundings at all times and capable of reacting quickly to dangerous situations.`n");
			output("You gain extra attack and defense!`n");
			output("You have the eye for glittering gems typical of your race, but your childhood as a nomad has left you less knowledgable about currency.`n");
			output("You gain extra gems from forest fights, but you also do not gain as much gold!");
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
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
		if ($session['user']['level'] < 15 &&
				e_rand(1,100) <= get_module_setting("gemchance")) {
			output(get_module_setting("gemmessage")."`n`0");
			$session['user']['gems']++;
			debuglog("found a gem when slaying a monster, for being a Sandeman Warrior.");
		}
		break;
	// Lets actually lower their gold a bit.. really
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racesandeman_checkcity();
			$loss = (100 - get_module_setting("goldloss"))/100;
			$args['creaturegold']=round($args['creaturegold']*$loss,0);
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racesandeman_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`@Warrior Ability`0",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/5))/<defense>)):0)",
				"atkmod"=>"(<attack>?(1+((2+floor(<level>/5))/<defense>)):0)",
				"badguydmgmod"=>1.05,
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racesandeman",
				)
			);
		}
		break;
	}

	return $args;
}

function racesandeman_checkcity(){
	global $session;
	$race="Sandeman";
	if (is_module_active("racehuman")) {
		$city = get_module_setting("villagename", "racehuman");
	} else {
		$city = getsetting("villagename", LOCATION_FIELDS);
	}
	
	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}	
	return true;
}

function racesandeman_run(){
}
?>
