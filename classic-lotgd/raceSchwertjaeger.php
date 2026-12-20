<?php
// translator ready
// addnews ready

function raceSchwertjaeger_getmoduleinfo(){
	$info = array(
		"name"=>"Race - Schwertjaeger",
		"version"=>"1.0",
		"author"=>"Haku",
		"category"=>"Spezialrassen",
		"download"=>"http://dragonprime.net/users/chicu/raceSchwertjaeger.rar",
		"settings"=>array(
			"Schwertjaeger Race Settings,title",
			"villagename"=>"Name for the Schwertjaeger village|Khorinis",
			"minedeathchance"=>"Chance für Schwertjaeger in der Mine zu sterben,range,0,100,1|20",
			"gemchance"=>"Chance für Schwertjaeger einen Gems pro Sieg zu finden,range,0,100,1|5",
			"gemmessage"=>"Nachricht für Finden eines Gems|`&Your Schwertjaeger nose wiggles and tickles, you notice a `%gem`&!",
			"goldloss"=>"Wieviel weniger gold (%) findet ein Schwertjaeger ?,range,0,100,1|10",
			"mindk"=>"Wieviele DKs erfoderlich um die Rasse wählen zu können?,int|0",
			"cost"=>"Wieviele Donationpoints erforderlich um die Rasse wählen zu können?,int|0",
		),
	);
	return $info;
}

function raceSchwertjaeger_install(){
	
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

function raceSchwertjaeger_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Schwertjaeger to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='Schwertjaeger'";
	db_query($sql);
	if ($session['user']['race'] == 'Schwertjaeger')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function raceSchwertjaeger_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	//to handle this.
	// It could be passed as a hook arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "Schwertjaeger";
	$cost = get_module_setting("cost");
	switch($hookname){
	case "pointsdesc":
		if (get_module_setting("mindk")>0 || $cost>0)
		{
			$args['count']++;
			$format = $args['format'];
			$str = translate("Die Schwertjaegerrasse ist ab %s DKs und %s Donationpoints wählbar.");
			$str = sprintf($str, get_module_setting("mindk"),
					get_module_setting("cost"));
			output($format, $str, true);
		}
		break;
	case "pvpadjust":
		if ($args['race'] == $race) {
			$args['creaturedefense']+=(2+floor($args['creaturelevel']/5));
                  $args['creatureattacl']+=(2+floor($args['creaturelevel']/5)); 
			$args['creaturehealth']-= round($args['creaturehealth']*.05, 0);
		}
		break;
	case "raceminedeath":
		if ($session['user']['race'] == $race) {
			$args['chance'] = get_module_setting("minedeathchance");
			$args['racesave'] = "Durch deine Kenntnisse über den  Erdboden hast du rechtzeitig, bevor die Mine zusammenbrach, gemerkt wie instabil die Mine ist. Du bist unversehrt davongekommen.`n";
			$args['schema']="module-raceSchwertjaeger";
		}
		break;
	case "changesetting":
		// Ignore anything other than villagename setting changes
		if ($args['setting'] == "villagename" && $args['module']=="raceSchwertjaeger") {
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
		output("<a href='newday.php?setrace=Schwertjaeger$resline'>Auf den glatten fliesen ausgebaut stehen überall Gebäude in %s</a>, die deine Rasse der`5Schwertjaeger`0 aufgebaut hat. Durch das ausweichen von Remplern im Gedränge der Stadt sind eine Reflexe so geschärft das dich andere Rassen nur drum beneiden können`n`n",$city, true);
		addnav("`5Schwertjaeger`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){ // it helps if you capitalize correctly
			output("`&Als Schwertjaeger, helfen dir deine schnellen Relexe Angriffen auszuweichen und schnell zu kontern.`n");
			output("Du bekommst extra Verteidgung und Angriff!`n");
			output("Du hast ein Gespür für Gems und hast besondere Kenntnisse in Angriffs- und Verteidigungstechniken..`n");
			output("Du bekommst mehr Gems durch Wk's, Angriff und Verteidigung!");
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
			debuglog("found a gem when slaying a monster, for being a Schwertjaeger.");
		}
		break;
	// Lets actually lower their gold a bit.. really
	case "creatureencounter":
		if ($session['user']['race']==$race){
			//get those folks who haven't manually chosen a race
			raceSchwertjaeger_checkcity();
			$loss = (100 - get_module_setting("goldloss"))/100;
			$args['creaturegold']=round($args['creaturegold']*$loss,0);
		}
		break;
	case "newday":
		if ($session['user']['race']==$race){
			raceSchwertjaeger_checkcity();
			apply_buff("racialbenefit",array(
				"name"=>"`@Schwertjaegerreflexe`0",
				"defmod"=>"(<defense>?(1+((2+floor(<level>/5))/<defense>)):0)",
                        "atkmod"=>"(<attack>?(1+((2+floor(<level>/5))/<defense>)):0)", 
				"allowinpvp"=>1,
				"allowintrain"=>1,
				"rounds"=>-1,
				"schema"=>"module-raceSchwertjaeger",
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
        raceSchwertjaeger_checkcity();
        //remind me to edit this later ^.^
        if ($session['user']['location'] == $city){
            $args['text']="`\$`c`@`b$city, `2Die Heiligen Hallen der Schwertjaeger`b`@`c`n`n`2Du stehst in den Hallen der Schwertjaeger.  Die Bewohner der $hallen laufen ,wie immer aufgeregt, durch die Läden. Türen und Fenster gehen zu den Verschiedensten Nebenhallen ab, die zum Leben und Geschäftigsein in der kleinen Stadt einladen. Von den WIesen her laufen ein Paar tiere über den Platz.`n";
            $args['clock']="`n`2Ein kleiner Schmetterling setzt sich auf dein Ohr und sagt es sei `^%s`2 bevor er wieder in den Hallen verschwindet.`n";
            $args['title']="$city";
            $args['sayline']="gossips";
            $args['talk']="`n`^In der Nähe reden ein paar Dorfbewohner:`n";
            $new = get_module_setting("newest-$city", "cities");
            if (is_module_active("calendar")) {
				$args['calendar'] = "`n`2 Auf einem kleinen Stein, in der Mitte des Platzes steht heute sei der `&%s`2, `&%s %s %s`2.`n";
				$args['schemas']['calendar'] = "module-raceSchwertjaeger";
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
                $args['newest']="`n`4Als du durch die Hallen läufst bemerkst das Geraüsch ,das entsteht wenn du deine Füße auf die Glatten Fließen in den`@`b$Hallen setzt";
            } else {
                $args['newest']=" `^%s`2 is wandert auf den glatten Fließen umher.";
            }
			$args['schemas']['newest'] = "module-raceSchwertjaeger";
			$args['section']="village-$race";
			$args['gatenav']="Village Gates";
			$args['schemas']['gatenav'] = "module-raceSchwertjaeger";
        }
        break;
	}

	return $args;
}

function raceSchwertjaeger_checkcity(){
	global $session;
	
	$race="Schwertjaeger";
	$city=get_module_setting("villagename");
	
	if ($session['user']['race']==$race && is_module_active("cities")){
        //if they're this race and their home city isn't right, set it up.
        if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
            set_module_pref("homecity",$city,"cities");
        }
    }   
	return true;
}

function raceSchwertjaeger_run(){
}
?>
