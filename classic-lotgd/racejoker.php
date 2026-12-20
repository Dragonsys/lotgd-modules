<?php

function racejoker_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Joker",
		"version"=>"1.0",
		"author"=>"Dan Hall, based on the Humans race by Eric Stevens",
		"category"=>"Races",
		"download"=>"fix this",
		"settings"=>array(
			"Joker Race Settings,title",
			"villagename"=>"Name for the joker village|AceHigh",
			"minedeathchance"=>"Chance for Jokers to die in the mine,range,0,100,1|90",
			"mindk"=>"How many DKs do you need before the race is available?,int|7",
			"uses"=>"How many uses of Powers of Improbability are awarded at NewDay,int|2",
			),
		"prefs" => array(
			"Specialty - Joker Talents User Prefs,title",
			"skill"=>"Points in Joker Talents,int|0",
			"uses"=>"How many uses of Joker Talents are awarded at NewDay,int|0",
			"travel"=>"Joker Travel Points,int|5",
		),
	);
	return $info;
}

function racejoker_install(){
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
	module_addhook("newday-intercept");
	module_addhook("village");
	module_addhook("forest");
	module_addhook("count-travels");
	module_addhook("fightnav-specialties");
	module_addhook("apply-specialties");
	return true;
}

function racejoker_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Joker to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Joker'";
	db_query($sql);
	if ($session['user']['race'] == 'Joker')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racejoker_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Joker";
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
		if ($args['setting'] == "villagename" && $args['module']=="racejoker") {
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
		output("`0<a href='newday.php?setrace=$race$resline'>You roll your die.</a> \"I see,\" you whisper in a Victorian English accent, watching the dots shift and multiply.  \"So there will be `iso`i many new ones.\"`nYou pick up your die. \"Now, to decide what to `ido`i with all of them...\"`n`n", $city, true);
		addnav("`&Joker`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;

	case "setrace":
		if ($session['user']['race']==$race){
			output("`&You are a Joker.  You have a very strange and erratic sense of humour, and a penchant for gambling.  Your body is infused with Improbability, and although your outward appearance may remain constant with each day, your abilities will strengthen or weaken according to the whim of the Improbability Drive - and to the whims of your own madness, of course.");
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
			racejoker_checkcity();
			set_module_pref("uses",get_module_setting("uses"));
			$bonus = (e_rand(1,10)) - 5;
			$session['user']['turns']+=$bonus;
			$jokerattack = (e_rand(1,20))/10;
			$jokerdefence = (e_rand(1,20))/10;
			$jokergold = (e_rand(1,20))/10;
			$jokercharm = (e_rand(1,20))/10;
			set_module_pref("travel", (e_rand(1,20)-10));
			$jokerregen = 0;
			$jokerregenchance = e_rand(1,100);
			if ($jokerregenchange>80) {
				$jokerregen = 5-(e_rand(1,10));
			}
			output("`n`&The Improbability running through your veins determines that your turns for today will be affected by %s...`n`0", $bonus);
			apply_buff("racialbenefit1",array(
				"atkmod"=>$jokerattack,
				"defmod"=>$jokerdefence,
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racejoker",
				)
			);
			if ($jokerregen<0){
				output("`n`&Today is a bad day.  Your internal organs appear to have shifted themselves into a rather unfortunate configuration.  Internal bleeding will cause you to lose some hitpoints with every round of battle.`n`0");
				apply_buff("racialbenefit3",array(
					"regen"=>$jokerregen,
					"allowinpvp"=>1,
					"allowintrain"=>1,
					"rounds"=>-1,
					"effectmsg"=>"`#Your internal bleeding causes you to lose {damage} hit points...`0",
					"schema"=>"module-racejoker",
				)
			);
			}
			if ($jokerregen>0){
				output("`n`&Today is a good day.  You appear to have discovered the secret of cellular regeneration.  You will gain hitpoints in every battle.`n`0");
				apply_buff("racialbenefit3",array(
					"regen"=>$jokerregen,
					"allowinpvp"=>1,
					"allowintrain"=>1,
					"rounds"=>-1,
					"effectmsg"=>"`#Your accelerated cellular regeneration causes you to gain {damage} hit points...`0",
					"schema"=>"module-racejoker",
				)
			);
			}
		}
		break;

	case "fightnav-specialties":
		if ($session['user']['race'] == $race) {
			$uses = get_module_pref("uses");
			$script = $args['script'];

			if ($uses>=1){
				addnav(array("`bPowers of Improbability (%s uses left)`b`0", $uses),"");
			}
			if ($uses>=1){
				addnav(array("`4Re-Roll the Dice`0"),
						$script."op=fight&skill=$spec&l=1", true);
				}
			if ($uses>=1){
				addnav(array("`4Cast Down`0"),
						$script."op=fight&skill=$spec&l=2", true);
				}
			if ($uses>=1){
				addnav(array("`4Vanish`0"),
						$script."op=fight&skill=$spec&l=3", true);
				}
			if ($uses>=1){
				addnav(array("`4Drain`0", $uses),
						$script."op=fight&skill=$spec&l=4", true);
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
						output("You concentrate all of your influence over Improbable Island's strange energy into your own body.`n`nYou feel soft, wet crunches, hard grinding, painful tearing and smooth slithering as bones, muscles and organs shift themselves around beneath your skin.`n`nYou have re-rolled your life.`n");
						$jokerattack = (e_rand(1,20))/10;
						$jokerdefence = (e_rand(1,20))/10;
						$jokerregen = 0;
						$jokerdecrement = 1;
						$jokerregenchance = e_rand(1,100);
						set_module_pref("travel", (e_rand(1,20)-10));
						if ($jokerregenchange>80) {
							$jokerregen = 5-(e_rand(1,10));
						}
						apply_buff("racialbenefit1",array(
							"atkmod"=>$jokerattack,
							"defmod"=>$jokerdefence,
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racejoker",
							)
						);
						if ($jokerregenchance>80){
							if ($jokerregen<0){
								output("`n`&Oh dear.  Your internal organs appear to have shifted themselves into a rather unfortunate configuration.  Internal bleeding will cause you to lose some hitpoints with every round of battle.`n`0");
								apply_buff("racialbenefit3",array(
									"regen"=>$jokerregen,
									"allowinpvp"=>1,
									"allowintrain"=>1,
									"rounds"=>-1,
									"effectmsg"=>"`#Your internal bleeding causes you to lose {damage} hit points...`0",
									"schema"=>"module-racejoker",
								)
							);
							}
							if ($jokerregen>0){
								output("`n`&You appear to have discovered the secret of cellular regeneration.  You will gain hitpoints in every battle.`n`0");
								apply_buff("racialbenefit3",array(
									"regen"=>$jokerregen,
									"allowinpvp"=>1,
									"allowintrain"=>1,
									"rounds"=>-1,
									"effectmsg"=>"`#Your accelerated cellular regeneration causes you to gain {damage} hit points...`0",
									"schema"=>"module-racejoker",
								)
							);
							}
						}
						if ($jokerregenchance<80){
							output("`n`&Your internal organs appear to have shifted themselves into a rather unfortunate configuration.  Internal bleeding will cause you to lose some hitpoints with every round of battle.`n`0");
							apply_buff("racialbenefit3",array(
								"rounds"=>-1,
								"schema"=>"module-racejoker",
							)
						);
						}
						set_module_pref("uses",get_module_pref("uses")-$jokerdecrement);
					break;
					case 2:
						$jokerdecrement = 1;
						apply_buff('castdown', array(
							"startmsg"=>"`4You point your finger at {badguy} and mutter something under your breath.",
							"name"=>"`^Cast Down",
							"rounds"=>1,
							"minioncount"=>1,
							"minbadguydamage"=>"round(<attack>*1.0,0);",
							"maxbadguydamage"=>"round(<attack>*2.0,0);",
							"effectmsg"=>"`4{badguy}`4 is hit by an invisible force that seems as big as a train, causing `^{damage}`4 damage!",
							"schema"=>"module-racejoker"
						));
						set_module_pref("uses", get_module_pref("uses") - $jokerdecrement);
					break;
					case 3:
						$jokerdecrement = 1;
						apply_buff('vanish', array(
							"startmsg"=>"`4You pause, smile at {badguy}, and simply vanish.",
							"name"=>"`^Vanish",
							"rounds"=>5,
							"wearoff"=>"Your concentration is broken, and you reappear before your enemy.",
							"roundmsg"=>"{badguy} whirls around, terrified, lunging desperately towards its invisible attacker.",
							"badguyatkmod"=>0,
							"schema"=>"module-racejoker"
						));
						set_module_pref("uses",get_module_pref("uses")-$jokerdecrement);
					break;
					case 4:
						$jokerdecrement = 1;
						apply_buff('drain', array(
							"startmsg"=>"`4You open your mouth, aim it towards {badguy}, and inhale.",
							"name"=>"`^Drain",
							"rounds"=>3,
							"lifetap"=>0.5,
							"effectmsg"=>"`4The life you suck out of {badguy} heals you for {damage} points.",
							"schema"=>"module-racejoker"
						));
						set_module_pref("uses",get_module_pref("uses")-$jokerdecrement);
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
		$args['available']=($args['available']+get_module_pref("travel"));
		}
		break;
	case "villagetext":
		racejoker_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, Home of the Jokers`b`c`n`7You are standing in the heart of %s.  Though relatively new, this town seems to be prospering.  The houses are built of stone and timber frames, and well-dressed gentlemen and ladies stroll about with impeccable manners.  Every now and then, one of them explodes in an astonishing flash of green light, drawing polite applause from nearby persons.`n", $city, $city);
			$args['schemas']['text'] = "module-racejoker";
			$args['clock']="`n`7The great clockwork readout at the centre of the city reads `&%s`7.`n";
			$args['schemas']['clock'] = "module-racejoker";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7A smaller contraption next to it reads `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racejoker";
			}
			$args['title']=array("%s, Home of the Jokers", $city);
			$args['schemas']['title'] = "module-racejoker";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racejoker";
			$args['talk']="`n`&Nearby some people converse:`n";
			$args['schemas']['talk'] = "module-racejoker";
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
				$args['newest']="`n`7As you wander your new home, you feel your jaw dropping at the wonders around you.";
			} else {
				$args['newest']="`n`7Wandering the village, jaw agape, is `&%s`7.";
			}
			$args['schemas']['newest'] = "module-racejoker";
			$args['section']="village-$race";
			$args['stablename']="Mike's Chop Shop";
			$args['schemas']['stablename'] = "module-racejoker";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racejoker";
			unblocknav("stables.php");
		}
		break;
	}
	return $args;
}

function racejoker_checkcity(){
	global $session;
	$race="Joker";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racejoker_run(){

}
?>
