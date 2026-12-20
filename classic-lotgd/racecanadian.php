<?php
// Race Canadian
// Soj Services
// Untested: Translation
// Race designed to compliment a future style/module setup. However, it is designed to work fine with the normal version as well.

function racecanadian_getmoduleinfo(){
	$info = array(
		"name"=>"Race - canadian",
		"version"=>"1.0",
		"author"=>"Soj Services",
		"category"=>"Races",
		"download"=>"temp-unavailable",
		"settings"=>array(
			"Canadian Race Settings,title",
			"villagename"=>"Name for the Canadian village|Ottawa",
			"minedeathchance"=>"Chance for Canadians to die in the mine,range,0,100,1|99",
			"bonus"=>"How many extra forest fights for Canadians?,range,1,3,1|2",
		),
	);
	return $info;
}

function racecanadian_install(){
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
	return true;
}

function racecanadian_uninstall(){
	global $session;
	$vname = getsetting("villagename", LOCATION_FIELDS);
	$gname = get_module_setting("villagename");
	$sql = "UPDATE " . db_prefix("accounts") . " SET location='$vname' WHERE location = '$gname'";
	db_query($sql);
	if ($session['user']['location'] == $gname)
		$session['user']['location'] = $vname;
	// Force anyone who was a Canadian to rechoose race
	$sql = "UPDATE  " . db_prefix("accounts") . " SET race='" . RACE_UNKNOWN . "' WHERE race='canadian'";
	db_query($sql);
	if ($session['user']['race'] == 'canadian')
		$session['user']['race'] = RACE_UNKNOWN;
	return true;
}

function racecanadian_dohook($hookname,$args){
	//yeah, the $resline thing is a hack.  Sorry, not sure of a better way
	// to handle this.
	// Pass it as an arg?
	global $session,$resline;
	$city = get_module_setting("villagename");
	$race = "canadian";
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
		if ($args['setting'] == "villagename" && $args['module']=="racecanadian") {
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
		output("`0<a href='newday.php?setrace=$race$resline'>In the frigid iceland of %s</a>, the city of `&Canadians`0; Always looking for the nearest Tim Horton's.`n`n", $city, true);
		addnav("`&canadian`0","newday.php?setrace=$race$resline");
		addnav("","newday.php?setrace=$race$resline");
		break;
	case "setrace":
		if ($session['user']['race']==$race){
			$bonus = get_module_setting("bonus");
			$one = translate_inline("an");
			$two = translate_inline("two");
			$three = translate_inline("three");
			$word = $bonus==1?$one:$bonus==2?$two:$three;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");
			output("`&As a Canadian jazzed on Timmy's,`n`^You gain %s extra forest %s each day!", $word, $bonus==1?$fight:$fights);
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
			racecanadian_checkcity();

			$bonus = get_module_setting("bonus");
			$one = translate_inline("an");
			$two = translate_inline("two");
			$three = translate_inline("three");
			$word = $bonus==1?$one:$bonus==2?$two:$three;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");

			$args['turnstoday'] .= ", Race (canadian): $bonus";
			$session['user']['turns']+=$bonus;
			$fight = translate_inline("fight");
			$fights = translate_inline("fights");
			output("`n`&Because you are a canadian jazzed on Timmy's, you gain `^%s extra`& forest fights for today!`n`0", $word, $bonus==1?$fight:$fights);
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
		racecanadian_checkcity();
		if ($session['user']['location'] == $city){
			$args['text']=array("`&`c`b%s, City of Ice`b`c`n`7You are standing in the heart of %s.  Though called a city, this stronghold of canadians is little more than an oversized tourist trap.  The city's low defensive walls are surrounded by rolling plains which gradually turn into thick forest in the distance.  Some residents are griping about various political issues around the well in the village square.`n", $city, $city);
			$args['schemas']['text'] = "module-racecanadian";
			$args['clock']="`n`7The great ice-sculptured clock at the heart of the city reads `&%s`7.`n";
			$args['schemas']['clock'] = "module-racecanadian";
			if (is_module_active("calendar")) {
				$args['calendar'] = "`n`7A smaller ice-sculpture next to it reads `&%s`7, `&%s %s %s`7.`n";
				$args['schemas']['calendar'] = "module-racecanadian";
			}
			$args['title']=array("%s, City of Ice", $city);
			$args['schemas']['title'] = "module-racecanadian";
			$args['sayline']="says";
			$args['schemas']['sayline'] = "module-racecanadian";
			$args['talk']="`n`&Nearby some villagers gripe:`n";
			$args['schemas']['talk'] = "module-racecanadian";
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
				$args['newest']="`n`7As you shiver in the cold, various merchants are selling parkas. Perhaps not such a bad idea?";
			} else {
				$args['newest']="`n`7Shivering away, carefully contemplating the Parka Selction, is `&%s`7.";
			}
			$args['schemas']['newest'] = "module-racecanadian";
			$args['section']="village-$race";
			$args['stablename']="Petland";
			$args['schemas']['stablename'] = "module-racecanadian";
			$args['gatenav']="Sled Dog tours";
			$args['schemas']['gatenav'] = "module-racecanadian";
			unblocknav("stables.php");
		}
		break;
	case "stabletext":
		if ($session['user']['location'] != $city) break;
		$args['title'] = "Petland";
		$args['schemas']['title'] = "module-racecanadian";
		$args['desc'] = array(
			"`6Just outside the mall is a large pet store. The words 'Petland' are proclaimed quite largely.",
			"Many people from all across the country mingle as Bob, a fat redneck petting a dog with the nametage 'fido', yammers on and on about his fine pets.",
			array("As you approach, Bob smiles broadly, \"`^What can I do ya for, eh %s?`6\" he asks in a booming voice.", translate_inline($session['user']['sex']?'lass':'lad', 'stables'))
		);
		$args['schemas']['desc'] = "module-racecanadian";
		$args['lad']="friend";
		$args['schemas']['lad'] = "module-racecanadian";
		$args['lass']="friend";
		$args['schemas']['lass'] = "module-racecanadian";
		$args['nosuchbeast']="`6\"`^I'm sorry, we don't sell them things here, eh`6\", Bob say apologetically.";
		$args['schemas']['nosuchbeast'] = "module-racecanadian";
		$args['finebeast']=array(
			"`6\"`^That, there's a fine critter, eh?!`6\" says Bob.`n`n",
			"`6\"`^Not even Merick can compete with mah breedin skills, eh!`6\" Bob boasts.`n`n",
			"`6\"`^Doesn't this one have fine musculature, eh?`6\" he asks.`n`n",
			"`6\"`^You'll not find a better trained critter in a dogsled race, eh!`6\" exclaims Bob.`n`n",
			"`6\"`^And a bargain this here critter would be at twice the price, eh!`6\" booms Bob.`n`n",
			);
		$args['schemas']['finebeast'] = "module-racecanadian";
		$args['toolittle']="`6Bob looks over the gold and gems you offer and sips his cup of Timmy's, \"`^Obviously you misheard my price.  This %s will cost you `&%s `^gold  and `%%s`^ gems and not a penny less, eh?`6\"";
		$args['schemas']['toolittle'] = "module-racecanadian";
		$args['replacemount']="`6Patting %s`6 on the rump, you hand the reins as well as the money for your new creature, and Bob hands you the reins of a `&%s`6.";
		$args['schemas']['replacemount'] = "module-racecanadian";
		$args['newmount']="`6You hand over the money for your new creature, and Bob hands you the reins of a new `&%s`6.";
		$args['schemas']['newmount'] = "module-racecanadian";
		$args['nofeed']="`6\"`^I'm sorry %s, but I don't stock critter food here.  I'm not a common stable after all!  Perhaps you should look elsewhere to feed your creature, eh?`6\"";
		$args['schemas']['nofeed'] = "module-racecanadian";
		$args['nothungry']="`&%s`6 picks briefly at the food and then ignores it.  Bob, being honest, shakes sips his timmy's, and hands you back your gold.";
		$args['schemas']['nothungry'] = "module-racecanadian";
		$args['halfhungry']="`&%s`6 dives into the provided food and gets through about half of it before stopping.  \"`^Well, %s wasn't as much of a piglet as you thought, eh?`6\" says Bob as he hands you back all but %s gold.";
		$args['schemas']['halfhungry'] = "module-racecanadian";
		$args['hungry']="`6%s`6 seems to inhale the food provided.  %s`6, the greedy creature that it is, then goes snuffling at Bob's pockets for more food.`nBob shakes his head in amusement and collects `&%s`6 gold from you, which he then hands to his aide, and demands 'more timmy's!'";
		$args['schemas']['hungry'] = "module-racecanadian";
		$args['mountfull']="`n`6\"`^Well, %s, your %s`^ is full up now.  Come back tomorrow if that critter is hungery again, and I'll be happy to feed the little critter, eh?`6\" says Bob with a genial smile.";
		$args['schemas']['mountfull'] = "module-racecanadian";
		$args['nofeedgold']="`6\"`^You cheap bugger. Just like them thar politicians. Always wanting stuff for free.`6\"  Bob turns his back on you, and you lead %s away to find other places for feeding.";
		$args['schemas']['nofeedgold'] = "module-racecanadian";
		$args['confirmsale']="`n`n`6Bob eyes your mount up and down, checking it over carefully.  \"`^Are you sure you wish to part with this critter?`6\"";
		$args['schemas']['confirmsale'] = "module-racecanadian";
		$args['mountsold']="`6With but a single tear, you hand over the reins to your %s`6 to Bob's aide.  The tear dries quickly, and the %s in hand helps you quickly overcome your sorrow.";
		$args['schemas']['mountsold'] = "module-racecanadian";
		$args['offer']="`n`n`6Bob pokes at your critter's belly and offers you `&%s`6 gold and `%%s`6 gems for %s`6.";
		$args['schemas']['offer'] = "module-racecanadian";
		break;
	case "stablelocs":
		tlschema("mounts");
		$args[$city]=sprintf_translate("The Village of %s", $city);
		tlschema();
		break;
	}
	return $args;
}

function racecanadian_checkcity(){
	global $session;
	$race="canadian";
	$city=get_module_setting("villagename");

	if ($session['user']['race']==$race && is_module_active("cities")){
		//if they're this race and their home city isn't right, set it up.
		if (get_module_pref("homecity","cities")!=$city){ //home city is wrong
			set_module_pref("homecity",$city,"cities");
		}
	}
	return true;
}

function racecanadian_run(){

}
?>
