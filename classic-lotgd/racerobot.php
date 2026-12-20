<?php

function racerobot_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Robot",
		"version"=>"1.0.1",
		"author"=>"Dan Hall, based on the Humans race by Eric Stevens",
		"category"=>"Races",
		"download"=>"fix this",
		"settings"=>array(
			"Robot Race Settings,title",
			"villagename"=>"Name for the robot village|Cyber City 404",
			"minedeathchance"=>"Chance for Robots to die in the mine,range,0,100,1|90",
			"bonus"=>"How many extra forest fights for robots?,range,1,3,1|0",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
		),
		"prefs" => array(
			"Specialty - Robot Talents User Prefs,title",
			"skill"=>"Points in Robot Talents,int|0",
			"uses"=>"How many uses of Robot Talents are awarded at NewDay,int|0",
			"reset"=>"Reset speciality?,bool|1",
			"status"=>"Overclocked or Underclocked value,int|0",
			"overdrive"=>"Use of Overdrive available,int|0"
		),
	);
	return $info;
}

function racerobot_install(){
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

function racerobot_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Robot to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Robot'";
	db_query($sql);
	if ($session['user']['race'] == 'Robot')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racerobot_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Robot";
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
		if ($args['setting'] == "villagename" && $args['module']=="racerobot") {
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
		output("`0<a href='newday.php?setrace=$race$resline'>You present the television with a mechanical grin. \"AAAAH,\" you mutter in a poorly-synthesized 8-bit drawl, \"NEW HUMANS. NEW FRIENDS TO PLAY WITH.\"`nYou draw a sharpening stone over your already razor-sharp metal pincers. \"I MUST MAKE THEM FEEL... WELCOME.\" ", $city, true);
		addnav("`&Robot`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			output("`&As a robot, your fragile frame cannot take much damage - however, you have the ability to rebuild and modify your body on-the-fly.  You will regenerate hit points with every round of combat, and you can change your Implant once per day.  However, your complex machinery cannot be comprehended by local mechanics or healers.");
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
	case "newday-intercept":
		if(get_module_pref("reset")){
			global $session;
			$session['user']['specialty'] = "";
			set_module_pref("reset",0);
			output("`#SYSTEM MESSAGE - FIRMWARE RECONFIGURATION SUBROUTINE INITIALISED.  LIST OF IMPLANTS AVAILABLE FOR EMULATION DISPLAYED BELOW.  AWAITING INPUT.`n`nADVISORY MESSAGE - PROFICIENCY IN USE OF CURRENTLY-EMULATED IMPLANT WILL BE RETAINED.`n`n`0");
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racerobot_checkcity();
			$bonus = get_module_setting("bonus");
			$one = translate_inline("an");
			$two = translate_inline("two");
			$three = translate_inline("three");
			$word = $bonus==1?$one:$bonus==2?$two:$three;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");

			$args['turnstoday'] .= ", Race (robot): $bonus";
			$session['user']['turns']+=$bonus;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");
			output("`n`&Because you are `7untiring`&, you gain `^%s extra`& jungle fights for today!`n`0", $word, $bonus==1?$fight:$fights);
			apply_buff("racialbenefit1",array(
				"name"=>"`7Lightweight Frame`0",
				"defmod"=>"0.6",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racerobot",
				)
			);
			apply_buff("racialbenefit2",array(
				"name"=>"`7Fists of Steel`0",
				"atkmod"=>"1.25",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racerobot",
				)
			);
			apply_buff("racialbenefit3",array(
				"name"=>"`7Auto-Repair Subroutine`0",
				"regen"=>"ceil(<level>/3);",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"effectmsg"=>"`#SYSTEM MESSAGE: {damage} POINTS OF DAMAGE AUTO-REPAIRED`0",
				"schema"=>"module-racerobot",
				)
			);
			apply_buff("racialbenefit4",array(
				"name"=>"`7Cold`0",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"tempstat-charm"=>"- floor(<charm>*0.8)",
				"schema"=>"module-racerobot",
				)
			);
			set_module_pref("reset",1);
			set_module_pref("uses", 4);
			set_module_pref("status", 2);
			set_module_pref("overdrive", 1);
		}
		break;

	case "fightnav-specialties":
		if ($session['user']['race'] == $race) {
			$uses = get_module_pref("uses");
			$status = get_module_pref("status");
			$overdrive = get_module_pref("overdrive");
			$script = $args['script'];
			if ($uses>=1){
				addnav(array("Power Configuration`0", $uses),"");
			if ($status==2){
				addnav(array("`4Overclock`7`0", 1),
						$script."op=fight&skill=$spec&l=1", true);
				addnav(array("`4Underclock`7`0", 1),
						$script."op=fight&skill=$spec&l=2", true);
				}
			if ($status==1){
				addnav(array("`4Reset (currently Underclocked)`7`0", 1),
						$script."op=fight&skill=$spec&l=3", true);
				}
			if ($status==3){
				addnav(array("`4Reset (currently Overclocked)`7`0", 1),
						$script."op=fight&skill=$spec&l=3", true);
				}
			}
			if ($overdrive==1){
				addnav(array("`4Engage OverDrive`0", 1),
						$script."op=fight&skill=$spec&l=5", true);
			}
		}
		break;

	case "apply-specialties":
		if ($session['user']['race'] == $race) {
			$skill = httpget('skill');
			$l = httpget('l');
			$dec = 1;
			if ($skill==$spec){
				if (get_module_pref("uses") >= 1){
					switch($l){
					case 1:
						apply_buff("racialbenefit3",array(
							"startmsg"=>"`#SYSTEM MESSAGE:  OVERCLOCKING IN EFFECT.  REROUTING POWER.  AUTO-REPAIR SUBROUTINE DISABLED`0",
							"name"=>"`7Auto-Repair Subroutine - Disabled`0",
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racerobot",
							)
						);
						apply_buff("racialbenefit2",array(
							"startmsg"=>"`#SYSTEM MESSAGE:  OVERCLOCKING IN EFFECT.  REROUTING POWER.  COMBAT SUBROUTINE ACCELERATED`0",
							"name"=>"`7Fists of Steel - Enhanced`0",
							"atkmod"=>"1.5",
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racerobot",
							)
						);
						set_module_pref("status", '3');
						break;
					case 2:
						apply_buff("racialbenefit3",array(
							"startmsg"=>"`#SYSTEM MESSAGE:  UNDERCLOCKING IN EFFECT.  REROUTING POWER.  AUTO-REPAIR SUBROUTINE ACCELERATED`0",
							"name"=>"`7Auto-Repair Subroutine - Enhanced`0",
							"effectmsg"=>"`#SYSTEM MESSAGE: {damage} POINTS OF DAMAGE AUTO-REPAIRED`0",
							"regen"=>"ceil(<level>);",
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racerobot",
							)
						);
						apply_buff("racialbenefit2",array(
							"startmsg"=>"`#SYSTEM MESSAGE:  UNDERCLOCKING IN EFFECT.  REROUTING POWER.  COMBAT SUBROUTINE DECELERATED`0",
							"name"=>"`7Fists of Steel - Decelerated`0",
							"atkmod"=>"0.8",
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racerobot",
							)
						);
						set_module_pref("status", '1');
						break;
					case 3:
						apply_buff("racialbenefit3",array(
							"startmsg"=>"`#SYSTEM MESSAGE:  POWER REROUTING DISABLED.  SYSTEM RESTORED TO FACTORY SETTINGS`0",
							"name"=>"`7Auto-Repair Subroutine`0",
							"effectmsg"=>"`#SYSTEM MESSAGE: {damage} POINTS OF DAMAGE AUTO-REPAIRED`0",
							"regen"=>"ceil(<level>/3);",
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racerobot",
							)
						);
						apply_buff("racialbenefit2",array(
							"name"=>"`7Fists of Steel`0",
							"atkmod"=>"1.25",
							"allowinpvp"=>1,
							"allowintrain"=>1,
							"rounds"=>-1,
							"schema"=>"module-racerobot",
							)
						);
						set_module_pref("status", '2');
						break;
					case 5:
						apply_buff("overdrive",array(
							"startmsg"=>"`#SYSTEM MESSAGE:  BACKUP BATTERY ENGAGED.  OVERDRIVE ENABLED.`0",
							"name"=>"`4OverDrive`0",
							"regen"=>"<level>",
							"atkmod"=>"1.5",
							"effectmsg"=>"`#SYSTEM MESSAGE:  {damage} POINTS OF DAMAGE AUTO-REPAIRED BY OVERDRIVE SEQUENCE`0",
							"wearoff"=>"`#SYSTEM MESSAGE:  BACKUP BATTERY DEPLETED.  OVERDRIVE DISABLED.",
							"rounds"=>5,
							"schema"=>"module-racerobot",
							)
						);
						set_module_pref("overdrive", '0');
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
		racerobot_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, Home of the Robots`b`c`n`7You are standing in the heart of %s.  Though called a city by outsiders, this stronghold of robots is little more than a glorified scrapyard.  Puddles of rusted, oily water cover the bare, muddy earth, and piles of scrap metal lie here and there.  Some residents are engaged in stilted, mechanical conversation around the well in the village square.`n", $city, $city);
			$args['schemas']['text'] = "module-racerobot";
			$args['clock']="`n`7The great clockwork readout at the centre of the city reads `&%s`7.`n";
			$args['schemas']['clock'] = "module-racerobot";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7A smaller contraption next to it reads `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racerobot";
			}
			$args['title']=array("%s, Home of the Robots", $city);
			$args['schemas']['title'] = "module-racerobot";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racerobot";
			$args['talk']="`n`&Nearby some robots talk:`n";
			$args['schemas']['talk'] = "module-racerobot";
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
			$args['schemas']['newest'] = "module-racerobot";
			$args['section']="village-$race";
			$args['stablename']="Mike's Chop Shop";
			$args['schemas']['stablename'] = "module-racerobot";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racerobot";
			unblocknav("stables.php");
		}
		break;
	case "forest":
		if ($session['user']['race']==$race){
		blocknav("healer.php");
		}
		break;
	case "village":
		if ($session['user']['race']==$race){
		blocknav("healer.php?return=village.php");
		blocknav("runmodule.php?module=bloodbank");
		}
		break;
	}
	return $args;
}

function racerobot_checkcity(){
	global $session;
	$race="Robot";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racerobot_run(){

}
?>
