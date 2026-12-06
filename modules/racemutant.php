<?php

function racemutant_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Mutant",
		"version"=>"1.0",
		"author"=>"Dan Hall, based on the Humans race by Eric Stevens",
		"category"=>"Races",
		"download"=>"fix this",
		"settings"=>array(
			"Mutant Race Settings,title",
			"villagename"=>"Name for the mutant village|Pleasantville",
			"minedeathchance"=>"Chance for mutants to die in the mine,range,0,100,1|90",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
			"favormod"=>"Lose how much Favour per gravefight because you're so hideous?,int|0.3",
		),
		"prefs" => array(
			"Specialty - Noodly Appendage user prefs,title",
			"skill"=>"Points in Noodly Appendage,int|0",
			"uses"=>"How many uses of Noodly Appendage,int|0",
		),
	);
	return $info;
}

function racemutant_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("villagetext");
	module_addhook("travel");
	module_addhook("validlocation");
	module_addhook("validforestloc");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("raceminedeath");
	module_addhook("stablelocs");
	module_addhook("racenames");
	module_addhook("village");
	module_addhook("forest");
	module_addhook("count-travels");
	module_addhook("battle-victory");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	return true;
}

function racemutant_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Mutant to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Mutant'";
	db_query($sql);
	if ($session['user']['race'] == 'Mutant')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racemutant_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Mutant";
	switch($hookname){
	case "racenames":
		$args[$race] = $race;
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
		}
		break;
	case "changesetting":
		// Ignore anything other than villagename setting changes
		if ($args['setting'] == "villagename" && $args['module']=="racemutant") {
			if ($session['user']['location'] == $args['old'])
				$session['user']['location'] = $args['new'];
			$sql = "UPDATE " . db_prefix("accounts") .
				" SET location='" . addslashes($args['new']) .
				"' WHERE location='" . addslashes($args['old']) . "'";
			db_query($sql);
			if (is_module_active("cities")) {
				$sql = "UPDATE " . db_prefix("module_userprefs") .
					" SET value='" . addslashes($args['new']) .
					"' WHERE modulename='cities' AND setting='homecity'" .
					"AND value='" . addslashes($args['old']) . "'";
				db_query($sql);
			}
		}
		break;
	case "chooserace":
		if ($session['user']['dragonkills'] < get_module_setting("mindk"))
			break;
		output("`0<a href='newday.php?setrace=$race$resline'>You curl one of your noodly appendages around the handle of your coffee mug.</a>  You daren't turn off the television, because you know that if you do, you will be able to see your reflection in the blank screen.  You're not feeling quite up to that today, thank you very much.`n`n", $city, true);
		addnav("`&Mutant`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`&You're a Mutant, and you're hideous.  When the Improbability Drive exploded and rebuilt itself, it cobbled you together out of whatever was lying around, and the results were a true abomination.  Although you're not pretty to look at, and are easily confused - tending as you are to leave Requisition tokens lying on the ground, and not learn from your mistakes as quickly as other races - you have a thick, leathery hide and noodly appendages that give you a boost in all areas of combat.`n`nAt the cost of charm, favour, requisition and experience points, you gain a distinct advantage in combat, having both increased attack and defence.");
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
	case "newday":
		if ($session['user']['race']==$race){
			racemutant_checkcity();
			apply_buff("racialbenefit1",array(
				"name"=>"`7Leathery Hide`0",
				"defmod"=>"1.2",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racemutant",
				)
			);
			apply_buff("racialbenefit2",array(
				"name"=>"`7Combat Skills`0",
				"atkmod"=>"1.2",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racemutant",
				)
			);
			apply_buff("racialbenefit3",array(
				"name"=>"`7Easily Confused`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racemutant",
				)
			);
			apply_buff("racialbenefit4",array(
				"name"=>"`7Hideous`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"tempstat-charm"=>"- floor(<charm>/2)",
				"schema"=>"module-racemutant",
				)
			);
			set_module_pref("uses",3);
		}
		break;
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racemutant_checkcity();
			$args['creaturegold']=round($args['creaturegold']*0.8,0);
			$args['creatureexp']=round($args['creatureexp']*0.8,0);
		}
		break;
		case "battle-victory":
			if ($session['user']['race']==$race && $session['user']['alive']==false){
			$favormod=get_module_setting("favormod");
			$badexp=$args['creatureexp'];
			$favormod=round ($badexp*$favormod);
			$session['user']['deathpower']-=$favormod;
		output("The Watcher looks out over you and scowls at your unphotogenic appearance.  You lose %s favour with her because you're just horrible to look at.`n`n",$favormod);
	}
	break;

	case "fightnav-specialties":
		if ($session['user']['race'] == $race) {
			$uses = get_module_pref("uses");
			$script = $args['script'];
			if ($uses>=1){
				addnav(array("`4Noodly Appendage (%s uses left)`0", $uses),
						$script."op=fight&skill=$spec&l=1", true);
				}
			}
	break;

	case "apply-specialties":
		if ($session['user']['race'] == $race) {
			$skill = httpget('skill');
			$l = httpget('l');
			if ($skill==$spec){
				if (get_module_pref("uses") >= 1){
					switch($l){
					case 1:
						apply_buff("noodly", array(
							"startmsg"=>"`4Quick as a flash, your Noodly Appendage whips out of your pants and latches on to your foe!",
							"name"=>"`^Noodly Appendage`0",
							"rounds"=>3,
							"lifetap"=>0.5,
							"effectmsg"=>"`4Your Noodly Appendage sucks your opponent's blood, healing you for {damage} points.",
							"wearoff"=>"`4Your Noodly Appendage releases its grip on your foe, and slinks back to your pants.`0",
							"schema"=>"module-racemutant"
						));
						set_module_pref("uses", get_module_pref("uses") - $l);
						break;
					}
				}
			}
		}
	break;

	case "validforestloc":
	case "validlocation":
		if (is_module_active("cities"))
			$args[$city]="village-$race";
		break;
	case "moderate":
		if (is_module_active("cities")) {
			tlschema("commentary");
			$args["village-$race"]=sprintf_translate("City of %s", $city);
			tlschema();
		}
		break;
	case "travel":
		$capital = getsetting("villagename", LOCATION_FIELDS);
		$hotkey = substr($city, 0, 1);
		$ccity = urlencode($city);
		tlschema("module-cities");
		if ($session['user']['location']==$capital){
			addnav("Safer Travel");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$ccity");
		}elseif ($session['user']['location']!=$city){
			addnav("More Dangerous Travel");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$ccity&d=1");
		}
		if ($session['user']['superuser'] & SU_EDIT_USERS){
			addnav("Superuser");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$ccity&su=1");
		}
		tlschema();
		break;
	case "villagetext":
		racemutant_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, Home of the Mutants`b`c`n`7You are standing in the heart of %s.  It's all very clean, but there are no reflective surfaces - every window has either been boarded up or slavered with a thick coating of slime to prevent reflections.`n`nLooking around at the state of some of your fellow contestants, you think you can see why.`n", $city, $city);
			$args['schemas']['text'] = "module-racemutant";
			$args['clock']="`n`7A clock in the village square reads `&%s`7.`n";
			$args['schemas']['clock'] = "module-racemutant";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7A smaller dial beneath reads `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racemutant";
			}
			$args['title']=array("%s, Home of the Mutants", $city);
			$args['schemas']['title'] = "module-racemutant";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racemutant";
			$args['talk']="`n`&Nearby some mutants talk:`n";
			$args['schemas']['talk'] = "module-racemutant";
			$new = get_module_setting("newest-$city", "cities");
			if ($new != 0) {
				$sql =  "SELECT name FROM " . db_prefix("accounts") .
					" WHERE acctid='$new'";
				$result = db_query_cached($sql, "newest-$city");
				$row = db_fetch_assoc($result);
				$args['newestplayer'] = $row['name'];
				$args['newestid']=$new;
			} else {
				$args['newestplayer'] = $new;
				$args['newestid']="";
			}
			if ($new == $session['user']['acctid']) {
				$args['newest']="`n`7You wander around the village, sliding your noodly appendages over every surface, examining it all in great detail.";
			} else {
				$args['newest']="`n`7Wandering the village, touching everything with hideously freaky noodles, is `&%s`7.";
			}
			$args['schemas']['newest'] = "module-racemutant";
			$args['section']="village-$race";
			$args['stablename']="Mike's Chop Shop";
			$args['schemas']['stablename'] = "module-racemutant";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racemutant";
			unblocknav("stables.php");
		}
		break;
	}
	return $args;
}

function racemutant_checkcity(){
	global $session;
	$race="Mutant";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racemutant_run(){

}
?>
