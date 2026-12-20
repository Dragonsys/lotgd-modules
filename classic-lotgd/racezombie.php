<?php

function racezombie_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Zombie",
		"version"=>"1.0",
		"author"=>"Dan Hall, based on the Humans race by Eric Stevens",
		"category"=>"Races",
		"download"=>"fix this",
		"settings"=>array(
			"Zombie Race Settings,title",
			"villagename"=>"Name for the zombie village|New Pittsburgh",
			"minedeathchance"=>"Chance for zombies to die in the mine,range,0,100,1|90",
			"bonus"=>"How many extra forest fights for zombies?,range,1,3,1|0",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
			"favormod"=>"Modificator for get or lose additional favors at gravefights,int|0.3",
		),
		"prefs" => array(
			"Specialty - Om Nom Nom user prefs,title",
			"skill"=>"Points in Om Nom Nom,int|0",
			"uses"=>"How many uses of Om Nom Nom,int|0",
		),
	);
	return $info;
}

function racezombie_install(){
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("villagetext");
	module_addhook("stabletext");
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

function racezombie_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Zombie to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Zombie'";
	db_query($sql);
	if ($session['user']['race'] == 'Zombie')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racezombie_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Zombie";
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
		if ($args['setting'] == "villagename" && $args['module']=="racezombie") {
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
		output("`0<a href='newday.php?setrace=$race$resline'>You stare at the flickering box.</a>  You know that it means that new humans will arrive soon.`n\"BRAAAAAAINS,\" you ponder. \"FRIEEEEEENDS,\" you suppose.`n\"BRAAAAINS. FRIEEEENDS. FOOOOODS. HUUUUUUUUUUGS.\"`nYou sit and contemplate your dilemma for a little while, idly picking at the flappy bits of skin on your face.", true);
		addnav("`&Zombie`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`&You're a Zombie, and you stink.  You're slow, clumsy and ugly as all hell.  Fortunately, you feel no pain, have the rugged determination of the terminally stupid, and a knack for finding shiny things.`n`nAt the cost of charm, travel and attack points, you gain extra defence, turns and Requisition from jungle fights.");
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
			racezombie_checkcity();
			$bonus = get_module_setting("bonus");
			$one = translate_inline("an");
			$two = translate_inline("two");
			$three = translate_inline("three");
			$word = $bonus==1?$one:$bonus==2?$two:$three;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");

			$args['turnstoday'] .= ", Race (zombie): $bonus";
			$session['user']['turns']+=$bonus;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");
			output("`n`&Because you are `7untiring`&, you gain `^%s extra`& jungle fights for today!`n`0", $word, $bonus==1?$fight:$fights);
			apply_buff("racialbenefit1",array(
				"name"=>"`7No Pain`0",
				"defmod"=>"1.2",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racezombie",
				)
			);
			apply_buff("racialbenefit2",array(
				"name"=>"`7Clumsy`0",
				"atkmod"=>"0.8",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racezombie",
				)
			);
			apply_buff("racialbenefit3",array(
				"name"=>"`7Likes the Shiny`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racezombie",
				)
			);
			apply_buff("racialbenefit4",array(
				"name"=>"`7Smelly`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"tempstat-charm"=>"- floor(<charm>/2)",
				"schema"=>"module-racezombie",
				)
			);
			set_module_pref("uses",2);
		}
		break;
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racezombie_checkcity();
			$args['creaturegold']=round($args['creaturegold']*1.2,0);
		}
		break;
		case "battle-victory":
			if ($session['user']['race']==$race && $session['user']['alive']==false){
			$favormod=get_module_setting("favormod");
			$badexp=$args['creatureexp'];
			$favormod=round ($badexp*$favormod);
			$session['user']['deathpower']-=$favormod;
		output("The Watcher looks out over you and scowls at your unphotogenic appearance.  You lose %s favour with her because of your overpowering stench, you filthy zombie.`n`n",$favormod);
	}
	break;

	case "fightnav-specialties":
		if ($session['user']['race'] == $race) {
			$uses = get_module_pref("uses");
			$script = $args['script'];
			if ($uses>=1){
				addnav(array("`4Om Nom Nom`0 (%s uses left)", $uses),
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
						apply_buff("omnomnom", array(
							"startmsg"=>"`4You stagger towards your foe, completely letting down your guard, your hunger for warm flesh overpowering you!`nYour mouth hangs open, and you chant the ancient, familiar battle cry of the Zombies...`n`nOM. NOM. NOM. NOM.`0`n`n",
							"name"=>"`^Om Nom Nom`0",
							"rounds"=>-1,
							"defmod"=>0.5,
							"lifetap"=>0.5,
							"effectmsg"=>"`4OM NOM NOM.  You gobble hungrily at your foe's flesh, healing for {damage} points in the process.`0",
							"expireafterfight"=>1,
							"schema"=>"module-racezombie"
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
	case "count-travels":
		if ($session['user']['race']== $race){
		$args['available']=($args['available']-5);
		}
		break;
	case "villagetext":
		racezombie_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, Home of the Zombies`b`c`n`7You are standing in the heart of %s.  This place used to be populated almost entirely by humans, but... well, you know zombies.`n`nThe stench of rotten flesh hangs in the air.  Picking at the flappy bits on your neck, you notice a group of other zombies conversing in grunts and moans around an old horse trough.`n", $city, $city);
			$args['schemas']['text'] = "module-racezombie";
			$args['clock']="`n`7From the strength of the overpowering odour, you reason that it is approximately `&%s`7.`n";
			$args['schemas']['clock'] = "module-racezombie";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7Written in blood on a nearby wall is `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racezombie";
			}
			$args['title']=array("%s, Home of the Zombies", $city);
			$args['schemas']['title'] = "module-racezombie";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racezombie";
			$args['talk']="`n`&Nearby some zombies talk:`n";
			$args['schemas']['talk'] = "module-racezombie";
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
				$args['newest']="`n`7As you wander your new home, you feel your jaw dropping at the wonderful smells around you.";
			} else {
				$args['newest']="`n`7Wandering the village, jaw agape, is `&%s`7.";
			}
			$args['schemas']['newest'] = "module-racezombie";
			$args['section']="village-$race";
			$args['stablename']="Mike's Chop Shop";
			$args['schemas']['stablename'] = "module-racezombie";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racezombie";
			unblocknav("stables.php");
		}
		break;
	}
	return $args;
}

function racezombie_checkcity(){
	global $session;
	$race="Zombie";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racezombie_run(){

}
?>
