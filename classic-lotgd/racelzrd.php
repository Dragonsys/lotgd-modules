<?php

function racelzrd_getmoduleinfo(){
    $info = array(
        "name"=>"Race - Lizardman",
        "version"=>"1.01",
        "author"=>"Jonathan Newton",
        "category"=>"Races",
        "download"=>"http://dragonprime.net/users/Ender/racelzrd.zip",
		"vertxtloc"=>"http://dragonprime.net/users/Ender/",
		"description"=>"Race. Buff is Attack + 3",
        "settings"=>array(
            "Lizardman Race Settings,title",
            "villagename"=>"Name for the lizardman village|Xargathus",
            "minedeathchance"=>"Chance for Lizardmen to die in the mine,range,0,100,1|90",
			"mindk"=>"How many DKs do you need before the race is available?,int|0",
        ),
    );
    return $info;
}

function racelzrd_install(){
    module_addhook("chooserace");
    module_addhook("setrace");
    module_addhook("newday");
    module_addhook("villagetext");
    module_addhook("travel");
    module_addhook("charstats");
    module_addhook("validlocation");
	module_addhook("validforestloc");
    module_addhook("moderate");
    module_addhook("changesetting");
    module_addhook("raceminedeath");
	module_addhook("racenames");
    module_addhook("pvpadjust");
    $sql = "UPDATE " . db_prefix("commentary") . " SET section='village-Lizardman' WHERE section='village-Xargathus'";
    db_query($sql);
    return true;
}

function racelzrd_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Lizardman'";
	db_query($sql);
	if ($session['user']['race'] == 'Lizardman')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racelzrd_dohook($hookname,$args){
    //yeah, the $resline thing is a hack.  Sorry, not sure of a better way
    //to handle this.
    global $session,$resline;
    $city = get_module_setting("villagename");
    $race = "Lizardman";
    $lzrd = max(round($session['user']['reptilian strength']),3);
    switch($hookname){
    case "pvpadjust":
        if ($args['race'] == $race) {
            $args['creaturedefense']++;
        }
        break;
    case "raceminedeath":
        if ($session['user']['race'] == $race) {
            $args['chance'] = get_module_setting("minedeathchance");
        }
        break;
	case "racenames":
		$args[$race] = $race;
		break;
    case "changesetting":
        // Ignore anything other than villagename setting changes
        if ($args['setting'] == "villagename") {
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
            addcharstat("Race", $race);
        }
        break;
    case "chooserace":
		if ($session['user']['dragonkills'] < get_module_setting("mindk"))
			break;
        output("<a href='newday.php?setrace=Lizardman$resline'>On the Edge of a Great Desert</a> in the city of `4Xargathus, `1as one of many `!Lizardmen `1fighting with all your siblings to be strongest, protecting yourself from those who have hunted your race to near extinction`n`n`0",$city,true);
        addnav("`!Lizardman`0","newday.php?setrace=Lizardman$resline");
        addnav("","newday.php?setrace=Lizardman$resline");
        break;
    case "setrace":
        if ($session['user']['race']==$race){
            output("`^As a Lizardman, you feel the Strength of Reptiles pulsing through your body.`nYou gain extra attack!");
            if (is_module_active("cities")) {
                if ($session['user']['dragonkills']==0 &&
                        $session['user']['age']==0){
                        
                    set_module_setting("newest-$city",
                            $session['user']['acctid'],"cities");
                }
                set_module_pref("homecity",$city,"cities");
                $session['user']['location']=$city;
            }
        }
        break;
    case "newday":
        if ($session['user']['race']==$race){
            racelzrd_checkcity();
            apply_buff("racialbenefit",array(
                "name"=>"`@Reptilian Strength`0",
                "atkmod"=>"(<attack>?(1+((1+floor($lzrd))/<attack>)):0)",
                "allowintrain"=>1,
                "allowinpvp"=>1,
                "rounds"=>-1,
                )
            );
        }
        break;
	case "validforestloc":
	case "validlocation":
		if (is_module_active("cities"))
			$args[$city] = "village-$race";
		break;
    case "moderate":
        if (is_module_active("cities"))
            $args["village-$race"]="City of $city";
        break;
	case "travel":
		$capital = getsetting("villagename", LOCATION_FIELDS);
		$hotkey = substr($city, 0, 1);
		tlschema("module-cities");
		if ($session['user']['location']==$capital){
			addnav("Safer Travel");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city");
		}elseif ($session['user']['location']!=$city){
			addnav("More Dangerous Travel");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city&d=1");
		}
		if ($session['user']['superuser'] & SU_EDIT_USERS){
			addnav("Superuser");
			addnav(array("%s?Go to %s", $hotkey, $city),"runmodule.php?module=cities&op=travel&city=$city&su=1");
		}
		tlschema();
		break;   
    case "villagetext":
        racelzrd_checkcity();
        if ($session['user']['location'] == $city){
            $args['text']="`\$`c`b$city, `)Home to the Lizardmen`b`c`n`) You walk down the main street which seems to curve randomly $city appears it be badly constructed, then the sun rises and you realise that it is not badly constructed but the curves allow the sun pefect access to the streets to heat the blood of the many Lizardmen wandering the streets.`n";
            $args['clock']="`n`)Above you on a massive Statue of a Lizard you can see a clock pronouncing the time to be `^%s`) `n";
            $args['title']="$city";
            $args['sayline']="hisses";
            $args['talk']="`n`^Nearby some villagers hiss:`n";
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
                $args['newest']="`n`4You Break out of your egg, and look around ready to take on the world.";
            } else {
                $args['newest']="`n`4Holding their head, hearing the voices of old is `^%s`6.";
            }
			$args['gatenav']="Reptile Lands";
            $args['fightnav']="Slaying Fields";
            $args['marketnav']="Storage Houses";
            $args['tavernnav']="The Flickering Tongue";
            $args['section']="village-$race";
        }
        break;
    }
    return $args;
}

function racelzrd_checkcity(){
    global $session;
    $race="Lizardman";
    $city=get_module_setting("villagename");
    
    if ($session['user']['race']==$race && is_module_active("cities")){
        //if they're this race and their home city isn't right, set it up.
        if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
            set_module_pref("homecity",$city,"cities");
        }
    }    
    return true;
}

function racelzrd_run(){

}
?>