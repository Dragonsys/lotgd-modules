<?php

function racemidget_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Midget",
		"version"=>"1.0",
		"author"=>"Dan Hall, based on the Humans race by Eric Stevens",
		"category"=>"Races",
		"download"=>"fix this",
		"settings"=>array(
			"Midget Race Settings,title",
			"villagename"=>"Name for the midget village|Squat",
			"minedeathchance"=>"Chance for midgets to die in the mine,range,0,100,1|90",
			"bonus"=>"Turns penalty for having stubby little legs?,range,1,4,1|0",
			"mindk"=>"How many DKs do you need before the race is available?,int|2",
			"favormod"=>"Modificator for get or lose additional favors at gravefights,int|0.3",
		),
		"prefs" => array(
			"Specialty - Midget Rage user prefs,title",
			"skill"=>"Points in Midget Rage,int|0",
			"uses"=>"How many uses of Midget Rage,int|0",
		),
	);
	return $info;
}

function racemidget_install(){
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

function racemidget_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Midget to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Midget'";
	db_query($sql);
	if ($session['user']['race'] == 'Midget')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racemidget_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Midget";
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
		if ($args['setting'] == "villagename" && $args['module']=="racemidget") {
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
		output("`0<a href='newday.php?setrace=$race$resline'>You don't have a television.</a>  You live in a hole in the ground, marinating in your own filth and swigging can after can of White Lightning cider, while furtling for odd change between the cushions of your rancid, urine-stained sofa.`n`n", $city, true);
		addnav("`&Midget`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`&No, you're not a chav.  You're a Midget.  Now, there's nothing inherently wrong with midgets, mind - it's just that you're the bad sort, the Improbable sort, the sort that's been recycled by the Improbability Drive from the remains of your once-human corpse and injected with an unhealthy dose of bitterness and insanity to boot.  You're a nasty little bugger and nobody likes you.`n`nYou have Freakish Midget Strength, which makes you a tough customer.  You're also easily missed, and very fast over short distances, which makes it very hard for people to punch you RIGHT IN YOUR STUPID FACE.  You're also a money-grubbing bastard, which will result in far more Requisition from jungle fights as you find tokens on the ground that the less vertically-challenged have missed.  However, your biggest asset is also your biggest downfall - your stubby little legs make you tire quickly.  You're useless at travelling, and you have far fewer turns than other races.  Also, your aura of concentrated madness makes it hard for people to like you, so you have less Favour than other races.  Your charm isn't as low as you'd expect, though - you're cute and cuddly if people hold their noses and squint, and folks suspect that big things come in small packages, if you know what I mean.");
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
			racemidget_checkcity();
			$bonus = get_module_setting("bonus");
			$args['turnstoday'] .= ", Race (midget): $bonus";
			$session['user']['turns']-=$bonus;
			output("`n`&Because you have `7Stubby Little Midget Legs`&, you lose `^four`& jungle fights for today.  Also, nobody likes you.`n`0", $word, $bonus==1?$fight:$fights);
			apply_buff("racialbenefit1",array(
				"name"=>"`7Freakish Midget Strength`0",
				"atkmod"=>"1.3",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racemidget",
				)
			);
			apply_buff("racialbenefit2",array(
				"name"=>"`7Easily Missed`0",
				"defmod"=>"1.3",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racemidget",
				)
			);
			apply_buff("racialbenefit3",array(
				"name"=>"`7Money-Grubbing Bastard`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racemidget",
				)
			);
			apply_buff("racialbenefit4",array(
				"name"=>"`7Cuddly but Insane`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"tempstat-charm"=>"- floor(<charm>/2)",
				"schema"=>"module-racemidget",
				)
			);
			set_module_pref("uses",1);
		}
		break;
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			racemidget_checkcity();
			$args['creaturegold']=round($args['creaturegold']*1.2,0);
		}
		break;
		case "battle-victory":
			if ($session['user']['race']==$race && $session['user']['alive']==false){
			$favormod=get_module_setting("favormod");
			$badexp=$args['creatureexp'];
			$favormod=round ($badexp*$favormod);
			$session['user']['deathpower']-=$favormod;
		output("The Watcher looks out over you and sneers at your stubby little Midget form.  You lose %s favour with her because nobody likes you, you filthy little midget.  Better get used to it.`n`n",$favormod);
	}
	break;

	case "fightnav-specialties":
		if ($session['user']['race'] == $race) {
			$uses = get_module_pref("uses");
			$script = $args['script'];
			if ($uses>=1){
				addnav(array("`4Midget Rage`0", 1),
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
						apply_buff("midgetrage", array(
							"startmsg"=>"`4Bug-eyed, screaming and foaming at the mouth like a Daily Mail columnist talking about Political Correctness Gone Mad, you fly into a terrifying Midget Rage!",
							"name"=>"`^Midget Rage`0",
							"rounds"=>5,
							"atkmod"=>2,
							"wearoff"=>"`4You feel yourself coming down from your Midget Rage.`0",
							"schema"=>"module-racemidget"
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
		$args['available']=($args['available']-10);
		}
		break;
	case "villagetext":
		racemidget_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, Home of the Midgets`b`c`n`7You are standing in the heart of %s.  Man, this place has gone downhill.`n`nRusted-out cars compete for space with empty cider cans, and there's a general atmosphere of meanness about.  Piles of dead skunks and excrement lie steaming and glistening by the side of the road.  All the windows are broken, and the whole place could do with a good scrubbing, but there's no chance for investment around here - there is truth in the rumour that copper wire was invented by two Midgets fighting over a penny.`n", $city, $city);
			$args['schemas']['text'] = "module-racemidget";
			$args['clock']="`n`7From the strength of the overpowering odour, you reason that it is approximately `&%s`7.`n";
			$args['schemas']['clock'] = "module-racemidget";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7Written in blood on a nearby wall is `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racemidget";
			}
			$args['title']=array("%s, Home of the Midgets", $city);
			$args['schemas']['title'] = "module-racemidget";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racemidget";
			$args['talk']="`n`&Nearby some midgets stand around smoking hand-rolled cigarettes, using a decomposing chicken carcass as an ashtray.  Occasionally they shout at each other in irritating, squeaky voices:`n";
			$args['schemas']['talk'] = "module-racemidget";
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
				$args['newest']="`n`7As you wander your new home, you feel your jaw dropping at just how ghastly everything is.";
			} else {
				$args['newest']="`n`7Wandering the village, gawping at the state of disarray and looking as though someone had just dumped a boxfull of dead rats on their kitchen table is `&%s`7.";
			}
			$args['schemas']['newest'] = "module-racemidget";
			$args['section']="village-$race";
			$args['stablename']="Mike's Chop Shop";
			$args['schemas']['stablename'] = "module-racemidget";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racemidget";
			unblocknav("stables.php");
		}
		break;
	}
	return $args;
}

function racemidget_checkcity(){
	global $session;
	$race="Midget";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racemidget_run(){

}
?>
