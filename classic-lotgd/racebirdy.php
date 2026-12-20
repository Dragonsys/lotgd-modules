<?php
/* Birdy Race */
/* ver 1.0 */
/*this is my first module*/
/* Victor Clarke => vclarke2004@hotmail.com */
/*to fellow coders: please understand there might be alot of errors due to this is my first module*/
function racebirdy_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Birdy",
		"version"=>"1.3",
		"author"=>"by Victor Clarke (aka Lord Sephiroth), help with my stupid questions from Kalazaar",
		"category"=>"Races",
/*note to self update download link*/
		"download"=>"http://dragonprime.net/index.php?module=Downloads;sa=download;id=1130;mirror=1",
		"settings"=>array(
			"Birdy Race Settings,title",
			"villagename"=>"Name for the Birdy village|Cliff Side",
			"minedeathchance"=>"Percent chance for Birdy to die in the mine,range,0,100,1|20",
			"gemchance"=>"Percent chance for Birdy to find a gem on battle victory,range,0,100,1|5",
			"gemmessage"=>"Message to display when finding a gem|`&Your bridy skills allow your eyes to see the shiney. you found a`%gem`&! w00t w00t!",
			"mindk"=>"How many DKs do you need before the race is available?,int|0",
			"cost"=>"How many Donation points do you need before the race is available?,int|0",
		),
	);
	return $info;
}

function racebirdy_install(){
	
	module_addhook("chooserace");
	module_addhook("setrace");
	module_addhook("newday");
	module_addhook("villagetext");
	module_addhook("travel");
	module_addhook("charstats");
	module_addhook("validlocation");
	module_addhook("moderate");
	module_addhook("changesetting");
	module_addhook("raceminedeath");
	module_addhook("pvpadjust");
	module_addhook("pointsdesc");
	return true;
}

function racebirdy_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Birdy to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Birdy'";
	db_query($sql);
	if ($session['user']['race'] == 'Birdy')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racebirdy_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	//to handle this.
	// It could be passed as a hook arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Birdy";
	$cost = get_module_setting("cost");
	switch($hookname){
	case "pointsdesc":
		if (get_module_setting("mindk")>0 || $cost>0)
		{
			$args['count']++;
			$format = $args['format'];
			$str = translate("The Birdy Race is availiable upon reaching %s Dragon Kills and %s Donation points.");
			$str = sprintf($str, get_module_setting("mindk"),
					get_module_setting("cost"));
			output($format, $str, true);
		}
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
			$args['racesave'] = "you managed to aviod death by using you wings to fly like a mad birdy. You manage by some fluke to get out alive`n";
			$args['schema']="module-racebirdy";
		}
		break;
	case "changesetting":
		// Ignore anything other than villagename setting changes
		if ($args['setting'] == "villagename" && $args['module']=="racebirdy") {
			if ($session['user']['location'] == $args['old'])
				$session['user']['location'] = $args['new'];
			$sql = "UPDATE " . db_prefix("accounts") .
				" SET location='" . $args['new'] .
				"' WHERE location='" . $args['old'] . "'";
			db_query($sql);
			if (is_module_active("cities")) {
				$sql = "UPDATE " . db_prefix("module_userprefs") .
					" SET value='" . $args['new'] .
					"' WHERE modulename='cities' AND setting='homecity'" .
					"AND value='" . $args['old'] . "'";
				db_query($sql);
			}
		}
		break;
	case "charstats":
		if ($session['user']['race']==$race){
			addcharstat("Vital Info");
			addcharstat("Race", translate_inline($race));
		}
		break;
	case "chooserace":
		$pointsavailable = $session['user']['donation'] - $session['user']['donationspent'];
		if ($session['user']['dragonkills'] < get_module_setting("mindk") || get_module_setting("cost") > $pointsavailable)
			break;
		output("<a href='newday.php?setrace=Birdy$resline'> it is a newday and your wings are all rested and ready for a new day of fighting`n`n",$city, true);
		addnav("`5Birdy`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){ // it helps if you capitalize correctly
			output("`&As a Birdy, you are a natural fighter and your claw are very sharp.`n");
			output("You gain extra defense!`n");
			output("you great vision allows you to see gems better.`n");
			output("You gain extra gems due to your great vision!");
			$session['user']['donationspent'] = $session['user']['donationspent'] + $cost;
			if (is_module_active("cities")) {
				if ($session['user']['dragonkills']==0 &&
						$session['user']['age']==0){
					//new farmthing, set them to wandering around this city.
					set_module_setting("newest-$city",
							$session['user']['acctid'],"cities");
				}
				set_module_pref("homecity",$city,"cities");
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
			debuglog("found a gem when slaying a monster, for being a nice birdy.");
		}
		break;
	
	case "creatureencounter":
		if ($session['user']['race']==$race){
			racebirdy_checkcity();
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			racebirdy_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`@Sharp Claws`0",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/2))/<defense>)):0)",
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-racebirdy",
				)
			);
		}
		break;
	case "validlocation":
        if (is_module_active("cities"))
            $args[$city]="village-$race";
        break;
    case "moderate":
        if (is_module_active("cities"))
            $args["village-$race"]="City of $city";
        break;
    case "travel":
        $capital = getsetting("villagename", LOCATION_FIELDS);
        if ($session['user']['location']==$capital){
            addnav("Safer Travel");
            addnav(substr($city,0,1)."?Go to $city","runmodule.php?module=cities&op=travel&city=$city");
        }elseif ($session['user']['location']!=$city){
            addnav("More Dangerous Travel");
            addnav(substr($city,0,1)."?Go to $city","runmodule.php?module=cities&op=travel&city=$city&d=1");
        }
        if ($session['user']['superuser'] & SU_EDIT_USERS){
            addnav("Superuser");
            addnav("Go to $city","runmodule.php?module=cities&op=travel&city=$city&su=1");
        }
        break;       
    case "villagetext":
        racebirdy_checkcity();
        if ($session['user']['location'] == $city){
            $args['text']="$`c`@`b$city, well the name pretty much describes itself. everything in this town are run by birds and winged creatures.`n";
            $args['clock']="`n You see a egg shaped clock and it is `^%s. You then fly off and finish what else you need to do today`n";
            $args['title']="$city";
            $args['sayline']="sqwaks";
            $args['talk']="`n`^In a rather large cave there is a large gathering area and there are many other birds there at the moment:`n";
            $new = get_module_setting("newest-$city", "cities");
			}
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
                $args['newest']="`n`The chirping noises make you feel at home as you fly the around `@`b$city";
            } else {
                $args['newest']=" `^%s`2 is flying around, and running away from george because they knocked him off gaurd tower.";
            }
			$args['schemas']['newest'] = "module-racebirdy";
			$args['section']="village-$race";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-racebirdy";
        break;
	}

	return $args;
}

function racebirdy_checkcity(){
	global $session;
	
	$race="Birdy";
	$city=get_module_setting("villagename");
	
	if ($session['user']['race']==$race && is_module_active("cities")){
        //if they're this race and their home city isn't right, set it up.
        if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
            set_module_pref("homecity",$city,"cities");
        }
    }   
	return true;
}

function racebirdy_run(){
}
?>