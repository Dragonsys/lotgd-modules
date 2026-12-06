<?php

function racekittymorph_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Kittymorph",
		"version"=>"1.0",
		"author"=>"Dan Hall, based on the Humans race by Eric Stevens",
		"category"=>"Races",
		"download"=>"fix this",
		"settings"=>array(
			"Kittymorph Race Settings,title",
			"villagename"=>"Name for the kittymorph village|Kittania",
			"minedeathchance"=>"Chance for kittymorphs to die in the mine,range,0,100,1|90",
			"bonus"=>"Turns penalty for being a Kittymorph?,range,1,3,1|0",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
			"favormod"=>"Modificator for get or lose additional favors at gravefights,int|0.2",
		),
		"prefs" => array(
			"Specialty - Kittymorph Nude Fighting user prefs,title",
			"skill"=>"Points in Kittymorph Nude Fighting,int|0",
			"uses"=>"How many uses of Kittymorph Nude Fighting,int|0",
		),
	);
	return $info;
}

function racekittymorph_install(){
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

function racekittymorph_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Kittymorph to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Kittymorph'";
	db_query($sql);
	if ($session['user']['race'] == 'Kittymorph')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racekittymorph_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Kittymorph";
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
		if ($args['setting'] == "villagename" && $args['module']=="racekittymorph") {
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
		output("`0<a href='newday.php?setrace=$race$resline'>You're not even watching the television.</a>  You bat the mouse back and forth between your hands, catching it, letting it go, catching it again.  Then you take a nap. `n`n", $city, true);
		addnav("`&Kittymorph`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`&You're a Kittymorph.  The Improbability Drive blew you up, but - for reasons known only to itself, if that - put you back together again, splicing you in with one of Crazy Audrey's kittens.  You're fast, slender, adorable, and vicious.  You also need to nap frequently.`n`nAt the cost of slightly lower defense and fewer turns than your counterparts, you have a higher attack rating, gather more charm than other characters and can travel further in a single day.  Also, the Watcher loves you, so you'll be able to get back in the game more quickly after being knocked out.");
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
			racekittymorph_checkcity();
			$bonus = get_module_setting("bonus");
			$one = translate_inline("an");
			$two = translate_inline("two");
			$three = translate_inline("three");
			$word = $bonus==1?$one:$bonus==2?$two:$three;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");

			$args['turnstoday'] .= ", Race (kittymorph): $bonus";
			$session['user']['turns']-=$bonus;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");
			output("`n`&Because you are a Kittymorph and as such `7easily distracted`&, you lose `^%s`& jungle fights for today in order to nap and eat small creatures.`n`0", $word, $bonus==1?$fight:$fights);
			apply_buff("racialbenefit1",array(
				"name"=>"`7Slender`0",
				"defmod"=>"0.8",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racekittymorph",
				)
			);
			apply_buff("racialbenefit2",array(
				"name"=>"`7Claws`0",
				"atkmod"=>"1.2",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racekittymorph",
				)
			);
			apply_buff("racialbenefit3",array(
				"name"=>"`7Photogenic`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racekittymorph",
				)
			);
			apply_buff("racialbenefit4",array(
				"name"=>"`7Adorable`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"tempstat-charm"=>"+ floor(<charm>/5)",
				"schema"=>"module-racekittymorph",
				)
			);
			set_module_pref("uses",2);
		}
		break;
		case "battle-victory":
			if ($session['user']['race']==$race && $session['user']['alive']==false){
			$favormod=get_module_setting("favormod");
			$badexp=$args['creatureexp'];
			$favormod=round ($badexp*$favormod);
			$session['user']['deathpower']+=$favormod;
		output("The Watcher looks out at you and smiles, her heart warming.  You gain %s favour with her over what is displayed below, because you're just so cute.`n`n",$favormod);
	}
	break;

	case "fightnav-specialties":
		if ($session['user']['race'] == $race) {
			$uses = get_module_pref("uses");
			$script = $args['script'];
			if ($uses>=1){
				addnav(array("`4Nude Fighting (%s uses left)`0", $uses),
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
						apply_buff("nudefighting", array(
							"startmsg"=>"`4With the practiced skill of all Kittymorph exhibitionists, you burst out of your armour and fight stark naked!",
							"name"=>"`^Nude Fighting`0",
							"rounds"=>3,
							"atkmod"=>"max(1,<charm>/100);",
							"badguydefmod"=>0.5,
							"effectmsg"=>"`4You feel the air rush through your liberated fur as you pummel your ridiculously distracted foe!",
							"wearoff"=>"`4Realising just how chilly it is, you dress quickly.`0",
							"schema"=>"module-racekittymorph"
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
		$args['available']=($args['available']+5);
		}
		break;
	case "villagetext":
		racekittymorph_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, Home of the Kittymorphs`b`c`n`7You are standing in the heart of %s.  Though officially registered as a city, it only earned that title because there were so many sentient creatures living there.`n`nIn reality, the city is a very basic affair, little more than a pack living together in common conditions.  Kittymorphs are a little too lazy to build much.`n", $city, $city);
			$args['schemas']['text'] = "module-racekittymorph";
			$args['clock']="`n`7From the position of the sun in the sky, you reckon it's about `&%s`7.`n";
			$args['schemas']['clock'] = "module-racekittymorph";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7Scrawled in dust on the floor is the current date, `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racekittymorph";
			}
			$args['title']=array("%s, Home of the Kittymorphs", $city);
			$args['schemas']['title'] = "module-racekittymorph";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racekittymorph";
			$args['talk']="`n`&Nearby some kittymorphs talk:`n";
			$args['schemas']['talk'] = "module-racekittymorph";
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
			$args['schemas']['newest'] = "module-racekittymorph";
			$args['section']="village-$race";
			$args['stablename']="Mike's Chop Shop";
			$args['schemas']['stablename'] = "module-racekittymorph";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racekittymorph";
			unblocknav("stables.php");
		}
		break;
	}
	return $args;
}

function racekittymorph_checkcity(){
	global $session;
	$race="Kittymorph";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racekittymorph_run(){

}
?>
