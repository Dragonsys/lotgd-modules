<?php

function racegoth_getmoduleinfo(){
    $info = array(
        "name"=>"Race - Goth",
        "version"=>"1.0",
        "author"=>"Justin (Diego) Holland based on Vampire by Chris Vorndran",
        "category"=>"Races",
		"description"=>"Race. For people that are into that life style.",
        "settings"=>array(
            "Gothic Race Settings,title",
            "villagename"=>"Name for the goth village|Music City",
			"favorratio"=>"Divide Favor by this to define the attack buff,int|50",
			"max"=>"Cap for the favor buff calculation provided to Goths?,int|5",
			"Calculation: (1+((1+floor(\$goth))/<attack>)).,note",
            "minedeathchance"=>"Chance for Goths to die in the mine,range,0,100,1|90",
			"mindk"=>"How many DKs do you need before the race is available?,int|5",
        ),
    );
    return $info;
}

function racegoth_install(){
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
    // Update from commentary sections using village-$city to village-$race;
    // This is pretty much a one-time thing
    $sql = "UPDATE " . db_prefix("commentary") . " SET section='village-Goth' WHERE section='village-Music City'";
    db_query($sql);
    return true;
}

function racegoth_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Goth'";
	db_query($sql);
	if ($session['user']['race'] == 'Goth')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racegoth_dohook($hookname,$args){
    //yeah, the $resline thing is a hack.  Sorry, not sure of a better way
    //to handle this.
    // Pass it in via args?
    global $session,$resline;
    $city = get_module_setting("villagename");
    $race = "Goth";
	$favorratio = get_module_setting("favorratio");
    $vamp = round($session['user']['deathpower']/$favorratio);
	if ($vamp > get_module_setting("max")) $goth = get_module_setting("max");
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
        output("<a href='newday.php?setrace=Goth$resline'>Growing up, in love with the darkness of of ones own soul `&chambered away from the world. `\$Gothic `&structures protecting you, from those that wish to destroy your kind. You are a creature of the night, wishing to rock...`n`n`0",$city,true);
        addnav("`\$G`4oth`0","newday.php?setrace=Goth$resline");
        addnav("","newday.php?setrace=Goth$resline");
        break;
    case "setrace":
        if ($session['user']['race']==$race){
            output("`^As a Goth, you feel the powers of the dark, coursing in your veins.`nYou gain extra attack!");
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
    case "newday":
        if ($session['user']['race']==$race){
            racegoth_checkcity();
            apply_buff("racialbenefit",array(
                "name"=>"`@Gothic Lust`0",
                "atkmod"=>"(<attack>?(1+((1+floor($vamp))/<attack>)):0)",
                "allowintrain"=>1,
                "allowinpvp"=>1,
                "rounds"=>-1,
				"schema"=>"module-racegoth",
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
        racegoth_checkcity();
        //remind me to edit this later ^.^
        if ($session['user']['location'] == $city){
            $args['text']="`\$`c`b$city, `)Home to Goths`b`c`n`)You stand on the cold stone floor.  $city rises about you, one cold tomb...for all to rest within.  Strong crimson pillars hold up the ceiling. The magnificent tapestries around you, paint the history of the Goths. In the distance, you hear the shrill cry of Guitars. You then strike off into the square.`n";
            $args['clock']="`n`)One of the bat's voice is quite distinct.`nThe bat speaks the time as `^%s`) before disappearing into the night.`n";
            $args['title']="$city";
            $args['sayline']="chants";
            $args['talk']="`n`^Nearby some villagers chant:`n";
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
                $args['newest']="`n`4You admire your new black clothes and long black trench coat.";
            } else {
                $args['newest']="`n`4Holding their head, hearing the voices of the darkness within is `^%s`6.";
            }
			$args['gatenav']="Nether Regions";
            $args['fightnav']="The Stage";
            $args['marketnav']="Gothic Housing";
            $args['tavernnav']="Crimson Avenue";
            $args['section']="village-$race";
        }
        break;
    }
    return $args;
}

function racegoth_checkcity(){
    global $session;
    $race="Goth";
    $city=get_module_setting("villagename");
    
    if ($session['user']['race']==$race && is_module_active("cities")){
        //if they're this race and their home city isn't right, set it up.
        if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
            set_module_pref("homecity",$city,"cities");
        }
    }    
    return true;
}

function racegoth_run(){

}
?> 
